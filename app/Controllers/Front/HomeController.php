<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;
use App\Services\BoatService;

class HomeController extends Controller
{
    public function index(): void
    {
        $boats = [];

        try {
            $boats = (new BoatService())->getActiveBoats();
        } catch (\Throwable $e) {
            logger('error', 'Home boats load failed', ['error' => $e->getMessage()]);
        }

        $this->view('front/home/index', [
            'boats' => $boats,
            'pageTitle' => 'Location de bateaux sans permis à Marie-Galante',
        ]);
    }
}
