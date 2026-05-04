<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Exceptions\BusinessRuleException;
use App\Repositories\AvailabilityRepository;
use App\Repositories\BoatRepository;
use App\Services\AvailabilityService;
use DateTimeImmutable;

class AvailabilityController extends Controller
{
    public function index(): void
    {
        $availabilities = [];
        $boats = [];
        $selectedBoatId = (int) $this->request->query('boat_id', 0);
        $month = (string) $this->request->query('month', date('Y-m'));
        $selectedDate = $this->normalizeSelectedDate((string) $this->request->query('selected_date', ''));
        $initialSelectedDates = $this->normalizeSelectedDatesFromQuery($this->request->query('selected_dates', ''));
        $monthDate = $this->parseMonth($month) ?? new DateTimeImmutable('first day of this month');
        $month = $monthDate->format('Y-m');
        $dateFrom = $monthDate->format('Y-m-01');
        $dateTo = $monthDate->modify('last day of this month')->format('Y-m-d');
        $calendarDays = [];
        $dayDetails = [];

        try {
            $availabilityRepo = new AvailabilityRepository();
            $boatRepo = new BoatRepository();

            $boats = $boatRepo->findAllForAdmin();
            $availabilities = $availabilityRepo->findAdminCalendarRows($dateFrom, $dateTo, $selectedBoatId > 0 ? $selectedBoatId : null);
            [$calendarDays, $dayDetails] = $this->buildCalendarViewData($availabilities, $boats, $selectedBoatId, $monthDate);
        } catch (\Throwable $e) {
            logger('error', 'Admin availabilities load failed', ['error' => $e->getMessage()]);
        }

        $this->view('admin/availabilities/index', [
            'pageTitle' => 'Calendrier',
            'availabilities' => $availabilities,
            'boats' => $boats,
            'calendarDays' => $calendarDays,
            'dayDetails' => $dayDetails,
            'currentMonth' => $month,
            'currentMonthDate' => $monthDate,
            'previousMonth' => $monthDate->modify('-1 month')->format('Y-m'),
            'nextMonth' => $monthDate->modify('+1 month')->format('Y-m'),
            'selectedBoatId' => $selectedBoatId,
            'selectedDate' => $selectedDate,
            'initialSelectedDates' => $initialSelectedDates,
        ]);
    }

    public function store(): void
    {
        if ((string) $this->request->post('mode', '') === 'selected_dates') {
            $this->storeSelectedDates();
            return;
        }

        $input = $this->request->only(['boat_id', 'date', 'status', 'block_reason']);

        $validation = Validator::validate($input, [
            'boat_id' => 'required|integer',
            'date' => 'required|date',
            'status' => 'required|in:available,blocked,unavailable',
        ]);

        if (!$validation['valid']) {
            Session::flash('error', 'Merci de corriger les champs du calendrier.');
            $this->redirect('/admin/availabilities');
        }

        try {
            (new AvailabilityService())->createDayAvailability($input, (int) Session::get('admin.id'));

            Session::flash('success', 'Journée créée dans le calendrier.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin availability create failed', ['error' => $e->getMessage()]);
            Session::flash('error', 'Création impossible.');
        }

        $this->redirect('/admin/availabilities');
    }

    private function storeSelectedDates(): void
    {
        $input = [
            'selected_dates' => $this->request->post('selected_dates', []),
            'boat_ids' => $this->request->post('boat_ids', []),
            'status' => $this->request->post('status'),
            'block_reason' => $this->request->post('block_reason'),
            'return_month' => $this->request->post('return_month'),
            'return_boat_id' => $this->request->post('return_boat_id'),
            'return_selected_date' => $this->request->post('return_selected_date'),
        ];

        $validation = Validator::validate($input, [
            'status' => 'required|in:available,blocked',
        ]);

        if (!$validation['valid']) {
            Session::flash('error', 'Merci de corriger les champs de création.');
            $this->redirect($this->calendarRedirectUrl($input));
        }

        try {
            $summary = (new AvailabilityService())->createSelectedDayAvailabilities(
                is_array($input['selected_dates']) ? $input['selected_dates'] : [],
                is_array($input['boat_ids']) ? $input['boat_ids'] : [],
                (string) $input['status'],
                $input['block_reason'] !== null ? (string) $input['block_reason'] : null,
                (int) Session::get('admin.id')
            );
            Session::flash('success', $this->bulkSummaryMessage($summary));

            if ((int) ($summary['protected_reserved'] ?? 0) > 0) {
                Session::flash('warning', 'Certaines journées réservées ont été protégées. Pour bloquer malgré une réservation client, utilisez le blocage prioritaire avec confirmation explicite.');
            }
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin selected availability create failed', ['error' => $e->getMessage()]);
            Session::flash('error', 'Création impossible.');
        }

        $this->redirect($this->calendarRedirectUrl($input));
    }

    private function parseMonth(string $month): ?DateTimeImmutable
    {
        $monthDate = DateTimeImmutable::createFromFormat('!Y-m', $month);
        $monthErrors = DateTimeImmutable::getLastErrors();
        $warningCount = is_array($monthErrors) ? (int) ($monthErrors['warning_count'] ?? 0) : 0;
        $errorCount = is_array($monthErrors) ? (int) ($monthErrors['error_count'] ?? 0) : 0;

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

    private function normalizeSelectedDate(string $date): string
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

    private function normalizeSelectedDatesFromQuery(mixed $dates): array
    {
        $rawDates = is_array($dates) ? $dates : explode(',', (string) $dates);
        $normalized = [];

        foreach ($rawDates as $date) {
            $date = $this->normalizeSelectedDate(trim((string) $date));
            if ($date !== '') {
                $normalized[$date] = $date;
            }
        }

        return array_values($normalized);
    }

    private function buildCalendarViewData(array $availabilities, array $boats, int $selectedBoatId, DateTimeImmutable $monthDate): array
    {
        $calendarDays = [];
        $dayDetails = [];
        $rowsByDate = [];

        foreach ($availabilities as $availability) {
            $date = (string) $availability['date'];
            $rowsByDate[$date][] = $availability;
        }

        $currentDate = $monthDate;
        $endDate = $monthDate->modify('last day of this month')->modify('+1 day');

        while ($currentDate < $endDate) {
            $date = $currentDate->format('Y-m-d');
            $rows = $rowsByDate[$date] ?? [];
            $calendarDays[$date] = $this->summarizeCalendarDay($date, $rows, $selectedBoatId);
            $dayDetails[$date] = $this->buildDayDetails($date, $rows, $boats, $selectedBoatId);
            $currentDate = $currentDate->modify('+1 day');
        }

        return [$calendarDays, $dayDetails];
    }

    private function summarizeCalendarDay(string $date, array $rows, int $selectedBoatId): array
    {
        if ($selectedBoatId > 0) {
            if ($rows === []) {
                return [
                    'date' => $date,
                    'mode' => 'boat',
                    'status' => 'unpublished',
                    'label' => 'Non publié',
                ];
            }

            $status = $this->normalizeDisplayStatus((string) $rows[0]['status']);

            return [
                'date' => $date,
                'mode' => 'boat',
                'status' => $status,
                'label' => $this->statusLabel($status),
            ];
        }

        $counts = [
            'available' => 0,
            'reserved' => 0,
            'blocked' => 0,
        ];

        foreach ($rows as $row) {
            $status = $this->normalizeDisplayStatus((string) $row['status']);
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
        }

        $boatNames = array_values(array_unique(array_filter(array_map(
            static fn (array $row): string => (string) ($row['boat_name'] ?? ''),
            $rows
        ))));

        return [
            'date' => $date,
            'mode' => 'all',
            'available' => $counts['available'],
            'reserved' => $counts['reserved'],
            'blocked' => $counts['blocked'],
            'boat_names' => array_slice($boatNames, 0, 3),
            'boat_total' => count($boatNames),
        ];
    }

    private function buildDayDetails(string $date, array $rows, array $boats, int $selectedBoatId): array
    {
        if ($rows === []) {
            return [];
        }

        $rowsByBoatId = [];
        foreach ($rows as $row) {
            $rowsByBoatId[(int) $row['boat_id']] = $row;
        }

        $details = [];
        foreach ($boats as $boat) {
            $boatId = (int) $boat['id'];
            if ($selectedBoatId > 0 && $boatId !== $selectedBoatId) {
                continue;
            }

            $row = $rowsByBoatId[$boatId] ?? null;
            $status = $row ? $this->normalizeDisplayStatus((string) $row['status']) : 'unpublished';
            $clientName = trim((string) ($row['client_first_name'] ?? '') . ' ' . (string) ($row['client_last_name'] ?? ''));

            $details[] = [
                'date' => $date,
                'boat_id' => $boatId,
                'boat_name' => (string) $boat['name'],
                'boat_status' => (string) ($boat['status'] ?? ''),
                'boat_cover_image' => (string) ($row['cover_image'] ?? $boat['cover_image'] ?? ''),
                'boat_cover_alt' => (string) ($row['cover_alt'] ?? $boat['cover_alt'] ?? $boat['name'] ?? ''),
                'availability_id' => $row ? (int) $row['id'] : null,
                'status' => $status,
                'status_label' => $this->statusLabel($status),
                'block_reason' => $row['block_reason'] ?? null,
                'reservation_reference' => $row['reservation_reference'] ?? null,
                'reservation_id' => $row['reservation_id'] ?? null,
                'reservation_status' => $row['reservation_status'] ?? null,
                'reservation_participants_count' => $row['reservation_participants_count'] ?? null,
                'reservation_requested_payment_method' => $row['reservation_requested_payment_method'] ?? null,
                'reservation_payment_status' => $row['reservation_payment_status'] ?? null,
                'client_email' => $row['client_email'] ?? null,
                'client_phone' => $row['client_phone'] ?? null,
                'client_name' => $clientName,
            ];
        }

        return $details;
    }

    private function normalizeDisplayStatus(string $status): string
    {
        return in_array($status, ['blocked', 'unavailable'], true) ? 'blocked' : $status;
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'available' => 'Disponible',
            'reserved' => 'Réservé',
            'blocked' => 'Bloqué',
            'unpublished' => 'Non publié',
            default => $status,
        };
    }

    public function update(string $id): void
    {
        $input = $this->request->only(['status', 'block_reason', 'return_month', 'return_boat_id', 'return_selected_date']);
        $validation = Validator::validate($input, [
            'status' => 'required|in:available,blocked,unavailable',
        ]);

        if (!$validation['valid']) {
            Session::flash('error', 'Merci de corriger le statut de la journée.');
            $this->redirect($this->calendarRedirectUrl($input));
        }

        try {
            (new AvailabilityService())->updateManualAvailability((int) $id, $input);

            Session::flash('success', 'Journée mise à jour.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin availability update failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Mise à jour impossible.');
        }

        $this->redirect($this->calendarRedirectUrl($input));
    }

    public function priorityBlock(): void
    {
        $input = [
            'selected_dates' => $this->request->post('selected_dates', []),
            'boat_ids' => $this->request->post('boat_ids', []),
            'block_reason' => $this->request->post('block_reason'),
            'client_message' => $this->request->post('client_message'),
            'priority_acknowledgement' => $this->request->post('priority_acknowledgement'),
            'return_month' => $this->request->post('return_month'),
            'return_boat_id' => $this->request->post('return_boat_id'),
            'return_selected_date' => $this->request->post('return_selected_date'),
        ];

        try {
            $summary = (new AvailabilityService())->priorityBlockSelectedDayAvailabilities(
                is_array($input['selected_dates']) ? $input['selected_dates'] : [],
                is_array($input['boat_ids']) ? $input['boat_ids'] : [],
                (string) ($input['block_reason'] ?? ''),
                (string) ($input['client_message'] ?? ''),
                (string) ($input['priority_acknowledgement'] ?? '') === '1',
                (int) Session::get('admin.id')
            );

            Session::flash('success', $this->priorityBlockSummaryMessage($summary));

            if ((int) ($summary['email_failed'] ?? 0) > 0) {
                Session::flash('warning', 'Le blocage et l’annulation ont bien été enregistrés, mais l’email client n’a pas pu être envoyé pour ' . (int) $summary['email_failed'] . ' réservation(s).');
            }
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin priority availability block failed', ['error' => $e->getMessage()]);
            Session::flash('error', 'Blocage prioritaire impossible.');
        }

        $this->redirect($this->calendarRedirectUrl($input));
    }

    public function delete(string $id): void
    {
        $input = [
            'return_month' => $this->request->post('return_month'),
            'return_boat_id' => $this->request->post('return_boat_id'),
            'return_selected_date' => $this->request->post('return_selected_date'),
        ];

        try {
            (new AvailabilityService())->deleteAvailability((int) $id);
            Session::flash('success', 'Journée supprimée du calendrier.');
        } catch (BusinessRuleException $e) {
            Session::flash('error', $e->getMessage());
        } catch (\Throwable $e) {
            logger('error', 'Admin availability delete failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Suppression impossible.');
        }

        $this->redirect($this->calendarRedirectUrl($input));
    }

    private function bulkSummaryMessage(array $summary): string
    {
        $parts = [
            (int) ($summary['created'] ?? 0) . ' disponibilité(s) créée(s).',
        ];

        if ((int) ($summary['skipped_existing'] ?? 0) > 0) {
            $parts[] = (int) $summary['skipped_existing'] . ' déjà existante(s) ignorée(s).';
        }

        if ((int) ($summary['protected_reserved'] ?? 0) > 0) {
            $parts[] = (int) $summary['protected_reserved'] . ' protégée(s) car réservée(s).';
        }

        if ((int) ($summary['skipped_inactive_boats'] ?? 0) > 0) {
            $parts[] = (int) $summary['skipped_inactive_boats'] . ' ignorée(s) car bateau masqué ou en maintenance.';
        }

        if (!empty($summary['errors']) && is_array($summary['errors'])) {
            $parts[] = count($summary['errors']) . ' erreur(s).';
        }

        return implode(' ', $parts);
    }

    private function priorityBlockSummaryMessage(array $summary): string
    {
        $parts = [
            (int) ($summary['updated_blocked'] ?? 0) . ' journée(s) bloquée(s).',
            (int) ($summary['created_blocked'] ?? 0) . ' journée(s) bloquée(s) créée(s).',
            (int) ($summary['cancelled_reservations'] ?? 0) . ' réservation(s) client annulée(s).',
        ];

        if ((int) ($summary['skipped_completed'] ?? 0) > 0) {
            $parts[] = (int) $summary['skipped_completed'] . ' réservation(s) clôturée(s) non modifiée(s).';
        }

        if ((int) ($summary['skipped_inactive_boats'] ?? 0) > 0) {
            $parts[] = (int) $summary['skipped_inactive_boats'] . ' bateau(x) masqué(s) ou en maintenance ignoré(s).';
        }

        return implode(' ', $parts);
    }

    private function calendarRedirectUrl(array $input): string
    {
        $month = (string) ($input['return_month'] ?? '');
        $boatId = (int) ($input['return_boat_id'] ?? 0);
        $query = [];

        if ($this->parseMonth($month)) {
            $query['month'] = $month;
        }

        if ($boatId > 0) {
            $query['boat_id'] = (string) $boatId;
        }

        $selectedDate = $this->normalizeSelectedDate((string) ($input['return_selected_date'] ?? ''));
        if ($selectedDate !== '') {
            $query['selected_date'] = $selectedDate;
        }

        return '/admin/availabilities' . ($query !== [] ? '?' . http_build_query($query) : '');
    }
}
