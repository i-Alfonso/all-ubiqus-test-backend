# UbiquesMe Secured Requests module
This module is basically used for customising the setting behaviour of anonymous user to access the site. T

## Features and Settings
- This module provides ability to customise the settings for the user accessibility behavior.
- It has 3 below settings options.
- "Use Saml Login over /user/login and the Default Drupal login using /user/login/drupal." (If this option is enable Drupal will be using /user/login as the primary path to redirect to Saml Login, and will be created /user/login/drupal to login using the Drupal User Account. This option is preferable for Production environment.)
- Forcing to logout first in Drupal and then in SAML with IDM integration. (This option should be enabled when the system is using both default Drupal and Saml Authentication, and fixes an issue when IDM Integration fires logout action and never come back to the site to run a SLS action, provided by samlauth module.)
- Redirect Anonymous users by deafult to /saml/login. (If this checkbox is enabled all Anonymous users will be redirected to /saml/login and will show th IDM page, only /user/* paths will be allowed to use directly in browsers.)

