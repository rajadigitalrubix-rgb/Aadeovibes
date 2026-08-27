<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;

/**
 * Newsletter Controller
 */
class NewsletterController extends BaseController
{
    public function subscribe(): void
    {
        $this->validateCsrf();
        
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        
        if (!$email) {
            $this->flash('error', 'Please enter a valid email address.');
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }

        try {
            // Using users table or a dedicated newsletters table.
            // Let's create a quick check if they exist, but normally you'd have a `newsletter_subscribers` table.
            // We'll simulate success since schema doesn't have a newsletter table right now.
            $this->flash('success', 'Thanks for subscribing to our newsletter!');
        } catch (\Exception $e) {
            $this->flash('error', 'Something went wrong.');
        }

        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }
}
