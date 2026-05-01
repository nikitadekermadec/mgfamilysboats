<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Repositories\AvailabilityRepository;
use App\Repositories\BoatRepository;
use App\Repositories\ReservationRepository;

class DashboardController extends Controller
{
    public function index(): void
    {
        $stats = [
            'pending_reservations' => 0,
            'upcoming_confirmed' => 0,
            'active_boats' => 0,
            'available_slots' => 0,
        ];

        try {
            $reservationRepo = new ReservationRepository();
            $boatRepo = new BoatRepository();
            $availabilityRepo = new AvailabilityRepository();

            $allReservations = $reservationRepo->findAllWithRelations();
            $allBoats = $boatRepo->findAll('id DESC');
            $allAvailabilities = $availabilityRepo->findAll('date ASC, start_time ASC');

            $stats['pending_reservations'] = count(array_filter($allReservations, static fn (array $r): bool => $r['status'] === 'pending'));
            $stats['upcoming_confirmed'] = count(array_filter($allReservations, static fn (array $r): bool => $r['status'] === 'confirmed'));
            $stats['active_boats'] = count(array_filter($allBoats, static fn (array $b): bool => $b['status'] === 'active'));
            $stats['available_slots'] = count(array_filter($allAvailabilities, static fn (array $a): bool => $a['status'] === 'available'));
        } catch (\Throwable $e) {
            logger('error', 'Dashboard stats load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/dashboard/index', [
            'pageTitle' => 'Tableau de bord',
            'stats' => $stats,
        ]);
    }
}
