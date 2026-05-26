<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;

class ThemeController extends Controller
{
    public function index(): void
    {
        $this->view('admin/theme/index', [
            'pageTitle' => 'Theme',
            'brand' => (array) config('front.brand', []),
            'images' => (array) config('front.images', []),
            'themeColor' => (string) config('front.seo.theme_color', '#0d4265'),
        ]);
    }
}
