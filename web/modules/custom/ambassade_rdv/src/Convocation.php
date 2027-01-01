<?php

namespace Drupal\ambassade_rdv;

use Drupal\Component\Utility\Html;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

/**
 * Convocation au rendez-vous, en PDF, en français et en arabe.
 *
 * [À VALIDER] : intitulés officiels et consignes données au demandeur.
 */
final class Convocation {

  /**
   * Motifs en arabe, comme dans le formulaire.
   */
  private const MOTIFS_AR = [
    'passeport' => 'جواز السفر',
    'cni' => 'بطاقة التعريف الوطنية',
    'enrolement' => 'التقييد في سجل السكان',
  ];

  /**
   * Fabrique le PDF.
   *
   * @param array<string, string> $request
   *   La demande, telle que lue par RendezVous::values().
   *
   * @return string
   *   Le contenu du fichier.
   */
  public static function pdf(array $request): string {
    $pdf = new Mpdf([
      'format' => 'A4',
      'tempDir' => \Drupal::service('file_system')->getTempDirectory() . '/mpdf',
      'autoScriptToLang' => TRUE,
      'autoLangToFont' => TRUE,
    ]);
    $pdf->SetTitle('Convocation ' . $request['reference']);
    $pdf->WriteHTML(self::html($request));
    return $pdf->Output('', Destination::STRING_RETURN);
  }

  /**
   * Mise en page de la convocation.
   *
   * @param array<string, string> $request
   *   La demande.
   */
  private static function html(array $request): string {
    $value = array_map([Html::class, 'escape'], $request);
    $motif_ar = self::MOTIFS_AR[$request['motif_cle']] ?? '';
    $rows = '';
    foreach ([
      ['Référence', $value['reference'], 'المرجع'],
      ['Nom', $value['nom'], 'الاسم'],
      ['Motif', $value['motif'] . '<br>' . $motif_ar, 'السبب'],
      ['Date', $value['date'], 'التاريخ'],
      ['Heure', $value['heure'], 'الساعة'],
    ] as [$fr, $text, $ar]) {
      $rows .= "<tr><td class=\"fr\">$fr</td><td class=\"valeur\">$text</td><td class=\"ar\" dir=\"rtl\">$ar</td></tr>";
    }

    return <<<HTML
      <style>
        body { color: #1b1b1b; font-size: 11pt; }
        .entete { text-align: center; border-bottom: 3px solid #00643c; padding-bottom: 5mm; }
        h1 { text-align: center; color: #00643c; font-size: 20pt; margin: 10mm 0 8mm; }
        table { width: 100%; border-collapse: collapse; }
        td { border-bottom: 1px solid #cccccc; padding: 4mm 2mm; vertical-align: top; }
        .fr { width: 22%; } .ar { width: 22%; text-align: right; }
        .valeur { text-align: center; font-weight: bold; }
        .consigne { margin-top: 10mm; }
        .pied { margin-top: 20mm; font-size: 9pt; text-align: center; }
      </style>
      <div class="entete">
        <strong>Ambassade de la République Islamique de Mauritanie en France</strong><br>
        <span dir="rtl">سفارة الجمهورية الإسلامية الموريتانية في فرنسا</span><br>
        Section consulaire — <span dir="rtl">القسم القنصلي</span>
      </div>
      <h1>Convocation — <span dir="rtl">استدعاء</span></h1>
      <table>$rows</table>
      <p class="consigne">Présentez-vous à l'heure indiquée avec cette convocation (imprimée ou sur votre téléphone) et une pièce d'identité.</p>
      <p class="consigne" dir="rtl" style="text-align: right">يرجى الحضور في الموعد المحدد مصحوبين بهذا الاستدعاء (مطبوعا أو على الهاتف) وبوثيقة هوية.</p>
      <div class="pied">89 rue du Cherche-Midi, 75006 Paris — Téléphone : +33 1 45 04 88 54</div>
      HTML;
  }

}
