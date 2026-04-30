<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;

class PageController extends Controller
{
    public function about(): void
    {
        $this->view('front/pages/about', ['pageTitle' => 'À propos']);
    }

    public function legal(): void
    {
        $this->view('front/pages/legal', ['pageTitle' => 'Mentions légales']);
    }

    public function privacy(): void
    {
        $this->view('front/pages/privacy', ['pageTitle' => 'Politique de confidentialité']);
    }
}
