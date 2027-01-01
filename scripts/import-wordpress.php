<?php

/**
 * @file
 * Importe les contenus publics de l'ancien site WordPress ambarimparis.fr.
 *
 * Rejouable : un contenu déjà importé (mémorisé dans le "state") n'est ni
 * recréé ni écrasé.
 *
 * [À VALIDER] : les contenus importés datent de l'ancien site ; tarifs,
 * horaires et procédures sont à confirmer par l'ambassade.
 *
 * Usage: drush php:script scripts/import-wordpress.php.
 */

use Drupal\Component\Utility\Unicode;
use Drupal\Core\File\FileExists;
use Drupal\Core\File\FileSystemInterface;
use Drupal\file\Entity\File;
use Drupal\media\Entity\Media;
use Drupal\node\Entity\Node;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\redirect\Entity\Redirect;

// phpcs:ignore -- constante partagée par les fonctions de ce script.
const OLD_SITE = 'https://ambarimparis.fr';

/**
 * Télécharge une adresse de l'ancien site.
 */
function wp_get(string $url): string {
  return (string) \Drupal::httpClient()->get($url, ['timeout' => 60])->getBody();
}

/**
 * Copie un fichier de l'ancien site dans les fichiers publics.
 */
function wp_file(string $url): ?File {
  $storage = \Drupal::entityTypeManager()->getStorage('file');
  $path = rawurldecode((string) parse_url($url, PHP_URL_PATH));
  $name = str_replace('/', '-', preg_replace('#^/wp-content/uploads/#', '', $path));
  $uri = "public://import/$name";
  if ($found = $storage->loadByProperties(['uri' => $uri])) {
    return reset($found);
  }
  if (!preg_match('/\.(jpe?g|png|gif|pdf|xlsx|docx?)$/i', $name)) {
    return NULL;
  }
  try {
    $data = wp_get($url);
  }
  catch (\Exception $e) {
    echo "Fichier introuvable : $url\n";
    return NULL;
  }
  $directory = 'public://import';
  \Drupal::service('file_system')->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY);
  \Drupal::service('file_system')->saveData($data, $uri, FileExists::Replace);
  $file = File::create(['uri' => $uri, 'status' => 1]);
  $file->save();
  return $file;
}

/**
 * Convertit un nœud DOM en HTML simple (sans l'habillage du constructeur).
 */
function wp_clean(\DOMNode $node): string {
  if ($node instanceof \DOMText) {
    return htmlspecialchars($node->textContent, ENT_NOQUOTES);
  }
  if (!$node instanceof \DOMElement) {
    return '';
  }
  $tag = $node->tagName;
  $class = $node->getAttribute('class');
  if (in_array($tag, ['script', 'style', 'form', 'nav', 'iframe', 'svg', 'noscript', 'button'], TRUE)
    || str_contains($class, 'et_pb_contact') || str_contains($class, 'et_pb_menu')) {
    return '';
  }
  $inner = '';
  foreach ($node->childNodes as $child) {
    $inner .= wp_clean($child);
  }
  $tag = ['h1' => 'h2', 'b' => 'strong', 'i' => 'em'][$tag] ?? $tag;
  if ($tag === 'br') {
    return '<br>';
  }
  if ($tag === 'img') {
    $src = $node->getAttribute('src');
    $file = str_starts_with($src, OLD_SITE) ? wp_file($src) : NULL;
    if (!$file) {
      return '';
    }
    return sprintf('<img src="%s" alt="%s" data-entity-type="file" data-entity-uuid="%s">', $file->createFileUrl(), htmlspecialchars($node->getAttribute('alt')), $file->uuid());
  }
  if ($tag === 'a') {
    $href = $node->getAttribute('href');
    if (str_starts_with($href, OLD_SITE . '/wp-content/')) {
      $href = wp_file($href)?->createFileUrl() ?? $href;
    }
    elseif (str_starts_with($href, OLD_SITE)) {
      $href = substr($href, strlen(OLD_SITE)) ?: '/';
    }
    return trim($inner) === '' || !preg_match('#^(https?:|mailto:|tel:|/)#', $href)
      ? $inner : '<a href="' . htmlspecialchars($href) . '">' . $inner . '</a>';
  }
  if (in_array($tag, ['p', 'h2', 'h3', 'h4', 'h5', 'ul', 'ol', 'li', 'strong', 'em', 'blockquote'], TRUE)) {
    $empty = trim(str_replace("\u{00A0}", ' ', strip_tags($inner, '<img>'))) === '';
    return $empty ? '' : "<$tag>$inner</$tag>\n";
  }
  // Les autres éléments (div, span, section...) ne gardent que leur contenu.
  return $tag === 'div' ? "\n$inner\n" : $inner;
}

/**
 * Charge une page et retourne les éléments correspondant à une requête XPath.
 *
 * @return \DOMElement[]
 *   Les éléments trouvés.
 */
function wp_query(string $path, string $query): array {
  static $pages = [];
  if (!isset($pages[$path])) {
    $dom = new \DOMDocument();
    libxml_use_internal_errors(TRUE);
    $dom->loadHTML('<?xml encoding="utf-8">' . wp_get(OLD_SITE . $path));
    libxml_clear_errors();
    $pages[$path] = new \DOMXPath($dom);
  }
  return iterator_to_array($pages[$path]->query($query));
}

/**
 * Requête XPath : élément portant une classe CSS.
 */
function wp_class(string $class): string {
  return "*[contains(concat(' ', normalize-space(@class), ' '), ' $class ')]";
}

/**
 * Corps nettoyé d'une page.
 */
function wp_body(string $path): string {
  $html = '';
  foreach (wp_query($path, '//' . wp_class('entry-content')) as $element) {
    $html .= wp_clean($element);
  }
  return trim(preg_replace("/\n\s*\n+/", "\n", $html));
}

/**
 * Crée un nœud une seule fois, identifié par une clé d'import.
 *
 * @param string $key
 *   La clé d'import.
 * @param array<string, mixed> $values
 *   Les valeurs du nœud.
 */
function wp_node(string $key, array $values): Node {
  $map = \Drupal::state()->get('import_wordpress', []);
  if (isset($map[$key]) && ($node = Node::load($map[$key]))) {
    return $node;
  }
  $node = Node::create($values + [
    'langcode' => 'fr',
    'uid' => 1,
    'moderation_state' => 'published',
  ]);
  $node->save();
  $map[$key] = $node->id();
  \Drupal::state()->set('import_wordpress', $map);
  echo "+ {$node->bundle()} : {$node->label()}\n";
  return $node;
}

/**
 * Redirige une ancienne adresse vers un contenu dont l'adresse diffère.
 */
function wp_redirect_old(string $path, Node $node): void {
  $source = trim($path, '/');
  $storage = \Drupal::entityTypeManager()->getStorage('redirect');
  $alias = trim(\Drupal::service('path_alias.manager')->getAliasByPath('/node/' . $node->id(), 'fr'), '/');
  if ($source !== '' && $source !== $alias && !$storage->loadByProperties(['redirect_source__path' => $source])) {
    Redirect::create([
      'redirect_source' => $source,
      'redirect_redirect' => 'internal:/node/' . $node->id(),
      'status_code' => 301,
      'language' => 'und',
    ])->save();
  }
}

/**
 * Crée une actualité ; la première image devient l'image de l'actualité.
 */
function wp_news(string $key, string $title, string $date, string $body, ?string $path = NULL): Node {
  $values = [
    'type' => 'actualite',
    'title' => $title,
    'created' => strtotime($date),
    'field_date_publication' => substr($date, 0, 10),
    'field_type_actualite' => wp_term('types_actualite', 'Communiqué'),
  ];
  if ($path) {
    $values['path'] = ['alias' => rtrim($path, '/'), 'pathauto' => 0];
  }
  if (preg_match('/<img [^>]*data-entity-uuid="([^"]+)"[^>]*>/', $body, $match)) {
    $file = \Drupal::service('entity.repository')->loadEntityByUuid('file', $match[1]);
    $media = \Drupal::entityTypeManager()->getStorage('media')->loadByProperties(['name' => $file->getFilename()]);
    if (!$media) {
      $new = Media::create([
        'bundle' => 'image',
        'name' => $file->getFilename(),
        'field_media_image' => ['target_id' => $file->id(), 'alt' => $title],
      ]);
      $new->save();
      $media = [$new];
    }
    $values['field_image'] = reset($media)->id();
    $body = str_replace($match[0], '', $body);
  }
  $text = trim(html_entity_decode(strip_tags($body)));
  $summary = Unicode::truncate(preg_replace('/\s+/u', ' ', $text), 200, TRUE, TRUE);
  $values['field_chapo'] = ['value' => '<p>' . htmlspecialchars($summary) . '</p>', 'format' => 'basic_html'];
  $values['body'] = ['value' => $body, 'format' => 'basic_html'];
  return wp_node($key, $values);
}

/**
 * Identifiant d'un terme de taxonomie existant.
 */
function wp_term(string $vocabulary, string $name): ?int {
  $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')
    ->loadByProperties(['vid' => $vocabulary, 'name' => $name]);
  return $terms ? (int) reset($terms)->id() : NULL;
}

/**
 * Crée une démarche à partir d'un extrait HTML de l'ancien site.
 */
function wp_procedure(string $title, string $service, string $html, string $fees = '', bool $list = TRUE): Node {
  // Les listes des pages d'état civil décrivent des étapes, pas des pièces.
  preg_match_all('#<li>(.*?)</li>#s', $list ? $html : '', $items);
  $pieces = array_map(fn ($item) => ['value' => mb_substr(trim(html_entity_decode(strip_tags($item))), 0, 255)], $items[1]);
  return wp_node("demarche:$title", [
    'type' => 'demarche',
    'title' => $title,
    'field_service' => wp_term('services', $service),
    'field_modalites' => ['value' => $html, 'format' => 'basic_html'],
    'field_pieces_a_fournir' => $pieces,
    'field_tarifs' => $fees ? ['value' => "<p>$fees</p>", 'format' => 'basic_html'] : NULL,
  ]);
}

// --- Pages. ------------------------------------------------------------------
// Anciennes pages qui remplacent le texte d'attente d'une page existante.
$replace = [
  '/lambassade-de-mauritanie-a-paris/' => "Présentation de l'ambassade",
  '/presentation-generale/' => 'La Mauritanie',
  '/affaires-culturelles-et-estudiantines/' => 'Espace étudiants',
];
foreach ($replace as $path => $title) {
  $found = \Drupal::entityTypeManager()->getStorage('node')->loadByProperties(['type' => 'page', 'title' => $title]);
  $node = $found ? reset($found) : NULL;
  if (!$node) {
    echo "Page absente : $title\n";
    continue;
  }
  if (str_contains((string) $node->get('body')->value, '[À VALIDER]') || $node->get('body')->isEmpty()) {
    $node->set('body', ['value' => wp_body($path), 'format' => 'basic_html']);
    $node->set('field_composants', []);
    $node->setNewRevision(TRUE);
    $node->set('moderation_state', 'published');
    $node->save();
    echo "~ page : $title\n";
  }
  wp_redirect_old($path, $node);
}

$pages = [
  '/informations-consulaires/' => 'Informations consulaires',
  '/services-administratifs/' => 'Services administratifs',
  '/c-a-c-etat-civil/' => "Centre d'accueil des citoyens – État civil",
  '/visas/' => 'Visas',
  '/diplomatie/' => 'Diplomatie',
  '/economie-de-la-mauritanie/' => 'Économie',
  '/culture-de-la-mauritanie/' => 'Culture',
  '/tourisme-en-mauritanie/' => 'Tourisme en Mauritanie',
  '/tourisme-en-mauritanie-2/' => 'Découvrir la Mauritanie',
  '/actualites-en-mauritanie/' => 'Actualités en Mauritanie',
  '/activites-presidentielles-2/' => 'Activités présidentielles',
  '/ministre-des-affaires-etrangeres/' => 'Ministre des Affaires étrangères',
];
foreach ($pages as $path => $title) {
  // Les listes automatiques de l'ancien site n'ont pas de texte à reprendre.
  if ($body = wp_body($path)) {
    wp_node("page:$path", [
      'type' => 'page',
      'title' => $title,
      'body' => ['value' => $body, 'format' => 'basic_html'],
      'path' => ['alias' => rtrim($path, '/'), 'pathauto' => 0],
    ]);
  }
}
if ($body = wp_body('/actualites/')) {
  // L'adresse /actualites est désormais celle de la liste des actualités.
  wp_node('page:/actualites/', [
    'type' => 'page',
    'title' => 'La Mauritanie et la France',
    'body' => ['value' => $body, 'format' => 'basic_html'],
    'path' => ['alias' => '/la-mauritanie-et-la-france', 'pathauto' => 0],
  ]);
}

// --- Articles. ---------------------------------------------------------------
$posts = json_decode(wp_get(OLD_SITE . '/wp-json/wp/v2/posts?per_page=100'), TRUE);
$seen = [];
foreach ($posts as $post) {
  $path = (string) parse_url($post['link'], PHP_URL_PATH);
  $body = wp_body($path);
  // Pages "en construction" ignorées.
  if (str_contains($body, 'en cours de construction')) {
    continue;
  }
  $title = html_entity_decode($post['title']['rendered'], ENT_QUOTES | ENT_HTML5);
  $node = wp_news("post:{$post['id']}", $title, $post['date'], $body, $path);
  $seen[$title] = $node;
}
// Ancienne page identique à l'article "Message de l'Ambassadeur".
foreach ($seen as $title => $node) {
  if (str_starts_with($title, 'Message')) {
    wp_redirect_old('/60-anniversaire-de-l-independance_nationale/', $node);
  }
}

// --- Avis publiés sur la page "Presse". --------------------------------------
$months = [
  'janvier' => 1, 'février' => 2, 'mars' => 3, 'avril' => 4, 'mai' => 5,
  'juin' => 6, 'juillet' => 7, 'août' => 8, 'septembre' => 9, 'octobre' => 10,
  'novembre' => 11, 'decembre' => 12, 'décembre' => 12,
];
$notices = [];
$current = NULL;
foreach (wp_query('/presse/', '//' . wp_class('et_pb_text')) as $module) {
  $text = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $module->textContent));
  if (preg_match('/Par Ambassade de Mauritanie \| (\d+) (\S+) (\d{4})/u', $text, $m)) {
    $month = $months[mb_strtolower($m[2])] ?? NULL;
    $current = $month ? sprintf('%04d-%02d-%02d', $m[3], $month, $m[1]) : NULL;
    continue;
  }
  if ($current && mb_strlen($text) > 60) {
    $arabic = preg_match_all('/\p{Arabic}/u', $text) > mb_strlen($text) / 3;
    $notices[$current][$arabic ? 'ar' : 'fr'][] = wp_clean($module);
  }
}
$titles = [
  '2025-08-20' => 'Recensement des associations mauritaniennes',
  '2025-01-03' => 'Autorisation de visa électronique à partir du 5 janvier 2025',
  '2024-09-13' => 'Fermeture des bureaux à l’occasion du Maouloud',
  '2024-05-06' => 'Révision de la liste électorale',
  '2023-02-08' => 'Transfert des services consulaires au 89 rue du Cherche-Midi',
  '2023-12-11' => 'Horaires de délivrance des extraits d’état civil',
  '2023-11-18' => 'Nouvelle plateforme pour les Mauritaniens de l’extérieur',
  '2023-11-15' => 'Commission d’identification du Centre d’accueil des citoyens',
  '2022-03-25' => 'Réactualisation du registre des Mauritaniens',
];
$arabic_titles = [
  '2025-01-03' => 'تأشيرة إلكترونية ابتداء من 5 يناير 2025',
  '2023-02-08' => 'تحويل المصالح القنصلية إلى 89 rue du Cherche-Midi',
  '2022-03-25' => 'تحيين سجل الموريتانيين المقيمين',
];
foreach ($notices as $date => $versions) {
  $french = implode("\n", $versions['fr'] ?? $versions['ar']);
  // Le formulaire de registre (données d'identité) n'est pas repris.
  $french = preg_replace('#<p><a href="/reactualisation-du-registre-des-mauritaniens/?">.*?</a></p>#u', '', $french);
  // Certains avis mêlent les deux langues dans un même bloc.
  if (str_contains($french, '<h3>إعلان</h3>')) {
    [$french, $text] = explode('<h3>إعلان</h3>', $french, 2);
    $versions['fr'] = [$french];
    $versions['ar'] = [trim($text)];
  }
  $node = wp_news("notice:$date", $titles[$date] ?? "Avis du $date", $date, $french);
  if (isset($versions['fr'], $versions['ar'], $arabic_titles[$date]) && !$node->hasTranslation('ar')) {
    $node->addTranslation('ar', [
      'title' => $arabic_titles[$date],
      'body' => ['value' => implode("\n", $versions['ar']), 'format' => 'basic_html'],
      'field_date_publication' => $date,
      'field_type_actualite' => $node->get('field_type_actualite')->target_id,
      'moderation_state' => 'published',
      'uid' => 1,
    ])->save();
  }
}
// L'ancienne page "Presse" renvoie vers la liste des actualités.
if (!\Drupal::entityTypeManager()->getStorage('redirect')->loadByProperties(['redirect_source__path' => 'presse'])) {
  Redirect::create([
    'redirect_source' => 'presse',
    'redirect_redirect' => 'internal:/actualites',
    'status_code' => 301,
    'language' => 'und',
  ])->save();
}

// --- Démarches. --------------------------------------------------------------
foreach (wp_query('/services-administratifs/', '//' . wp_class('et_pb_blurb')) as $blurb) {
  $xpath = new \DOMXPath($blurb->ownerDocument);
  $heading = $xpath->query('.//h4', $blurb)->item(0);
  $description = $xpath->query('.//' . wp_class('et_pb_blurb_description'), $blurb)->item(0);
  if ($heading && $description) {
    wp_procedure(trim($heading->textContent), 'Service consulaire général', trim(wp_clean($description)));
  }
}
wp_procedure('Autorisation de visa électronique', 'Service des visas', wp_body('/visas/'));

// La page d'état civil est découpée selon ses intertitres.
$markers = '/(1- PLANNING|B- CARTE|2- PROC|A- PASSEPORT|C-\s*ACTES|3- PROC)/u';
$parts = preg_split('/\n(?=\s*(?:<[^>]+>\s*)*(?:1- PLANNING|B- CARTE|2- PROC|A- PASSEPORT|C-\s*ACTES|3- PROC))/u', wp_body('/c-a-c-etat-civil/'));
$sections = [];
foreach ($parts as $part) {
  if (preg_match($markers, strip_tags(mb_substr($part, 0, 200)), $m)) {
    $sections[mb_substr($m[1], 0, 4)] = trim($part);
  }
}
$civil = "Service de l'état civil";
$procedures = [
  'A- P' => [
    'Passeport',
    'Établissement ou renouvellement : 73,91 €. Remplacement (première demande) : 96,14 €. Paiement par carte bancaire.',
  ],
  'B- C' => [
    "Carte nationale d'identité",
    'Établissement ou renouvellement : 3,53 €. Premier remplacement : 6,86 €. Paiement en espèces.',
  ],
  'C- A' => ["Actes d'état civil", 'Extrait d’acte : 1 €. Paiement en espèces.'],
  'C-AC' => ["Actes d'état civil", 'Extrait d’acte : 1 €. Paiement en espèces.'],
  '3- P' => ['Enrôlement', ''],
];
foreach ($procedures as $marker => [$title, $fees]) {
  if (isset($sections[$marker])) {
    wp_procedure($title, $civil, $sections[$marker], $fees, FALSE);
  }
}

// --- Coordonnées : remplace les valeurs de démonstration. --------------------
$hours = [
  'fr' => '<p>Lundi – jeudi : 9h30 – 14h (sur rendez-vous)</p><p>Vendredi : 9h30 – 13h (sans rendez-vous)</p>',
  'ar' => '<p>من الاثنين إلى الخميس: 9:30 – 14:00 (بموعد مسبق)</p><p>الجمعة: 9:30 – 13:00 (بدون موعد)</p>',
];
$address = [
  'fr' => '<p>Ambassade : 5 rue de Montevideo, 75116 Paris</p><p>Section consulaire : 89 rue du Cherche-Midi, 75006 Paris</p>',
  'ar' => '<p>السفارة: <span dir="ltr">5 rue de Montevideo, 75116 Paris</span></p><p>القسم القنصلي: <span dir="ltr">89 rue du Cherche-Midi, 75006 Paris</span></p>',
];
$email = '<a href="mailto:ambarimparis@gmail.com">ambarimparis@gmail.com</a>';
$contact = [
  'fr' => "<p>$email</p><p>+33 1 45 04 88 54</p><p><a href=\"/contact\">Formulaire de contact en ligne</a></p>",
  'ar' => "<p>$email</p><p>\u{2066}+33 1 45 04 88 54\u{2069}</p><p><a href=\"/ar/contact\">استمارة الاتصال عبر الإنترنت</a></p>",
];
$blocks = \Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties(['type' => 'contact_accueil']);
foreach ($blocks as $block) {
  // Seules les valeurs de démonstration sont remplacées.
  if (!str_contains((string) $block->get('field_contact_infos')->value, 'XX')) {
    continue;
  }
  foreach (['fr', 'ar'] as $langcode) {
    if ($block->hasTranslation($langcode)) {
      $block->getTranslation($langcode)
        ->set('field_horaires', ['value' => $hours[$langcode], 'format' => 'basic_html'])
        ->set('field_adresse', ['value' => $address[$langcode], 'format' => 'basic_html'])
        ->set('field_contact_infos', ['value' => $contact[$langcode], 'format' => 'basic_html']);
    }
  }
  $block->save();
  echo "~ bloc contact\n";
}
$titles = ['fr' => 'Horaires et adresse', 'ar' => 'أوقات العمل والعنوان'];
foreach (\Drupal::entityTypeManager()->getStorage('paragraph')->loadByProperties(['type' => 'texte']) as $paragraph) {
  assert($paragraph instanceof Paragraph);
  if (!str_contains((string) $paragraph->get('field_texte')->value, '<h2>Horaires et adresse</h2>')
    || !str_contains((string) $paragraph->get('field_texte')->value, '[À VALIDER]')) {
    continue;
  }
  foreach (['fr', 'ar'] as $langcode) {
    if ($paragraph->hasTranslation($langcode)) {
      $phone = $langcode === 'fr' ? 'Téléphone : +33 1 45 04 88 54' : "الهاتف: \u{2066}+33 1 45 04 88 54\u{2069}";
      $paragraph->getTranslation($langcode)->set('field_texte', [
        'value' => "<h2>{$titles[$langcode]}</h2>{$address[$langcode]}{$hours[$langcode]}<p>$phone</p><p>$email</p>",
        'format' => 'basic_html',
      ]);
    }
  }
  $paragraph->setNewRevision(FALSE);
  $paragraph->save();
  echo "~ page contact\n";
}

// --- Anciennes adresses sans page reprise. -----------------------------------
$moved = [
  '/contact-ambassade-de-mauritanie-a-paris/' => 'Contact',
  '/biographie-de-lambassadeur-de-la-mauritanie-a-paris/' => "L'ambassadeur",
];
foreach ($moved as $path => $title) {
  if ($found = \Drupal::entityTypeManager()->getStorage('node')->loadByProperties(['type' => 'page', 'title' => $title])) {
    wp_redirect_old($path, reset($found));
  }
}

// --- Recherche et sitemap. ---------------------------------------------------
$index = \Drupal::entityTypeManager()->getStorage('search_api_index')->load('contenu_site');
$index->indexItems();
\Drupal::service('simple_sitemap.generator')->generate('backend');
echo "Import terminé.\n";
