<?php

namespace Drupal\ldbase_new_account\Controller;

use Symfony\Component\HttpFoundation\RedirectResponse;

class RegisterRedirectController {
  public function redirectToWebform(): RedirectResponse {
    // 302 to the webform's path alias. Use a RedirectResponse (not TrustedRedirect)
    // since this is an internal path.
    return new RedirectResponse('/create-new-account');
  }

}
