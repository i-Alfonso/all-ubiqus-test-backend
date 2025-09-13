<?php

namespace Drupal\ubiqus_secured_request\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Drupal\Core\Url;

/**
 * Event Subscriber for Login Class LoginRedirectSubscriber.
 *
 * @package Drupal\ubiqus_secured_request\EventSubscriber
 */
class LoginRedirectSubscriber implements EventSubscriberInterface {

  /**
   * Redirect code.
   *
   * @var int
   */
  private $redirectCode = 302;

  /**
   * Force SAML Login to anonymous users.
   *
   * @param \Symfony\Component\HttpKernel\Event\ControllerEvent $event
   *   Filter event controller.
   */
  public function samlLoginRedirect(ControllerEvent $event) {
    $config = \Drupal::config('ubiqus_secured_request.settings');

    // @todo OR SAML OR CUSTOM VALIDATED PATH.
    if (\Drupal::currentUser()->isAnonymous() && $config->get('redirect_anon_users_to_saml')) {
      $current_path = Url::fromRoute('<current>')->toString();
      $is_idm_login = \Drupal::request()->query->get('idm');

      $exclude_paths = [
        '/user',
        '/user/login',
        '/user/password',
        '/user/logout',
        '/saml/login',
        '/saml/logout',
        '/saml/metadata',
        '/saml/acs',
        '/oauth/token',
      ];

      $exclude_paths_by_patterns = [
        'saml/',
        'user/reset',
        'sites/default/files/styles/email_latest/public',
        'sites/default/files/styles/email_main_article/public',
        'system/files/styles/email_latest',
        'system/files/styles/email_main_article',
				// JSON API Hiiden
        '5nmnY4Cfxr/jsonapi',
      ];

      if (!($is_excluded_path = in_array($current_path, $exclude_paths))) {
        foreach ($exclude_paths_by_patterns as $path) {
          if (strpos($current_path, $path) !== FALSE) {
            $is_excluded_path = TRUE;
            break;
          }
        }
      }

      if (!$is_idm_login && !$is_excluded_path) {

        // Ensuring that homepage will go always to /
        // if system.site.page.front config set with a different page.
        $front_uri = \Drupal::config('system.site')->get('page.front');
        $front_alias = \Drupal::service('path_alias.manager')->getAliasByPath($front_uri);
        $current_alias = \Drupal::service('path_alias.manager')->getAliasByPath($current_path);
        if (\Drupal::service('path.matcher')->isFrontPage() || $front_alias === $current_alias) {
          $current_path = '/';
        }

        // Preserve parameters.
        $current_path_query_params = \Drupal::request()->getQueryString();
        $destination_path = $current_path . '?' . $current_path_query_params;
        // Generating the SAML login + redirect destination after
        // login + flag to verify the request is coming from IDM login page.
        // @todo ADD CUSTOM VALIDATE PATH.
        $route_name = NULL;
        switch ($config->get('redirect_anon_users_to_saml')) {
          case 'saml':
            $route_name = 'samlauth.saml_controller_login';
            break;

          case 'user':
            $route_name = 'user.login';
            break;

          default:
            $route_name = NULL;
        }

        if (isset($route_name)) {
          $url = Url::fromRoute($route_name, [], [
          // $url = Url::fromRoute('user.login', [], [
            'query' => [
              'destination' => $destination_path,
              'idm' => 1,
            ],
          ])->toString();

          $response = new RedirectResponse($url, $this->redirectCode);
          $response->send();
          exit(0);
        }

      }
    }
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents() {
    // Listen to kernel.request events and call samlLoginRedirect.
    $events[KernelEvents::CONTROLLER][] = ['SamlLoginRedirect'];
    return $events;
  }

}
