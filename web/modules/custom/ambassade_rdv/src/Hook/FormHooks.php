<?php

namespace Drupal\ambassade_rdv\Hook;

use Drupal\ambassade_rdv\Creneaux;
use Drupal\Component\Render\MarkupInterface;
use Drupal\Component\Utility\Html;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\Markup;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\webform\WebformSubmissionForm;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Propose les dates et heures encore libres dans le formulaire.
 */
class FormHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_form_alter().
   *
   * @param array<string, mixed> $form
   *   Le formulaire.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   L'état du formulaire.
   * @param string $form_id
   *   L'identifiant du formulaire.
   */
  #[Hook('form_alter')]
  public function formAlter(array &$form, FormStateInterface $form_state, string $form_id): void {
    if (($form['#webform_id'] ?? '') !== 'rendez_vous' || !isset($form['elements']['page_jour'])) {
      return;
    }
    // Les places changent à tout moment : rien ne doit être mis en cache.
    $form['#cache']['max-age'] = 0;

    $data = self::data($form_state);
    $free = Creneaux::libres($data['motif'] ?? '');
    $day = $data['jour'] ?? '';

    $days = [];
    foreach (array_keys($free) as $date) {
      $days[$date] = $this->tile($date);
    }
    $form['elements']['page_jour']['jour']['#options'] = $days;
    $hours = $free[$day] ?? [];
    $form['elements']['page_heure']['heure']['#options'] = array_combine($hours, $hours);

    if (!$days) {
      $form['elements']['page_jour']['jour']['#description'] = $this->t('Aucune date disponible pour ce motif. Réessayez plus tard.');
    }
    if ($day) {
      $form['elements']['page_heure']['date_choisie'] = [
        '#markup' => '<p><strong>' . $this->date($day) . '</strong></p>',
        '#weight' => -10,
      ];
      $form['elements']['page_coordonnees']['creneau_choisi'] = [
        '#markup' => '<p><strong>' . $this->date($day) . ' — ' . ($data['heure'] ?? '') . '</strong></p>',
        '#weight' => -10,
      ];
    }
    $form['elements']['page_coordonnees']['consentement']['#element_validate'][] = [static::class, 'validateSlot'];
  }

  /**
   * Refuse un créneau pris entre son choix et l'envoi de la demande.
   *
   * @param array<mixed> $element
   *   L'élément validé.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   L'état du formulaire.
   */
  public static function validateSlot(array &$element, FormStateInterface $form_state): void {
    $data = self::data($form_state);
    $slot = ($data['jour'] ?? '') . ' ' . ($data['heure'] ?? '');
    // Le verrou, libéré en fin de requête, départage deux envois simultanés.
    if (!\Drupal::lock()->acquire("ambassade_rdv:$slot")
      || (Creneaux::reserves()[$slot] ?? 0) >= Creneaux::PLACES) {
      $form_state->setError($element, t("Ce créneau vient d'être réservé. Revenez en arrière pour en choisir un autre."));
    }
  }

  /**
   * Réponses déjà données aux étapes du formulaire.
   *
   * @return array<string, mixed>
   *   Les valeurs, par élément.
   */
  private static function data(FormStateInterface $form_state): array {
    $form = $form_state->getFormObject();
    $submission = $form instanceof WebformSubmissionForm ? $form->getEntity() : NULL;
    return $submission instanceof WebformSubmissionInterface ? $submission->getData() : [];
  }

  /**
   * Date présentée comme un feuillet de calendrier : jour, numéro, mois.
   */
  private function tile(string $date): MarkupInterface {
    $parts = [];
    foreach (['l' => 'jour', 'j' => 'numero', 'F' => 'mois'] as $format => $name) {
      $value = \Drupal::service('date.formatter')->format(strtotime("$date 12:00"), 'custom', $format);
      $parts[] = '<span class="rdv-date__' . $name . '">' . Html::escape($value) . '</span>';
    }
    return Markup::create(implode(' ', $parts));
  }

  /**
   * Date en toutes lettres, dans la langue de la page.
   */
  private function date(string $date): string {
    return \Drupal::service('date.formatter')->format(strtotime("$date 12:00"), 'custom', 'l j F Y');
  }

}
