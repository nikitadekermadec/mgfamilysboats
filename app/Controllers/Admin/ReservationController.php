<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Exceptions\BusinessRuleException;
use App\Repositories\ReservationRepository;
use App\Repositories\ReservationStatusHistoryRepository;
use App\Services\ReservationService;
use DateTimeImmutable;

class ReservationController extends Controller
{
    public function index(): void
    {
        $reservations = [];
        $month = (string) $this->request->query('month', date('Y-m'));
        $monthDate = $this->parseMonth($month) ?? new DateTimeImmutable('first day of this month');
        $month = $monthDate->format('Y-m');
        $selectedDate = $this->normalizeDate((string) $this->request->query('selected_date', ''));

        try {
            $reservations = (new ReservationRepository())->findAllWithRelations();
        } catch (\Throwable $e) {
            logger('error', 'Admin reservations load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/reservations/index', [
            'pageTitle' => 'Réservations',
            'reservations' => $reservations,
            'calendarDays' => $this->buildCalendarDays($reservations, $monthDate),
            'dayReservations' => $this->buildDayReservations($reservations, $monthDate),
            'pendingReservations' => $this->buildPendingReservations($reservations),
            'currentMonth' => $month,
            'currentMonthDate' => $monthDate,
            'previousMonth' => $monthDate->modify('-1 month')->format('Y-m'),
            'nextMonth' => $monthDate->modify('+1 month')->format('Y-m'),
            'selectedDate' => $selectedDate,
        ]);
    }

    public function show(string $id): void
    {
        $reservation = null;
        $history = [];
        $paymentSummary = [];

        try {
            $reservation = (new ReservationRepository())->findByIdWithRelations((int) $id);

            if ($reservation) {
                $history = (new ReservationStatusHistoryRepository())->findByReservationIdWithAdmin((int) $id);
                $paymentSummary = (new ReservationService())->paymentSummaryForReservation($reservation);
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
            'paymentSummary' => $paymentSummary,
        ]);
    }

    public function confirm(string $id): void
    {
        try {
            $reservation = (new ReservationRepository())->findByIdWithRelations((int) $id);
            $paymentStatus = (string) ($reservation['payment_status'] ?? 'pending');
            $force = (string) ($this->request->post('force_confirm_without_payment') ?? '') === '1';

            if ($paymentStatus !== 'paid' && !$force) {
                Session::flash('error', 'Le paiement n’est pas marqué comme reçu. Cochez la confirmation explicite pour confirmer malgré tout.');
                $this->redirect('/admin/reservations/' . (int) $id);
            }
        } catch (\Throwable $e) {
            logger('error', 'Admin reservation payment pre-confirm check failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Vérification du paiement impossible.');
            $this->redirect('/admin/reservations/' . (int) $id);
        }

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

    public function markPaymentRequestSent(string $id): void
    {
        try {
            (new ReservationService())->markPaymentRequestSent((int) $id);
            Session::flash('success', 'Demande de paiement marquée comme envoyée.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin payment request sent update failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Mise à jour du paiement impossible.');
        }

        $this->redirect('/admin/reservations/' . (int) $id);
    }

    public function markPaymentReceived(string $id): void
    {
        try {
            (new ReservationService())->markPaymentReceived((int) $id);
            Session::flash('success', 'Paiement marqué comme reçu.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin payment received update failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Mise à jour du paiement impossible.');
        }

        $this->redirect('/admin/reservations/' . (int) $id);
    }

    private function updateStatus(int $reservationId, string $status, string $defaultNote): void
    {
        $note = (string) ($this->request->post('note') ?? $defaultNote);
        $returnTo = $this->safeReturnTo((string) ($this->request->post('return_to') ?? ''));

        if (in_array($status, ['rejected', 'cancelled'], true) && trim($note) === '') {
            Session::flash('error', 'Merci de saisir le message qui sera communiqué au client.');
            $this->redirect($returnTo !== '' ? $returnTo : '/admin/reservations/' . $reservationId);
        }

        try {
            $outcome = (new ReservationService())->updateStatusWithOutcome($reservationId, $status, $note);

            if ((bool) ($outcome['success'] ?? false)) {
                Session::flash('success', 'Statut de réservation mis à jour.');
                if ((bool) ($outcome['email_expected'] ?? false) && ($outcome['email_sent'] ?? null) !== true) {
                    Session::flash('warning', 'L’action a bien été enregistrée, mais l’email client n’a pas pu être envoyé.');
                }
            } else {
                Session::flash('error', 'Mise à jour impossible.');
            }
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin reservation status update failed', ['error' => $e->getMessage(), 'id' => $reservationId]);
            Session::flash('error', 'Une erreur est survenue.');
        }

        $this->redirect($returnTo !== '' ? $returnTo : '/admin/reservations/' . $reservationId);
    }

    private function parseMonth(string $month): ?DateTimeImmutable
    {
        $monthDate = DateTimeImmutable::createFromFormat('!Y-m', $month);
        $errors = DateTimeImmutable::getLastErrors();
        $warningCount = is_array($errors) ? (int) ($errors['warning_count'] ?? 0) : 0;
        $errorCount = is_array($errors) ? (int) ($errors['error_count'] ?? 0) : 0;

        if (
            !$monthDate instanceof DateTimeImmutable
            || $monthDate->format('Y-m') !== $month
            || $warningCount > 0
            || $errorCount > 0
        ) {
            return null;
        }

        return $monthDate;
    }

    private function normalizeDate(string $date): string
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();
        $warningCount = is_array($errors) ? (int) ($errors['warning_count'] ?? 0) : 0;
        $errorCount = is_array($errors) ? (int) ($errors['error_count'] ?? 0) : 0;

        if (
            !$parsed instanceof DateTimeImmutable
            || $parsed->format('Y-m-d') !== $date
            || $warningCount > 0
            || $errorCount > 0
        ) {
            return '';
        }

        return $date;
    }

    private function buildCalendarDays(array $reservations, DateTimeImmutable $monthDate): array
    {
        $month = $monthDate->format('Y-m');
        $days = [];

        foreach ($reservations as $reservation) {
            $date = (string) ($reservation['slot_date'] ?? '');
            if (!str_starts_with($date, $month)) {
                continue;
            }

            if (!isset($days[$date])) {
                $days[$date] = [
                    'date' => $date,
                    'total' => 0,
                    'pending' => 0,
                    'confirmed' => 0,
                    'completed' => 0,
                    'issue' => 0,
                    'boat_names' => [],
                    'status' => 'none',
                    'label' => 'Aucune réservation',
                ];
            }

            $status = (string) ($reservation['status'] ?? '');
            $days[$date]['total']++;

            if ($status === 'pending') {
                $days[$date]['pending']++;
            } elseif ($status === 'confirmed') {
                $days[$date]['confirmed']++;
            } elseif ($status === 'completed') {
                $days[$date]['completed']++;
            } elseif (in_array($status, ['rejected', 'cancelled'], true)) {
                $days[$date]['issue']++;
            }

            $boatName = trim((string) ($reservation['boat_name'] ?? ''));
            if ($boatName !== '') {
                $days[$date]['boat_names'][$boatName] = $boatName;
            }
        }

        foreach ($days as $date => $day) {
            $status = 'none';
            $label = 'Aucune réservation';

            if ((int) $day['pending'] > 0) {
                $status = 'pending';
                $label = 'En attente';
            } elseif ((int) $day['confirmed'] > 0) {
                $status = 'confirmed';
                $label = 'Confirmée';
            } elseif ((int) $day['completed'] > 0) {
                $status = 'completed';
                $label = 'Clôturée';
            } elseif ((int) $day['issue'] > 0) {
                $status = 'issue';
                $label = 'Refusée / annulée';
            }

            $boatNames = array_values($day['boat_names']);
            $day['status'] = $status;
            $day['label'] = $label;
            $day['boat_names'] = array_slice($boatNames, 0, 2);
            $day['boat_total'] = count($boatNames);
            $days[$date] = $day;
        }

        return $days;
    }

    private function buildDayReservations(array $reservations, DateTimeImmutable $monthDate): array
    {
        $month = $monthDate->format('Y-m');
        $days = [];

        foreach ($reservations as $reservation) {
            $date = (string) ($reservation['slot_date'] ?? '');
            if (!str_starts_with($date, $month)) {
                continue;
            }

            $days[$date][] = $reservation;
        }

        ksort($days);

        return $days;
    }

    private function buildPendingReservations(array $reservations): array
    {
        $pending = array_values(array_filter(
            $reservations,
            static fn (array $reservation): bool => (string) ($reservation['status'] ?? '') === 'pending'
        ));

        usort($pending, static function (array $a, array $b): int {
            return strcmp((string) ($a['slot_date'] ?? ''), (string) ($b['slot_date'] ?? ''))
                ?: strcmp((string) ($a['requested_at'] ?? ''), (string) ($b['requested_at'] ?? ''));
        });

        return array_slice($pending, 0, 5);
    }

    private function safeReturnTo(string $returnTo): string
    {
        $path = (string) parse_url($returnTo, PHP_URL_PATH);

        if ($path !== '/admin/reservations') {
            return '';
        }

        $query = (string) parse_url($returnTo, PHP_URL_QUERY);

        return $path . ($query !== '' ? '?' . $query : '');
    }
}
