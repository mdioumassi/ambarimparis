<?php

namespace Drupal\ambassade_rdv\Form;

use Drupal\ambassade_rdv\RendezVous;
use Drupal\Component\Utility\Html;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Mail\MailManagerInterface;
use Drupal\Core\Url;
use Drupal\webform\Plugin\WebformHandlerMessageInterface;
use Drupal\webform\WebformSubmissionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Confirmation de son rendez-vous par le demandeur, depuis le lien reçu.
 *
 * Un bouton, et non la seule visite du lien : les antivirus de messagerie
 * ouvrent les liens et valideraient à la place du demandeur.
 */
final class ValidationForm extends FormBase {

  /**
   * La demande à valider.
   */
  protected WebformSubmissionInterface $submission;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected LanguageManagerInterface $languageManager,
    protected MailManagerInterface $mailManager,
    protected DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static(
      $container->get('entity_type.manager'),
      $container->get('language_manager'),
      $container->get('plugin.manager.mail'),
      $container->get('date.formatter'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'ambassade_rdv_validation';
  }

  /**
   * {@inheritdoc}
   *
   * @param array<string, mixed> $form
   *   Le formulaire.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   L'état du formulaire.
   * @param string $token
   *   Le jeton de la demande.
   *
   * @return array<string, mixed>
   *   La page de validation.
   */
  public function buildForm(array $form, FormStateInterface $form_state, string $token = ''): array {
    $submissions = $this->entityTypeManager->getStorage('webform_submission')
      ->loadByProperties(['webform_id' => 'rendez_vous', 'token' => $token]);
    if (!$token || !$submissions) {
      throw new NotFoundHttpException();
    }
    $this->submission = reset($submissions);
    $request = RendezVous::values($this->submission);
    $statut = $request['statut'];
    $form['#cache']['max-age'] = 0;
    $form['#title'] = match ($statut) {
      'a_confirmer' => $this->tr('Confirmez votre rendez-vous', 'أكدوا موعدكم'),
      'confirme' => $this->tr('Rendez-vous confirmé', 'تم تأكيد الموعد'),
      'expire' => $this->tr('Délai dépassé', 'انتهت المهلة'),
      'refuse' => $this->tr('Demande non acceptée', 'لم يقبل الطلب'),
      default => $this->tr('Demande reçue', 'تم استلام الطلب'),
    };
    $form['#attributes']['class'][] = 'rdv-validation';
    $form['#attributes']['class'][] = 'rdv-validation--' . str_replace('_', '-', $statut);
    $form['creneau'] = ['#markup' => $this->ticket($request)];

    $text = match ($statut) {
      'a_confirmer' => $this->tr('Ce créneau vous est réservé jusqu’à @heure.', 'هذا الموعد محجوز لكم إلى غاية @heure.'),
      'expire' => $this->tr('Le délai de 10 minutes est écoulé : cette demande est annulée.', 'انتهت مهلة 10 دقائق: تم إلغاء هذا الطلب.'),
      'refuse' => $this->tr("Cette demande n'a pas pu être acceptée.", 'تعذر قبول هذا الطلب.'),
      'confirme' => $this->tr('Votre convocation vous a été envoyée par courriel.', 'أرسلنا إليكم الاستدعاء بالبريد الإلكتروني.'),
      default => $this->tr("L'Ambassade vous confirmera le rendez-vous par courriel.", 'ستؤكد لكم السفارة الموعد بالبريد الإلكتروني.'),
    };
    $limit = $this->dateFormatter->format((int) $this->submission->getCompletedTime() + RendezVous::DELAI, 'custom', 'H:i');
    $form['texte'] = [
      '#markup' => '<p class="rdv-validation__texte">' . str_replace('@heure', '<strong>' . $limit . '</strong>', $text) . '</p>',
    ];

    if ($statut === 'a_confirmer') {
      $form['actions'] = ['#type' => 'actions'];
      $form['actions']['submit'] = [
        '#type' => 'submit',
        '#value' => $this->tr('Valider mon rendez-vous', 'تأكيد موعدي'),
        '#button_type' => 'primary',
      ];
    }
    elseif (in_array($statut, ['expire', 'refuse'], TRUE)) {
      $form['retour'] = [
        '#type' => 'link',
        '#title' => $this->tr('Choisir un nouveau créneau', 'اختيار موعد جديد'),
        '#url' => Url::fromRoute('entity.webform.canonical', ['webform' => 'rendez_vous']),
        '#attributes' => ['class' => ['rdv-validation__retour']],
      ];
    }
    return $form;
  }

  /**
   * {@inheritdoc}
   *
   * @param array<string, mixed> $form
   *   Le formulaire.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   L'état du formulaire.
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    // La page réaffichée dit le statut : déjà validée ou annulée, rien à faire.
    if (RendezVous::values($this->submission)['statut'] !== 'a_confirmer') {
      return;
    }
    $this->submission->setElementData('statut', 'confirme');
    $this->submission->save();

    $request = RendezVous::values($this->submission);
    $result = $this->mailManager->mail('ambassade_rdv', 'confirme', $request['email'], 'fr', [
      'request' => $request,
      'message' => '',
    ]);
    if (empty($result['result'])) {
      $this->messenger()->addWarning($this->tr("Votre rendez-vous est confirmé, mais le courriel récapitulatif n'est pas parti.", 'تم تأكيد موعدكم، لكن تعذر إرسال رسالة التأكيد.'));
    }

    // L'Ambassade n'est prévenue que des rendez-vous confirmés.
    $handler = $this->submission->getWebform()->getHandler('demande');
    assert($handler instanceof WebformHandlerMessageInterface);
    $handler->sendMessage($this->submission, $handler->getMessage($this->submission));
  }

  /**
   * Le créneau, présenté comme un billet : date, heure et motif.
   *
   * @param array<string, string> $request
   *   La demande.
   */
  private function ticket(array $request): string {
    $time = strtotime($this->submission->getElementData('jour') . ' 12:00');
    $date = [];
    foreach (['l' => 'jour', 'j' => 'numero', 'F' => 'mois'] as $format => $name) {
      $value = $this->dateFormatter->format($time, 'custom', $format);
      $date[] = '<span class="rdv-date__' . $name . '">' . Html::escape($value) . '</span>';
    }
    return '<div class="rdv-billet"><div class="rdv-billet__date">' . implode(' ', $date) . '</div>'
      . '<div class="rdv-billet__infos"><span class="rdv-billet__heure">' . Html::escape($request['heure']) . '</span>'
      . '<span>' . Html::escape($request['motif']) . '</span>'
      . '<span class="rdv-billet__reference">' . Html::escape($request['reference']) . '</span></div></div>';
  }

  /**
   * Texte dans la langue de la page.
   */
  private function tr(string $fr, string $ar): string {
    return $this->languageManager->getCurrentLanguage()->getId() === 'ar' ? $ar : $fr;
  }

}
