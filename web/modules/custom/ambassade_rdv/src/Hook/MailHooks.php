<?php

namespace Drupal\ambassade_rdv\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Courriels envoyés au demandeur, en français et en arabe.
 */
class MailHooks {

  /**
   * Implements hook_mail().
   *
   * @param string $key
   *   Statut : « confirme » ou « refuse ».
   * @param array<string, mixed> $message
   *   Le courriel à compléter.
   * @param array<string, mixed> $params
   *   La demande et le message facultatif de l'Ambassade.
   */
  #[Hook('mail')]
  public function mail(string $key, array &$message, array $params): void {
    $request = $params['request'];
    $confirmed = $key === 'confirme';
    $message['subject'] = $confirmed ? 'Votre rendez-vous est confirmé / تم تأكيد موعدكم' : 'Votre demande de rendez-vous / طلب موعدكم';
    $message['body'][] = $confirmed
      ? "Votre rendez-vous du {$request['date']} à {$request['heure']} ({$request['motif']}) est confirmé."
      : "Votre demande de rendez-vous du {$request['date']} à {$request['heure']} ({$request['motif']}) n'a pas pu être acceptée.";
    $message['body'][] = $confirmed
      ? "تم تأكيد موعدكم بتاريخ {$request['date']} على الساعة {$request['heure']}."
      : "تعذر قبول طلب موعدكم بتاريخ {$request['date']} على الساعة {$request['heure']}.";
    if ($params['message'] !== '') {
      $message['body'][] = $params['message'];
    }
    $message['body'][] = "Section consulaire : 89 rue du Cherche-Midi, 75006 Paris. Téléphone : +33 1 45 04 88 54.";
  }

}
