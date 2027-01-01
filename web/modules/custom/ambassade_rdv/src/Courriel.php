<?php

namespace Drupal\ambassade_rdv;

use Drupal\Component\Utility\Html;

/**
 * Mise en page des courriels de rendez-vous.
 *
 * Tableaux et styles en ligne : les messageries ignorent le reste. Les lignes
 * restent courtes, comme l'exige le transport des courriels.
 */
final class Courriel {

  private const VERT = '#00643c';
  private const GRIS = '#5c6661';

  /**
   * Courriel complet.
   *
   * @param string $titre
   *   Titre affiché en tête du message.
   * @param string[] $blocs
   *   Contenu déjà mis en forme par les autres méthodes.
   *
   * @return string
   *   Le document HTML.
   */
  public static function page(string $titre, array $blocs): string {
    $vert = self::VERT;
    $gris = self::GRIS;
    $titre = Html::escape($titre);
    $contenu = implode("\n", $blocs);

    return <<<HTML
      <!DOCTYPE html>
      <html lang="fr">
      <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>$titre</title>
      </head>
      <body style="margin:0;padding:0;background:#f3f5f4;color:#1b1b1b;
        font-family:'Source Sans 3',Segoe UI,Arial,sans-serif">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
      <tr><td align="center" style="padding:32px 12px">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="max-width:560px;background:#ffffff;border-radius:12px;
        border-top:4px solid $vert">
      <tr><td align="center" style="padding:28px 32px 0;font-size:13px;
        line-height:1.6;color:$gris">
      <strong style="color:$vert">Ambassade de la République Islamique
      de Mauritanie en France</strong><br>
      <span dir="rtl">سفارة الجمهورية الإسلامية الموريتانية في فرنسا</span>
      </td></tr>
      <tr><td style="padding:24px 32px 32px;font-size:16px;line-height:1.6">
      <h1 style="margin:0 0 20px;font-size:24px;line-height:1.3;
        text-align:center">$titre</h1>
      $contenu
      </td></tr>
      </table>
      <p style="max-width:560px;margin:16px 0 0;font-size:12px;color:$gris">
      Section consulaire, 89 rue du Cherche-Midi, 75006 Paris<br>
      Téléphone : +33 1 45 04 88 54</p>
      </td></tr>
      </table>
      </body>
      </html>
      HTML;
  }

  /**
   * Paragraphe en français.
   */
  public static function texte(string $texte): string {
    return '<p style="margin:0 0 12px">' . nl2br(Html::escape($texte)) . '</p>';
  }

  /**
   * Paragraphe en arabe, de droite à gauche.
   */
  public static function arabe(string $texte): string {
    return '<p dir="rtl" lang="ar" style="margin:0 0 12px;text-align:right">'
      . Html::escape($texte) . '</p>';
  }

  /**
   * Récapitulatif : une ligne par information.
   *
   * @param array<string, string> $lignes
   *   Les valeurs, par intitulé.
   */
  public static function details(array $lignes): string {
    $rows = '';
    foreach ($lignes as $intitule => $valeur) {
      $rows .= "\n" . '<tr><td style="padding:10px 16px;color:' . self::GRIS
        . ';font-size:14px;vertical-align:top">' . Html::escape($intitule)
        . '</td>' . "\n" . '<td align="right" style="padding:10px 16px;font-weight:bold">'
        . Html::escape($valeur) . '</td></tr>';
    }
    return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"'
      . "\n" . 'style="margin:8px 0 20px;background:#f1f7f4;border-radius:10px">'
      . $rows . "\n</table>";
  }

  /**
   * Bouton d'action, suivi de son adresse pour qui ne peut pas cliquer.
   */
  public static function bouton(string $libelle, string $url): string {
    $url = Html::escape($url);
    return '<p style="margin:24px 0 12px;text-align:center"><a href="' . $url . '"'
      . "\n" . 'style="display:inline-block;padding:14px 28px;background:' . self::VERT
      . ';' . "\n" . 'color:#ffffff;border-radius:999px;font-weight:bold;text-decoration:none">'
      . Html::escape($libelle) . '</a></p>' . "\n"
      . '<p style="margin:0;font-size:12px;text-align:center;word-break:break-all;color:'
      . self::GRIS . '">' . "\n" . $url . '</p>';
  }

}
