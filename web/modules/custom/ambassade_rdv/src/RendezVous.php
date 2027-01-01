<?php

namespace Drupal\ambassade_rdv;

use Drupal\webform\WebformSubmissionInterface;

/**
 * Lecture d'une demande de rendez-vous.
 */
final class RendezVous {

  public const STATUTS = [
    'en_attente' => 'En attente',
    'confirme' => 'Confirmé',
    'refuse' => 'Refusé',
    'a_confirmer' => 'À valider par le demandeur',
    'expire' => 'Annulé (non validé)',
  ];

  /**
   * Secondes laissées au demandeur pour valider sa demande par courriel.
   */
  public const DELAI = 600;

  /**
   * Statut effectif : une demande non validée à temps est annulée.
   *
   * L'annulation est déduite à la lecture : le créneau se libère à la minute
   * près, sans attendre le cron.
   */
  public static function statut(?string $statut, int $completed): string {
    $statut = $statut ?: 'en_attente';
    if ($statut === 'a_confirmer' && $completed + self::DELAI < \Drupal::time()->getCurrentTime()) {
      return 'expire';
    }
    return $statut;
  }

  /**
   * Valeurs lisibles d'une demande.
   *
   * @return array<string, string>
   *   Référence, motif, date, heure, coordonnées et statut.
   */
  public static function values(WebformSubmissionInterface $submission): array {
    $data = $submission->getData();
    $motif = $submission->getWebform()->getElement('motif')['#options'][$data['motif'] ?? ''] ?? '';
    $date = $data['jour'] ?? '';

    return [
      'reference' => 'RDV-' . $submission->id() . '-' . strtoupper(substr(hash('sha256', (string) $submission->getToken()), 0, 6)),
      'motif' => (string) $motif,
      'motif_cle' => $data['motif'] ?? '',
      'date' => $date ? date('d/m/Y', strtotime($date)) : '',
      'tri' => $date . ' ' . ($data['heure'] ?? ''),
      'heure' => $data['heure'] ?? '',
      'nom' => $data['nom'] ?? '',
      'email' => $data['email'] ?? '',
      'telephone' => $data['telephone'] ?? '',
      'statut' => self::statut($data['statut'] ?? NULL, (int) $submission->getCompletedTime()),
    ];
  }

}
