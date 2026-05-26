<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;

class PageController extends Controller
{
    public function about(): void
    {
        $this->view('front/pages/about', ['pageTitle' => t('meta.about.title')]);
    }

    public function legal(): void
    {
        $this->view('front/pages/legal', ['pageTitle' => t('meta.legal.title')]);
    }

    public function privacy(): void
    {
        $this->view('front/pages/privacy', ['pageTitle' => t('meta.privacy.title')]);
    }
}
