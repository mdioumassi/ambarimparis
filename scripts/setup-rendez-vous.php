<?php

/**
 * @file
 * Relie les contenus à la demande de rendez-vous : accueil et fiches.
 *
 * Le formulaire et ses courriels sont versionnés dans config/sync ; les
 * créneaux sont calculés par le module ambassade_rdv.
 *
 * Rejouable. Usage: drush php:script scripts/setup-rendez-vous.php.
 */

use Drupal\paragraphs\Entity\Paragraph;
use Drupal\user\Entity\Role;

// Droit de valider les demandes.
foreach (['editeur', 'webmestre'] as $role) {
  Role::load($role)?->grantPermission('validate rendez vous')->save();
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
