<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;
use App\Services\AvailabilityService;
use App\Services\BoatService;

class HomeController extends Controller
{
    public function index(): void
    {
        $boats = [];
        $upcomingAvailabilities = [];

        try {
            $boats = (new BoatService())->getActiveBoats();
        } catch (\Throwable $e) {
            logger('error', 'Home boats load failed', ['error' => $e->getMessage()]);
        }

        try {
            $upcomingAvailabilities = (new AvailabilityService())->getUpcomingPublicAvailabilities(6);
        } catch (\Throwable $e) {
            logger('error', 'Home availabilities load failed', ['error' => $e->getMessage()]);
        }

        $this->view('front/home/index', [
            'boats' => $boats,
            'upcomingAvailabilities' => $upcomingAvailabilities,
            'pageTitle' => 'Location de bateaux sans permis à Marie-Galante',
        ]);
    }
}
