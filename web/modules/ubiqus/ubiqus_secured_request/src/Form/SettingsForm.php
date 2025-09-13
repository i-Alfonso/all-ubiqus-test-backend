<?php

namespace Drupal\ubiqus_secured_request\Form;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Path\PathValidatorInterface;

/**
 * Class SettingsForm.
 */
class SettingsForm extends ConfigFormBase {

  /**
   * Drupal\Core\Path\PathValidatorInterface definition.
   *
   * @var \Drupal\Core\Path\PathValidatorInterface
   */
  protected $pathValidator;

  /**
   * Constructs a new SettingsForm object.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   Config factory service.
   * @param \Drupal\Core\Path\PathValidatorInterface $path_validator
   *   Path validator service.
   */
  public function __construct(ConfigFactoryInterface $config_factory, PathValidatorInterface $path_validator) {
    parent::__construct($config_factory);
    $this->pathValidator = $path_validator;
  }

  /**
   * Static create function for constructor.
   *
   * @param \Symfony\Component\DependencyInjection\ContainerInterface $container
   *   Service container.
   *
   * @return \Drupal\Core\Form\ConfigFormBase|\Drupal\ubiqus_secured_request\Form\SettingsForm
   *   Return services config.factory and path.validator.
   */
  public static function create(ContainerInterface $container) {
    return new static($container->get('config.factory'), $container->get('path.validator'));
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('ubiqus_secured_request.settings');

    // $form['saml_over_user_login'] = [
    //   '#type' => 'checkbox',
    //   '#title' => $this->t('Use Saml Login over /user/login and the Default Drupal login using /user/login/drupal.'),
    //   '#description' => $this->t('If this option is enable Drupal will be using /user/login as the primary path to redirect to Saml Login, and will be created /user/login/drupal to login using the Drupal User Account. This option is preferable for Production environment.'),
    //   '#default_value' => $config->get('saml_over_user_login'),
    // ];

    // $form['force_logout_drupal_and_saml'] = [
    //   '#type' => 'checkbox',
    //   '#title' => $this->t('Forcing to logout first in Drupal and then in SAML with IDM integration.'),
    //   '#description' => $this->t('This option should be enabled when the system is using both default Drupal and Saml Authentication, and fixes an issue when IDM Integration fires logout action and never come back to the site to run a SLS action, provided by samlauth module.'),
    //   '#default_value' => $config->get('force_logout_drupal_and_saml'),
    // ];

    // $form['redirect_anon_users_to_saml'] = [
    // '#type' => 'checkbox',
    // '#title' => $this->t('Redirect Anonymous users by deafult to /saml/login.'),
    // '#description' => $this->t('If this checkbox is enabled all Anonymous users will be redirected to /saml/login and will show th IDM page, only /user/* paths will be allowed to use directly in browsers.'),
    // '#default_value' => $config->get('redirect_anon_users_to_saml'),
    // ];
    // The options to display in our form radio buttons.
    // None, saml or user path.
    $options = [
      'none' => $this->t('None'),
      'saml' => $this->t('Redirect Anonymous users by default to /saml/login.'),
      'user' => $this->t('Redirect Anonymous users by default to /user/login.'),
    ];

    $form['redirect_anon_users_to_saml'] = [
      '#type' => 'radios',
      '#title' => $this->t('Redirect Anonymous users by default to a given url.'),
      '#options' => $options,
      '#description' => $this->t('If this option is enable Drupal will be using /user/login as the primary path to redirect to choosen path login, and will be created /user/login/drupal to login using the Drupal User Account. This option is preferable for Production environment.'),
      '#default_value' => $config->get('redirect_anon_users_to_saml'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    parent::submitForm($form, $form_state);

    $this->config('ubiqus_secured_request.settings')
      ->set('saml_over_user_login', $form_state->getValue('saml_over_user_login'))
      ->set('force_logout_drupal_and_saml', $form_state->getValue('force_logout_drupal_and_saml'))
      ->set('redirect_anon_users_to_saml', $form_state->getValue('redirect_anon_users_to_saml'))
      ->set('idm_metadata_non_prod', $form_state->getValue('idm_metadata_non_prod'))
      ->set('idm_metadata_prod', $form_state->getValue('idm_metadata_prod'))
      ->save();

    // Rebuilding router in order to reflect the saml_over_user_login config.
    \Drupal::service('router.builder')->rebuild();
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['ubiqus_secured_request.settings'];
  }

}
