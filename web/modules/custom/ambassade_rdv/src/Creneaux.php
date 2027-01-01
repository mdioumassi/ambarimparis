<?php

namespace Drupal\ambassade_rdv;

/**
 * Créneaux de rendez-vous : planning, réservations et places libres.
 *
 * [À VALIDER] : jours, heures, nombre de guichets et jours fériés.
 */
final class Creneaux {

  /**
   * Jours d'accueil par motif (1 = lundi), selon le planning de l'Ambassade.
   */
  public const JOURS = [
    'passeport' => [1, 2, 4],
    'cni' => [1, 2, 4],
    'enrolement' => [3, 4],
  ];

  /**
   * Nombre de personnes reçues sur un même créneau, tous motifs confondus.
   */
  public const PLACES = 1;

  /**
   * Heures proposées : toutes les demi-heures de 9h30 à 13h30.
   *
   * @return string[]
   *   Les heures au format HH:MM.
   */
  public static function heures(): array {
    return array_map(
      fn (int $minutes): string => sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60),
      range(570, 810, 30),
    );
  }

  /**
   * Créneaux libres d'un motif, de demain à trois mois.
   *
   * @return array<string, string[]>
   *   Les heures libres, par date (AAAA-MM-JJ). Les jours complets sont omis.
   */
  public static function libres(string $motif): array {
    $taken = self::reserves();
    $free = [];
    $last = new \DateTimeImmutable('+3 months');
    for ($day = new \DateTimeImmutable('tomorrow'); $day <= $last; $day = $day->modify('+1 day')) {
      if (!in_array((int) $day->format('N'), self::JOURS[$motif] ?? [], TRUE)) {
        continue;
      }
      $date = $day->format('Y-m-d');
      $hours = array_values(array_filter(
        self::heures(),
        fn (string $hour): bool => ($taken["$date $hour"] ?? 0) < self::PLACES,
      ));
      if ($hours) {
        $free[$date] = $hours;
      }
    }
    return $free;
  }

  /**
   * Nombre de demandes par créneau.
   *
   * Une demande refusée, ou non validée à temps, libère sa place.
   *
   * La requête lit directement la table : Webform peut rendre une demande
   * sans ses données lorsqu'elle est rechargée.
   *
   * @return array<string, int>
   *   Le nombre de demandes, par « AAAA-MM-JJ HH:MM ».
   */
  public static function reserves(): array {
    $query = \Drupal::database()->select('webform_submission', 's');
    $query->condition('s.webform_id', 'rendez_vous');
    $query->condition('s.in_draft', 0);
    $query->join('webform_submission_data', 'j', "j.sid = s.sid AND j.name = 'jour'");
    $query->join('webform_submission_data', 'h', "h.sid = s.sid AND h.name = 'heure'");
    $query->leftJoin('webform_submission_data', 't', "t.sid = s.sid AND t.name = 'statut'");
    $query->addExpression("CONCAT(j.value, ' ', h.value)", 'creneau');
    $query->addField('t', 'value', 'statut');
    $query->addField('s', 'completed');

    $taken = [];
    foreach ($query->execute() as $row) {
      if (!in_array(RendezVous::statut($row->statut, (int) $row->completed), ['refuse', 'expire'], TRUE)) {
        $taken[$row->creneau] = ($taken[$row->creneau] ?? 0) + 1;
      }
    }
    return $taken;
  }

}
