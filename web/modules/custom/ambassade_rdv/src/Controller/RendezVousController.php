<?php

namespace Drupal\ambassade_rdv\Controller;

use Drupal\ambassade_rdv\RendezVous;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Url;

/**
 * Liste des demandes de rendez-vous.
 */
class RendezVousController extends ControllerBase {

  /**
   * Tableau des demandes : les demandes en attente d'abord, puis par date.
   *
   * @return array<string, mixed>
   *   Le tableau à afficher.
   */
  public function list(): array {
    $submissions = $this->entityTypeManager()->getStorage('webform_submission')
      ->loadByProperties(['webform_id' => 'rendez_vous', 'in_draft' => 0]);
    $requests = [];
    foreach ($submissions as $id => $submission) {
      $requests[$id] = RendezVous::values($submission);
    }
    $key = fn (array $request): array => [$request['statut'] !== 'en_attente', $request['tri']];
    uasort($requests, fn (array $a, array $b): int => $key($a) <=> $key($b));

    $rows = [];
    foreach ($requests as $id => $request) {
      $links = [];
      // Rien à décider tant que le demandeur n'a pas validé sa demande.
      $actions = in_array($request['statut'], ['a_confirmer', 'expire'], TRUE)
        ? []
        : ['confirme' => 'Confirmer', 'refuse' => 'Refuser'];
      foreach ($actions as $statut => $label) {
        if ($request['statut'] !== $statut) {
          $links[$statut] = [
            'title' => $label,
            'url' => Url::fromRoute('ambassade_rdv.decision', [
              'webform_submission' => $id,
              'statut' => $statut,
            ]),
          ];
        }
      }
      $rows[] = [
        RendezVous::STATUTS[$request['statut']],
        "{$request['date']} à {$request['heure']}",
        $request['motif'],
        $request['nom'],
        $request['email'],
        $request['telephone'],
        ['data' => ['#type' => 'operations', '#links' => $links]],
      ];
    }

    return [
      '#type' => 'table',
      '#header' => ['Statut', 'Date souhaitée', 'Motif', 'Nom', 'E-mail', 'Téléphone', 'Actions'],
      '#rows' => $rows,
      '#empty' => 'Aucune demande de rendez-vous.',
      '#cache' => ['tags' => ['webform_submission_list']],
    ];
  }

}
