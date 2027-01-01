<?php

namespace Drupal\ambassade_rdv\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Toute nouvelle demande attend la validation du demandeur.
 */
class RequestHooks {

  /**
   * Implements hook_ENTITY_TYPE_presave().
   */
  #[Hook('webform_submission_presave')]
  public function presave(WebformSubmissionInterface $submission): void {
    if ($submission->isNew() && !$submission->isDraft() && $submission->getWebform()->id() === 'rendez_vous') {
      $submission->setElementData('statut', 'a_confirmer');
    }
  }

}
