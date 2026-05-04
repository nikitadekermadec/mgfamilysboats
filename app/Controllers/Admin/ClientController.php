<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Repositories\ClientRepository;
use App\Repositories\ReservationRepository;
use App\Repositories\ReservationStatusHistoryRepository;

class ClientController extends Controller
{
    public function index(): void
    {
        $clients = [];
        $clientReservationMap = [];

        try {
            $clients = (new ClientRepository())->findAll('created_at DESC');
            $reservations = (new ReservationRepository())->findAllWithRelations();

            foreach ($reservations as $reservation) {
                $clientId = (int) ($reservation['client_id'] ?? 0);
                if ($clientId > 0) {
                    $clientReservationMap[$clientId][] = $reservation;
                }
            }
        } catch (\Throwable $e) {
            logger('error', 'Admin clients load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/clients/index', [
            'pageTitle' => 'Clients',
            'clients' => $clients,
            'clientReservationMap' => $clientReservationMap,
        ]);
    }

    public function show(string $id): void
    {
        $client = null;
        $reservations = [];
        $reservationHistoryMap = [];

        try {
            $clientRepository = new ClientRepository();
            $client = $clientRepository->findById((int) $id);

            $reservationRepo = new ReservationRepository();
            $reservations = array_values(array_filter(
                $reservationRepo->findAllWithRelations(),
                static fn (array $reservation): bool => (int) $reservation['client_id'] === (int) $id
            ));

            $reservationIds = array_map(
                static fn (array $reservation): int => (int) $reservation['id'],
                $reservations
            );

            $reservationHistoryMap = (new ReservationStatusHistoryRepository())->findLatestByReservationIdsWithAdmin($reservationIds);
        } catch (\Throwable $e) {
            logger('error', 'Admin client detail failed', ['error' => $e->getMessage(), 'id' => $id]);
        }

        if (!$client) {
            http_response_code(404);
            echo '<h1>Client introuvable</h1>';
            return;
        }

        $this->view('admin/clients/show', [
            'pageTitle' => 'Fiche client',
            'client' => $client,
            'reservations' => $reservations,
            'reservationHistoryMap' => $reservationHistoryMap,
        ]);
    }
}
