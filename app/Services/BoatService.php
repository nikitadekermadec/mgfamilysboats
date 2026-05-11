<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\BoatImageRepository;
use App\Repositories\BoatRepository;

class BoatService
{
    public function __construct(
        private readonly BoatRepository $boatRepository = new BoatRepository(),
        private readonly BoatImageRepository $boatImageRepository = new BoatImageRepository()
    ) {
    }

    public function getActiveBoats(): array
    {
        $boats = $this->boatRepository->findActive();
        if ($boats === []) {
            return [];
        }

        $covers = $this->boatImageRepository->findPrimaryByBoatIds(array_column($boats, 'id'));

        foreach ($boats as &$boat) {
            $cover = $covers[(int) $boat['id']] ?? null;
            $boat['cover_image'] = $cover['file_path'] ?? null;
            $boat['cover_alt'] = $cover['alt_text'] ?? $boat['name'];
        }
        unset($boat);

        return $boats;
    }

    public function getBoatBySlug(string $slug): ?array
    {
        $boat = $this->boatRepository->findBySlug($slug);

        if (!$boat) {
            return null;
        }

        if ((string) ($boat['status'] ?? '') !== 'active') {
            return null;
        }

        $boat['images'] = $this->boatImageRepository->findByBoatId((int) $boat['id']);

        return $boat;
    }
}
