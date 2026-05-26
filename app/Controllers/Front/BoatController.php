<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Controller;
use App\Services\BoatService;

class BoatController extends Controller
{
    public function index(): void
    {
        $boats = [];

        try {
            $boats = (new BoatService())->getActiveBoats();
        } catch (\Throwable $e) {
            logger('error', 'Boats index load failed', ['error' => $e->getMessage()]);
        }

        $this->view('front/boats/index', [
            'boats' => $boats,
            'pageTitle' => t('meta.boats.title'),
        ]);
    }

    public function show(string $slug): void
    {
        $boat = null;

        try {
            $boat = (new BoatService())->getBoatBySlug($slug);
        } catch (\Throwable $e) {
            logger('error', 'Boat show failed', ['error' => $e->getMessage(), 'slug' => $slug]);
        }

        if (!$boat) {
            http_response_code(404);
            echo '<h1>' . e(t('boats.not_found')) . '</h1>';
            return;
        }

        $this->view('front/boats/show', [
            'boat' => $boat,
            'pageTitle' => $boat['name'],
        ]);
    }
}
