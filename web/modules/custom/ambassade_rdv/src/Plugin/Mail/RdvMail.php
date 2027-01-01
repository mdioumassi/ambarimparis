<?php

namespace Drupal\ambassade_rdv\Plugin\Mail;

use Drupal\Core\Mail\Attribute\Mail;
use Drupal\Core\Mail\Plugin\Mail\PhpMail;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\MixedPart;
use Symfony\Component\Mime\Part\TextPart;

/**
 * Courriel PHP en HTML avec pièces jointes, que le cœur ne sait pas envoyer.
 *
 * Les pièces sont lues dans $message['params']['attachments'], sous la forme
 * attendue aussi par le module SMTP.
 */
#[Mail(
  id: 'ambassade_rdv_mail',
  label: new TranslatableMarkup('Rendez-vous : courriel avec pièce jointe'),
  description: new TranslatableMarkup('PHP mail() avec pièces jointes.'),
)]
class RdvMail extends PhpMail {

  /**
   * {@inheritdoc}
   *
   * @param array<string, mixed> $message
   *   Le courriel.
   *
   * @return array<string, mixed>
   *   Le courriel mis en forme.
   */
  public function format(array $message) {
    if (empty($message['params']['html'])) {
      return parent::format($message);
    }
    $message['body'] = implode("\n", $message['body']);
    return $message;
  }

  /**
   * {@inheritdoc}
   *
   * @param array<string, mixed> $message
   *   Le courriel.
   */
  public function mail(array $message) {
    $attachments = $message['params']['attachments'] ?? [];
    if ($attachments) {
      $subtype = empty($message['params']['html']) ? 'plain' : 'html';
      $parts = [new TextPart((string) $message['body'], 'utf-8', $subtype)];
      foreach ($attachments as $file) {
        $parts[] = new DataPart($file['filecontent'], $file['filename'], $file['filemime']);
      }
      $mime = new MixedPart(...$parts);
      $type = $mime->getPreparedHeaders()->get('Content-Type');
      $message['headers']['Content-Type'] = $type->getBodyAsString();
      unset($message['headers']['Content-Transfer-Encoding']);
      $message['body'] = $mime->bodyToString();
    }
    return parent::mail($message);
  }

}
