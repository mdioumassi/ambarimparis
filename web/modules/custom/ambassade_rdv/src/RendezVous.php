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
  ];

  /**
   * Valeurs lisibles d'une demande.
   *
   * @return array<string, string>
   *   Motif, date, heure, coordonnées et statut.
   */
  public static function values(WebformSubmissionInterface $submission): array {
    $data = $submission->getData() + ['statut' => 'en_attente'];
    $motif = $submission->getWebform()->getElement('motif')['#options'][$data['motif'] ?? ''] ?? '';
    // Le formulaire a un champ date par planning : un seul est rempli.
    $date = ($data['date_titres'] ?? '') ?: ($data['date_enrolement'] ?? '');

    return [
      'motif' => (string) $motif,
      'date' => $date ? date('d/m/Y', strtotime($date)) : '',
      'tri' => $date . ' ' . ($data['heure'] ?? ''),
      'heure' => $data['heure'] ?? '',
      'nom' => $data['nom'] ?? '',
      'email' => $data['email'] ?? '',
      'telephone' => $data['telephone'] ?? '',
      'statut' => $data['statut'] ?: 'en_attente',
    ];
  }

}
