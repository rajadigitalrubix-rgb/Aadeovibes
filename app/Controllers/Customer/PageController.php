<?php
declare(strict_types=1);

namespace AadeoVibes\App\Controllers\Customer;

use AadeoVibes\App\Core\BaseController;

class PageController extends BaseController
{
    public function trackOrder(): void
    {
        $pageTitle = 'Track Your Order';
        $this->render('customer/pages/track-order', compact('pageTitle'));
    }

    public function returns(): void
    {
        $pageTitle = 'Returns & Exchanges';
        $this->render('customer/pages/returns', compact('pageTitle'));
    }

    public function sizeGuide(): void
    {
        $pageTitle = 'Size Guide';
        $this->render('customer/pages/size-guide', compact('pageTitle'));
    }

    public function faq(): void
    {
        $pageTitle = 'FAQ';
        $this->render('customer/pages/faq', compact('pageTitle'));
    }

    public function contact(): void
    {
        $pageTitle = 'Contact Us';
        $this->render('customer/pages/contact', compact('pageTitle'));
    }

    public function shipping(): void
    {
        $pageTitle = 'Shipping Policy';
        $this->render('customer/pages/shipping', compact('pageTitle'));
    }

    public function privacy(): void
    {
        $pageTitle = 'Privacy Policy';
        $this->render('customer/pages/privacy', compact('pageTitle'));
    }

    public function terms(): void
    {
        $pageTitle = 'Terms of Service';
        $this->render('customer/pages/terms', compact('pageTitle'));
    }
}
