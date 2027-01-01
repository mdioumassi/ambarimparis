<?php

/**
 * @file
 * Demande de rendez-vous : formulaire, accès depuis l'accueil et les fiches.
 *
 * Les jours et horaires viennent du planning du Centre d'accueil des citoyens
 * repris de l'ancien site. [À VALIDER] : planning, durée de conservation des
 * demandes (120 jours) et adresse de réception.
 *
 * Rejouable. Le formulaire est ensuite versionné dans config/sync.
 *
 * Usage: drush php:script scripts/setup-rendez-vous.php.
 */

use Drupal\ambassade_rdv\RendezVous;
use Drupal\Component\Serialization\Yaml;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\webform\Entity\Webform;

// Élément date limité aux jours du planning, affiché selon le motif choisi.
$date = fn (array $days, array $condition): array => [
  '#type' => 'date',
  '#title' => 'Date souhaitée',
  '#date_days' => $days,
  '#date_date_min' => 'tomorrow',
  '#date_date_max' => '+3 months',
  '#states' => [
    'visible' => $condition,
    'required' => $condition,
  ],
];

$hours = [];
for ($minutes = 570; $minutes <= 810; $minutes += 30) {
  $hour = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
  $hours[$hour] = $hour;
}

$elements = [
  'presentation' => [
    '#type' => 'webform_markup',
    '#markup' => "<p>Envoyez votre demande : l'Ambassade vous confirme le rendez-vous par courriel ou par téléphone. Le créneau n'est pas réservé tant qu'il n'est pas confirmé.</p><ul><li>Passeport et carte d'identité : lundi, mardi et jeudi, de 9h30 à 14h.</li><li>Enrôlement : mercredi et jeudi, de 9h30 à 14h.</li><li>Actes d'état civil : sans rendez-vous, le vendredi de 9h30 à 13h.</li><li>Visa : demande en ligne sur <a href=\"http://anrpts.gov.mr/fr\">anrpts.gov.mr</a>, sans rendez-vous.</li></ul><p>Section consulaire : 89 rue du Cherche-Midi, 75006 Paris. Téléphone : +33 1 45 04 88 54.</p>",
  ],
  'motif' => [
    '#type' => 'radios',
    '#title' => 'Motif du rendez-vous',
    '#required' => TRUE,
    '#prepopulate' => TRUE,
    '#options' => [
      'passeport' => 'Passeport',
      'cni' => "Carte nationale d'identité",
      'enrolement' => 'Enrôlement',
    ],
  ],
  'date_titres' => $date(['1', '2', '4'], [
    [':input[name="motif"]' => ['value' => 'passeport']],
    'or',
    [':input[name="motif"]' => ['value' => 'cni']],
  ]),
  'date_enrolement' => $date(['3', '4'], [':input[name="motif"]' => ['value' => 'enrolement']]),
  'heure' => [
    '#type' => 'select',
    '#title' => 'Heure souhaitée',
    '#required' => TRUE,
    '#options' => $hours,
  ],
  'nom' => [
    '#type' => 'textfield',
    '#title' => 'Nom complet',
    '#required' => TRUE,
  ],
  'email' => [
    '#type' => 'email',
    '#title' => 'Adresse e-mail',
    '#required' => TRUE,
  ],
  'telephone' => [
    '#type' => 'tel',
    '#title' => 'Téléphone',
    '#required' => TRUE,
  ],
  'consentement' => [
    '#type' => 'checkbox',
    '#title' => "J'accepte que ces informations soient utilisées pour traiter ma demande de rendez-vous. Elles sont supprimées après 120 jours.",
    '#required' => TRUE,
  ],
  'actions' => [
    '#type' => 'webform_actions',
    '#submit__label' => 'Envoyer la demande',
  ],
];

$mail = fn (string $id, string $to, string $subject, string $body, string $reply = ''): array => [
  'id' => 'email',
  'handler_id' => $id,
  'label' => $id === 'demande' ? "Demande envoyée à l'Ambassade" : 'Accusé de réception',
  'status' => TRUE,
  'weight' => 0,
  'settings' => [
    'states' => ['completed'],
    'to_mail' => $to,
    'from_mail' => '_default',
    'from_name' => '_default',
    'reply_to' => $reply,
    'subject' => $subject,
    'body' => $body,
    'html' => TRUE,
  ],
];

if (!Webform::load('rendez_vous')) {
  $webform = Webform::create(['id' => 'rendez_vous', 'title' => 'Prendre rendez-vous']);
  $webform->set('description', 'Demande de rendez-vous à la section consulaire.');
  $webform->set('elements', Yaml::encode($elements));
  $webform->setSettings([
    'page_submit_path' => '/rendez-vous',
    'page_confirm_path' => '/rendez-vous/confirmation',
    'confirmation_type' => 'page',
    'confirmation_title' => 'Demande envoyée',
    'confirmation_message' => "Votre demande a été transmise. Elle ne vaut pas rendez-vous tant que l'Ambassade ne l'a pas confirmée.",
    'purge' => 'completed',
    'purge_days' => 120,
  ] + $webform->getSettings());
  $webform->save();
  $handlers = \Drupal::service('plugin.manager.webform.handler');
  $webform->addWebformHandler($handlers->createInstance('email', $mail(
    'demande',
    'ambarimparis@gmail.com',
    'Demande de rendez-vous : [webform_submission:values:motif]',
    '[webform_submission:values]',
    '[webform_submission:values:email:raw]',
  )));
  // L'accusé ne recopie aucune saisie libre, pour ne pas servir de relais.
  $webform->addWebformHandler($handlers->createInstance('email', $mail(
    'accuse',
    '[webform_submission:values:email:raw]',
    'Votre demande de rendez-vous',
    "<p>Votre demande de rendez-vous a bien été reçue. Elle ne vaut pas rendez-vous tant que l'Ambassade ne l'a pas confirmée.</p>",
  )));
  $webform->save();
  echo "+ formulaire rendez_vous\n";
}

// Validation dans le back-office (module ambassade_rdv) : le statut et le
// message sont invisibles du public. La conservation dépasse le délai maximal
// de réservation (3 mois), pour ne pas effacer un rendez-vous à venir.
$webform = Webform::load('rendez_vous');
if (!$webform->getElement('statut')) {
  $elements = Yaml::decode($webform->get('elements'));
  $actions = $elements['actions'];
  unset($elements['actions']);
  $elements['consentement']['#title'] = "J'accepte que ces informations soient utilisées pour traiter ma demande de rendez-vous. Elles sont supprimées après 120 jours.";
  $elements += [
    'statut' => [
      '#type' => 'select',
      '#title' => 'Statut',
      '#options' => RendezVous::STATUTS,
      '#default_value' => 'en_attente',
      '#private' => TRUE,
    ],
    'message_ambassade' => [
      '#type' => 'textarea',
      '#title' => "Message de l'Ambassade",
      '#private' => TRUE,
    ],
    'actions' => $actions,
  ];
  $webform->set('elements', Yaml::encode($elements));
  $webform->setSettings(['purge_days' => 120] + $webform->getSettings());
  $handler = $webform->getHandler('demande');
  $configuration = $handler->getConfiguration();
  $configuration['settings']['body'] = '<p>[webform_submission:values]</p><p>À valider : <a href="[site:url]admin/content/rendez-vous">[site:url]admin/content/rendez-vous</a></p>';
  $handler->setConfiguration($configuration);
  $webform->save();
  echo "~ validation en back-office\n";
}

// Droit de valider les demandes.
foreach (['editeur', 'webmestre'] as $role) {
  user_role_grant_permissions($role, ['validate rendez vous']);
}

// Carte « Prendre rendez-vous » de l'accueil, dans toutes les langues. Drupal
// ajoute lui-même le préfixe /ar à l'adresse interne.
$storage = \Drupal::entityTypeManager()->getStorage('paragraph');
foreach ($storage->loadMultiple() as $paragraph) {
  assert($paragraph instanceof Paragraph);
  if (!$paragraph->hasField('field_titre') || !$paragraph->hasField('field_lien')
    || $paragraph->getUntranslated()->get('field_titre')->value !== 'Prendre rendez-vous') {
    continue;
  }
  foreach (array_keys($paragraph->getTranslationLanguages()) as $langcode) {
    $translation = $paragraph->getTranslation($langcode);
    if (!$translation->get('field_lien')->isEmpty() && $translation->get('field_lien')->uri !== 'internal:/rendez-vous') {
      $translation->get('field_lien')->first()->set('uri', 'internal:/rendez-vous');
      $translation->setNewRevision(FALSE);
      $translation->save();
      echo "~ carte d'accueil ($langcode)\n";
    }
  }
}

// Bouton sur les fiches qui demandent un rendez-vous.
$motifs = [
  'Passeport' => 'passeport',
  "Carte nationale d'identité" => 'cni',
  'Enrôlement' => 'enrolement',
];
$labels = ['fr' => ['', 'Prendre rendez-vous'], 'ar' => ['/ar', 'حجز موعد']];
$nodes = \Drupal::entityTypeManager()->getStorage('node');
foreach ($motifs as $title => $motif) {
  $found = $nodes->loadByProperties(['type' => 'demarche', 'title' => $title, 'status' => 1]);
  if (!$found) {
    continue;
  }
  $node = reset($found);
  $changed = FALSE;
  foreach ($labels as $langcode => [$prefix, $label]) {
    if (!$node->hasTranslation($langcode)) {
      continue;
    }
    $translation = $node->getTranslation($langcode);
    $text = (string) $translation->get('field_modalites')->value;
    if (!str_contains($text, '/rendez-vous?motif=')) {
      $link = "<p><a href=\"$prefix/rendez-vous?motif=$motif\"><strong>$label</strong></a></p>\n";
      $translation->set('field_modalites', ['value' => $link . $text, 'format' => 'basic_html']);
      $changed = TRUE;
    }
  }
  if ($changed) {
    $node->setNewRevision(TRUE);
    $node->save();
    echo "~ fiche : $title\n";
  }
}
