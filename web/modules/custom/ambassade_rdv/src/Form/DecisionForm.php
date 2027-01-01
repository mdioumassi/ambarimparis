<?php

namespace Drupal\ambassade_rdv\Form;

use Drupal\ambassade_rdv\Creneaux;
use Drupal\ambassade_rdv\RendezVous;
use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Mail\MailManagerInterface;
use Drupal\Core\Url;
use Drupal\webform\WebformSubmissionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Confirme ou refuse une demande et prévient le demandeur.
 */
final class DecisionForm extends ConfirmFormBase {

  /**
   * La demande traitée.
   */
  protected WebformSubmissionInterface $submission;

  /**
   * Le statut à appliquer.
   */
  protected string $statut;

  public function __construct(protected MailManagerInterface $mailManager) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container): static {
    return new static($container->get('plugin.manager.mail'));
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'ambassade_rdv_decision';
  }

  /**
   * {@inheritdoc}
   */
  public function getQuestion() {
    $request = RendezVous::values($this->submission);
    $verb = $this->statut === 'confirme' ? 'Confirmer' : 'Refuser';
    return $this->t('@verb le rendez-vous de @nom, le @date à @heure (@motif) ?', [
      '@verb' => $verb,
      '@nom' => $request['nom'],
      '@date' => $request['date'],
      '@heure' => $request['heure'],
      '@motif' => $request['motif'],
    ]);
  }

  /**
   * {@inheritdoc}
   */
  public function getDescription() {
    return $this->t('Un courriel sera envoyé à @email.', ['@email' => RendezVous::values($this->submission)['email']]);
  }

  /**
   * {@inheritdoc}
   */
  public function getConfirmText() {
    return $this->statut === 'confirme' ? $this->t('Confirmer') : $this->t('Refuser');
  }

  /**
   * {@inheritdoc}
   */
  public function getCancelUrl(): Url {
    return Url::fromRoute('ambassade_rdv.list');
  }

  /**
   * {@inheritdoc}
   *
   * @param array<string, mixed> $form
   *   Le formulaire.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   L'état du formulaire.
   * @param \Drupal\webform\WebformSubmissionInterface|null $webform_submission
   *   La demande, tirée de l'adresse.
   * @param string $statut
   *   Statut : « confirme » ou « refuse ».
   *
   * @return array<string, mixed>
   *   Le formulaire de confirmation.
   */
  public function buildForm(array $form, FormStateInterface $form_state, ?WebformSubmissionInterface $webform_submission = NULL, string $statut = ''): array {
    if (!$webform_submission || $webform_submission->getWebform()->id() !== 'rendez_vous') {
      throw new NotFoundHttpException();
    }
    $this->submission = $webform_submission;
    $this->statut = $statut;
    $form['message'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Message au demandeur (facultatif)'),
      '#description' => $this->t('Ajouté au courriel : pièces à apporter, autre créneau proposé, etc.'),
    ];
    return parent::buildForm($form, $form_state);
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
    // Garde-fou : Webform peut rendre une demande sans ses données lorsqu'elle
    // est rechargée ; l'enregistrer les effacerait.
    if (empty($this->submission->getElementData('email'))) {
      $this->messenger()->addError($this->t("La demande n'a pas pu être lue. Rien n'a été modifié, veuillez réessayer."));
      $form_state->setRedirectUrl($this->getCancelUrl());
      return;
    }
    if (in_array(RendezVous::values($this->submission)['statut'], ['a_confirmer', 'expire'], TRUE)) {
      $this->messenger()->addError($this->t("Le demandeur n'a pas validé cette demande. Elle n'a pas été modifiée."));
      $form_state->setRedirectUrl($this->getCancelUrl());
      return;
    }
    // Reprendre une demande refusée suppose que son créneau soit encore libre.
    $slot = $this->submission->getElementData('jour') . ' ' . $this->submission->getElementData('heure');
    if ($this->statut === 'confirme' && $this->submission->getElementData('statut') === 'refuse'
      && (Creneaux::reserves()[$slot] ?? 0) >= Creneaux::PLACES) {
      $this->messenger()->addError($this->t("Ce créneau a été réservé entre-temps. La demande n'a pas été modifiée."));
      $form_state->setRedirectUrl($this->getCancelUrl());
      return;
    }
    $message = trim($form_state->getValue('message'));
    $this->submission->setElementData('statut', $this->statut);
    $this->submission->setElementData('message_ambassade', $message);
    $this->submission->save();

    $request = RendezVous::values($this->submission);
    $result = $this->mailManager->mail('ambassade_rdv', $this->statut, $request['email'], 'fr', [
      'request' => $request,
      'message' => $message,
    ]);
    if (!empty($result['result'])) {
      $this->messenger()->addStatus($this->t('Demande traitée, courriel envoyé à @email.', ['@email' => $request['email']]));
    }
    else {
      $this->messenger()->addError($this->t("Demande enregistrée, mais le courriel n'est pas parti. Prévenez le demandeur au @telephone.", ['@telephone' => $request['telephone']]));
    }
    $form_state->setRedirectUrl($this->getCancelUrl());
  }

}
