<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Exceptions\BusinessRuleException;
use App\Repositories\ReservationRepository;
use App\Repositories\ReservationStatusHistoryRepository;
use App\Services\ReservationService;

class ReservationController extends Controller
{
    public function index(): void
    {
        $reservations = [];

        try {
            $reservations = (new ReservationRepository())->findAllWithRelations();
        } catch (\Throwable $e) {
            logger('error', 'Admin reservations load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/reservations/index', [
            'pageTitle' => 'Réservations',
            'reservations' => $reservations,
        ]);
    }

    public function show(string $id): void
    {
        $reservation = null;
        $history = [];

        try {
            $reservation = (new ReservationRepository())->findByIdWithRelations((int) $id);

            if ($reservation) {
                $history = (new ReservationStatusHistoryRepository())->findByReservationIdWithAdmin((int) $id);
            }
        } catch (\Throwable $e) {
            logger('error', 'Admin reservation detail failed', ['error' => $e->getMessage(), 'id' => $id]);
        }

        if (!$reservation) {
            http_response_code(404);
            echo '<h1>Réservation introuvable</h1>';
            return;
        }

        $this->view('admin/reservations/show', [
            'pageTitle' => 'Détail réservation',
            'reservation' => $reservation,
            'history' => $history,
        ]);
    }

    public function confirm(string $id): void
    {
        $this->updateStatus((int) $id, 'confirmed', 'Réservation confirmée par admin.');
    }

    public function reject(string $id): void
    {
        $this->updateStatus((int) $id, 'rejected', 'Réservation refusée par admin.');
    }

    public function cancel(string $id): void
    {
        $this->updateStatus((int) $id, 'cancelled', 'Réservation annulée par admin.');
    }

    public function complete(string $id): void
    {
        $this->updateStatus((int) $id, 'completed', 'Réservation clôturée par admin.');
    }

    private function updateStatus(int $reservationId, string $status, string $defaultNote): void
    {
        $note = (string) ($this->request->post('note') ?? $defaultNote);

        try {
            $success = (new ReservationService())->updateStatus($reservationId, $status, $note);

            if ($success) {
                Session::flash('success', 'Statut de réservation mis à jour.');
            } else {
                Session::flash('error', 'Mise à jour impossible.');
            }
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin reservation status update failed', ['error' => $e->getMessage(), 'id' => $reservationId]);
            Session::flash('error', 'Une erreur est survenue.');
        }

        $this->redirect('/admin/reservations/' . $reservationId);
    }
}
