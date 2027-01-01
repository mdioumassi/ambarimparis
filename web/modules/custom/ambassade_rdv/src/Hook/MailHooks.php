<?php

namespace Drupal\ambassade_rdv\Hook;

use Drupal\ambassade_rdv\Convocation;
use Drupal\ambassade_rdv\Courriel;
use Drupal\ambassade_rdv\RendezVous;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Url;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Courriels des rendez-vous, au demandeur et à l'Ambassade.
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
    $slot = "{$request['date']} à {$request['heure']}";
    $message['subject'] = $confirmed ? 'Votre rendez-vous est confirmé / تم تأكيد موعدكم' : 'Votre demande de rendez-vous / طلب موعدكم';

    $blocks = [
      Courriel::texte($confirmed ? 'Nous vous attendons à la section consulaire.' : "Votre demande de rendez-vous n'a pas pu être acceptée."),
      Courriel::arabe($confirmed ? 'تم تأكيد موعدكم. ننتظركم في القسم القنصلي.' : 'تعذر قبول طلب موعدكم.'),
      Courriel::details([
        'Date' => $request['date'],
        'Heure' => $request['heure'],
        'Motif' => $request['motif'],
        'Référence' => $request['reference'],
      ]),
    ];
    if ($confirmed) {
      $blocks[] = Courriel::texte('Votre convocation est jointe en PDF. Présentez-la le jour du rendez-vous.');
      $blocks[] = Courriel::arabe('استدعاؤكم مرفق بهذه الرسالة. يرجى تقديمه يوم الموعد.');
      $message['params']['attachments'][] = [
        'filecontent' => Convocation::pdf($request),
        'filename' => "convocation-{$request['reference']}.pdf",
        'filemime' => 'application/pdf',
      ];
    }
    else {
      $blocks[] = Courriel::texte("Toute convocation reçue pour le $slot est annulée.");
      $blocks[] = Courriel::arabe('يلغى أي استدعاء سابق لهذا الموعد.');
    }
    if ($params['message'] !== '') {
      $blocks[] = Courriel::texte($params['message']);
    }

    // RdvMail garde le HTML au lieu de le convertir en texte.
    $message['params']['html'] = TRUE;
    $message['headers']['Content-Type'] = 'text/html; charset=UTF-8';
    $message['body'] = [Courriel::page($confirmed ? 'Rendez-vous confirmé' : 'Rendez-vous non accepté', $blocks)];
  }

  /**
   * Implements hook_mail_alter().
   *
   * Habille les deux courriels que Webform envoie pour les rendez-vous.
   *
   * @param array<string, mixed> $message
   *   Le courriel préparé par Webform.
   */
  #[Hook('mail_alter')]
  public function mailAlter(array &$message): void {
    $submission = $message['params']['webform_submission'] ?? NULL;
    if (!$submission instanceof WebformSubmissionInterface || $submission->getWebform()->id() !== 'rendez_vous') {
      return;
    }
    $request = RendezVous::values($submission);
    $details = [
      'Date' => $request['date'],
      'Heure' => $request['heure'],
      'Motif' => $request['motif'],
    ];

    if ($message['key'] === 'rendez_vous_accuse') {
      $url = Url::fromRoute('ambassade_rdv.validation', ['token' => $submission->getToken()], ['absolute' => TRUE])->toString();
      $message['body'] = [
        Courriel::page('Validez votre rendez-vous', [
          Courriel::texte('Pour conserver ce créneau, validez-le dans les 10 minutes. Passé ce délai, il est annulé.'),
          Courriel::arabe('للاحتفاظ بموعدكم، أكدوه خلال 10 دقائق، وإلا سيتم إلغاؤه.'),
          Courriel::details($details),
          Courriel::bouton('Valider mon rendez-vous / تأكيد موعدي', $url),
        ]),
      ];
    }
    elseif ($message['key'] === 'rendez_vous_demande') {
      $url = Url::fromRoute('ambassade_rdv.list', [], ['absolute' => TRUE])->toString();
      $message['body'] = [
        Courriel::page('Nouveau rendez-vous', [
          Courriel::texte('Le demandeur a confirmé ce rendez-vous.'),
          Courriel::details($details + [
            'Nom' => $request['nom'],
            'E-mail' => $request['email'],
            'Téléphone' => $request['telephone'],
            'Référence' => $request['reference'],
          ]),
          Courriel::bouton('Voir les rendez-vous', $url),
        ]),
      ];
    }
  }

}
