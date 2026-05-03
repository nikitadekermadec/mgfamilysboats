<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Exceptions\BusinessRuleException;
use App\Models\Availability;
use App\Repositories\AvailabilityRepository;
use App\Repositories\BoatRepository;
use App\Repositories\ReservationRepository;
use DateInterval;
use DateTimeImmutable;

class AvailabilityService
{
    private const DAY_START_TIME = '09:00:00';
    private const DAY_END_TIME = '16:00:00';
    private const DAY_SLOT_TYPE = 'full_day';

    public function __construct(
        private readonly AvailabilityRepository $availabilityRepository = new AvailabilityRepository(),
        private readonly ReservationRepository $reservationRepository = new ReservationRepository(),
        private readonly BoatRepository $boatRepository = new BoatRepository(),
    ) {
    }

    public function createDayAvailability(array $payload, int $adminId): int
    {
        $db = Database::connection();
        $db->beginTransaction();

        try {
            $boatId = (int) ($payload['boat_id'] ?? 0);
            $date = trim((string) ($payload['date'] ?? ''));
            $status = $this->normalizeManualStatus($payload['status'] ?? Availability::STATUS_AVAILABLE);

            if ($this->availabilityRepository->findByBoatAndDateForUpdate($boatId, $date) !== []) {
                throw new BusinessRuleException('Une disponibilité existe déjà pour ce bateau à cette date.');
            }

            $availabilityId = $this->availabilityRepository->insert([
                'boat_id' => $boatId,
                'date' => $date,
                'start_time' => self::DAY_START_TIME,
                'end_time' => self::DAY_END_TIME,
                'slot_type' => self::DAY_SLOT_TYPE,
                'status' => $status,
                'block_reason' => $this->normalizeBlockReason($payload['block_reason'] ?? null, $status),
                'created_by_admin_id' => $adminId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->commit();

            return $availabilityId;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    public function getAvailableSlots(int $boatId, string $date): array
    {
        return $this->availabilityRepository->findAvailableByBoatAndDate($boatId, $date);
    }

    public function createDayAvailabilitiesBulk(array $payload, int $adminId): array
    {
        $boatIds = $this->normalizeBoatIds($payload['boat_ids'] ?? []);
        $dateStart = $this->parseDate((string) ($payload['date_start'] ?? ''));
        $dateEnd = $this->parseDate((string) ($payload['date_end'] ?? ''));
        $status = $this->normalizeManualStatus($payload['status'] ?? Availability::STATUS_AVAILABLE);
        $blockReason = $this->normalizeBlockReason($payload['block_reason'] ?? null, $status);

        if ($boatIds === []) {
            throw new BusinessRuleException('Sélectionnez au moins un bateau.');
        }

        if (!$dateStart || !$dateEnd) {
            throw new BusinessRuleException('Les dates de début et de fin sont obligatoires.');
        }

        if ($dateEnd < $dateStart) {
            throw new BusinessRuleException('La date de fin doit être postérieure ou égale à la date de début.');
        }

        $daysCount = $dateStart->diff($dateEnd)->days;
        if ($daysCount === false || $daysCount + 1 > 90) {
            throw new BusinessRuleException('La plage ne doit pas dépasser 90 jours.');
        }

        if ($status === Availability::STATUS_BLOCKED && $blockReason === null) {
            throw new BusinessRuleException('Indiquez une raison pour créer des journées bloquées.');
        }

        $boats = $this->boatRepository->findByIds($boatIds);
        $boatsById = [];
        foreach ($boats as $boat) {
            $boatsById[(int) $boat['id']] = $boat;
        }

        $summary = [
            'created' => 0,
            'skipped_existing' => 0,
            'protected_reserved' => 0,
            'skipped_inactive_boats' => 0,
            'errors' => [],
            'total_attempted' => 0,
        ];

        $db = Database::connection();
        $db->beginTransaction();

        try {
            $currentDate = $dateStart;
            $endLimit = $dateEnd->modify('+1 day');

            while ($currentDate < $endLimit) {
                $date = $currentDate->format('Y-m-d');

                foreach ($boatIds as $boatId) {
                    $summary['total_attempted']++;
                    $boat = $boatsById[$boatId] ?? null;

                    if (!$boat || (string) ($boat['status'] ?? '') !== 'active') {
                        $summary['skipped_inactive_boats']++;
                        continue;
                    }

                    $existingAvailabilities = $this->availabilityRepository->findByBoatAndDateForUpdate($boatId, $date);
                    if ($existingAvailabilities !== []) {
                        $isProtected = false;

                        foreach ($existingAvailabilities as $availability) {
                            if ((string) $availability['status'] === Availability::STATUS_RESERVED) {
                                $isProtected = true;
                                break;
                            }

                            if ($this->reservationRepository->existsActiveByAvailabilityId((int) $availability['id'])) {
                                $isProtected = true;
                                break;
                            }
                        }

                        if ($isProtected) {
                            $summary['protected_reserved']++;
                        } else {
                            $summary['skipped_existing']++;
                        }

                        continue;
                    }

                    $this->availabilityRepository->insert([
                        'boat_id' => $boatId,
                        'date' => $date,
                        'start_time' => self::DAY_START_TIME,
                        'end_time' => self::DAY_END_TIME,
                        'slot_type' => self::DAY_SLOT_TYPE,
                        'status' => $status,
                        'block_reason' => $blockReason,
                        'created_by_admin_id' => $adminId,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                    $summary['created']++;
                }

                $currentDate = $currentDate->add(new DateInterval('P1D'));
            }

            $db->commit();

            return $summary;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    public function createSelectedDayAvailabilities(array $dates, array $boatIds, string $status, ?string $blockReason, int $adminId): array
    {
        $normalizedDates = $this->normalizeSelectedDates($dates);

        if ($normalizedDates === []) {
            throw new BusinessRuleException('Sélectionnez au moins un jour dans le calendrier.');
        }

        if (count($normalizedDates) > 90) {
            throw new BusinessRuleException('La sélection ne doit pas dépasser 90 jours.');
        }

        return $this->createDayAvailabilitiesForDates($normalizedDates, $boatIds, $status, $blockReason, $adminId);
    }

    public function buildCalendarPayload(int $boatId, string $dateFrom, string $dateTo, ?string $today = null): array
    {
        $todayDate = $today ?? date('Y-m-d');
        $rows = $this->availabilityRepository->findByBoatAndDateRange($boatId, $dateFrom, $dateTo);
        $days = [];

        foreach ($rows as $row) {
            $date = (string) $row['date'];

            if (!isset($days[$date])) {
                $days[$date] = [
                    'status' => 'unavailable',
                    'slots' => [],
                ];
            }

            $days[$date]['slots'][] = $this->formatCalendarSlot($row);
        }

        // The frontend only consumes normalized UI-ready states computed here.
        foreach ($days as $date => $day) {
            $days[$date]['status'] = $this->resolveDayStatus($date, $day['slots'], $todayDate);
        }

        return [
            'today' => $todayDate,
            'days' => $days,
        ];
    }

    public function buildGlobalCalendarPayload(string $dateFrom, string $dateTo, ?string $today = null): array
    {
        $todayDate = $today ?? date('Y-m-d');
        $rows = $this->availabilityRepository->findGlobalDateAvailability($dateFrom, $dateTo);
        $days = [];

        foreach ($rows as $row) {
            $date = (string) $row['date'];
            $availableCount = (int) ($row['available_count'] ?? 0);

            $days[$date] = [
                'status' => $date < $todayDate ? 'past' : ($availableCount > 0 ? 'available' : 'unavailable'),
                'available_boats_count' => $availableCount,
                'total_slots' => (int) ($row['total_slots'] ?? 0),
                'reserved_count' => (int) ($row['reserved_count'] ?? 0),
                'blocked_count' => (int) ($row['blocked_count'] ?? 0),
            ];
        }

        return [
            'today' => $todayDate,
            'days' => $days,
        ];
    }

    public function getAvailableBoatsForDate(string $date): array
    {
        return $this->availabilityRepository->findAvailableBoatsByDate($date);
    }

    public function findAvailableSelection(int $boatId, string $date): ?array
    {
        return $this->availabilityRepository->findAvailableByBoatAndDateWithBoat($boatId, $date);
    }

    public function markAsReserved(int $availabilityId): bool
    {
        return $this->availabilityRepository->markStatus($availabilityId, 'reserved');
    }

    public function markAsAvailable(int $availabilityId): bool
    {
        return $this->availabilityRepository->markStatus($availabilityId, 'available');
    }

    public function updateManualAvailability(int $availabilityId, array $payload): void
    {
        $db = Database::connection();
        $db->beginTransaction();

        try {
            $availability = $this->availabilityRepository->findByIdForUpdate($availabilityId);

            if ($availability === null) {
                throw new BusinessRuleException('Disponibilité introuvable.');
            }

            $this->assertAvailabilityIsManuallyLocked($availability, 'Impossible de modifier une disponibilité déjà réservée.');

            $status = $this->normalizeManualStatus($payload['status'] ?? Availability::STATUS_AVAILABLE);

            $this->availabilityRepository->updateById($availabilityId, [
                'status' => $status,
                'block_reason' => $this->normalizeBlockReason($payload['block_reason'] ?? null, $status),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    public function deleteAvailability(int $availabilityId): void
    {
        $db = Database::connection();
        $db->beginTransaction();

        try {
            $availability = $this->availabilityRepository->findByIdForUpdate($availabilityId);

            if ($availability === null) {
                throw new BusinessRuleException('Disponibilité introuvable.');
            }

            $this->assertAvailabilityIsManuallyLocked($availability, 'Impossible de supprimer une disponibilité déjà réservée.');
            $this->availabilityRepository->deleteById($availabilityId);

            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    private function formatCalendarSlot(array $row): array
    {
        $start = $this->formatTime((string) $row['start_time']);
        $end = $this->formatTime((string) $row['end_time']);

        return [
            'id' => (int) $row['id'],
            'label' => $start . ' - ' . $end,
            'start' => $start,
            'end' => $end,
            'status' => (string) $row['status'],
            'slot_type' => (string) $row['slot_type'],
            'block_reason' => $row['block_reason'] !== null ? (string) $row['block_reason'] : null,
        ];
    }

    private function resolveDayStatus(string $date, array $slots, string $today): string
    {
        if ($date < $today) {
            return 'past';
        }

        $statuses = array_map(
            static fn (array $slot): string => (string) $slot['status'],
            $slots
        );

        if (in_array('available', $statuses, true)) {
            return 'available';
        }

        if ($statuses !== [] && count(array_unique($statuses)) === 1 && $statuses[0] === 'reserved') {
            return 'full';
        }

        $unavailableStatuses = ['blocked', 'unavailable'];
        $allUnavailable = $statuses !== [] && array_reduce(
            $statuses,
            static fn (bool $carry, string $status): bool => $carry && in_array($status, $unavailableStatuses, true),
            true
        );

        if ($allUnavailable) {
            return 'unavailable';
        }

        return 'full';
    }

    private function formatTime(string $time): string
    {
        $date = DateTimeImmutable::createFromFormat('H:i:s', $time)
            ?: DateTimeImmutable::createFromFormat('H:i', $time);

        if ($date === false) {
            return substr($time, 0, 5);
        }

        return $date->format('H:i');
    }

    private function normalizeManualStatus(string $status): string
    {
        $normalizedStatus = trim($status);

        if ($normalizedStatus === Availability::STATUS_UNAVAILABLE) {
            return Availability::STATUS_BLOCKED;
        }

        if (!in_array($normalizedStatus, Availability::MANUAL_STATUSES, true)) {
            throw new BusinessRuleException('Statut de disponibilité invalide.');
        }

        return $normalizedStatus;
    }

    private function normalizeBlockReason(?string $blockReason, string $status): ?string
    {
        if ($status !== Availability::STATUS_BLOCKED) {
            return null;
        }

        $normalizedReason = trim((string) $blockReason);

        return $normalizedReason !== '' ? $normalizedReason : null;
    }

    private function normalizeBoatIds(mixed $boatIds): array
    {
        if (!is_array($boatIds)) {
            $boatIds = [$boatIds];
        }

        return array_values(array_unique(array_filter(array_map('intval', $boatIds), static fn (int $boatId): bool => $boatId > 0)));
    }

    private function createDayAvailabilitiesForDates(array $dates, array $boatIds, string $status, ?string $blockReason, int $adminId): array
    {
        $boatIds = $this->normalizeBoatIds($boatIds);
        $status = $this->normalizeManualStatus($status);
        $blockReason = $this->normalizeBlockReason($blockReason, $status);

        if ($boatIds === []) {
            throw new BusinessRuleException('Sélectionnez au moins un bateau.');
        }

        if ($status === Availability::STATUS_BLOCKED && $blockReason === null) {
            throw new BusinessRuleException('Indiquez une raison pour créer des journées bloquées.');
        }

        $boats = $this->boatRepository->findByIds($boatIds);
        $boatsById = [];
        foreach ($boats as $boat) {
            $boatsById[(int) $boat['id']] = $boat;
        }

        $summary = [
            'created' => 0,
            'skipped_existing' => 0,
            'protected_reserved' => 0,
            'skipped_inactive_boats' => 0,
            'errors' => [],
            'total_attempted' => 0,
        ];

        $db = Database::connection();
        $db->beginTransaction();

        try {
            foreach ($dates as $date) {
                foreach ($boatIds as $boatId) {
                    $summary['total_attempted']++;
                    $boat = $boatsById[$boatId] ?? null;

                    if (!$boat || (string) ($boat['status'] ?? '') !== 'active') {
                        $summary['skipped_inactive_boats']++;
                        continue;
                    }

                    $existingAvailabilities = $this->availabilityRepository->findByBoatAndDateForUpdate($boatId, $date);
                    if ($existingAvailabilities !== []) {
                        $isProtected = false;

                        foreach ($existingAvailabilities as $availability) {
                            if ((string) $availability['status'] === Availability::STATUS_RESERVED) {
                                $isProtected = true;
                                break;
                            }

                            if ($this->reservationRepository->existsActiveByAvailabilityId((int) $availability['id'])) {
                                $isProtected = true;
                                break;
                            }
                        }

                        if ($isProtected) {
                            $summary['protected_reserved']++;
                        } else {
                            $summary['skipped_existing']++;
                        }

                        continue;
                    }

                    $this->availabilityRepository->insert([
                        'boat_id' => $boatId,
                        'date' => $date,
                        'start_time' => self::DAY_START_TIME,
                        'end_time' => self::DAY_END_TIME,
                        'slot_type' => self::DAY_SLOT_TYPE,
                        'status' => $status,
                        'block_reason' => $blockReason,
                        'created_by_admin_id' => $adminId,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                    $summary['created']++;
                }
            }

            $db->commit();

            return $summary;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    private function normalizeSelectedDates(array $dates): array
    {
        $normalizedDates = [];

        foreach ($dates as $date) {
            $parsedDate = $this->parseDate((string) $date);

            if ($parsedDate) {
                $normalizedDates[] = $parsedDate->format('Y-m-d');
            }
        }

        return array_values(array_unique($normalizedDates));
    }

    private function parseDate(string $date): ?DateTimeImmutable
    {
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', trim($date));
        $dateErrors = DateTimeImmutable::getLastErrors();
        $warningCount = is_array($dateErrors) ? (int) ($dateErrors['warning_count'] ?? 0) : 0;
        $errorCount = is_array($dateErrors) ? (int) ($dateErrors['error_count'] ?? 0) : 0;

        if (
            !$parsedDate instanceof DateTimeImmutable
            || $parsedDate->format('Y-m-d') !== trim($date)
            || $warningCount > 0
            || $errorCount > 0
        ) {
            return null;
        }

        return $parsedDate;
    }

    private function assertAvailabilityIsManuallyLocked(array $availability, string $message): void
    {
        if ((string) $availability['status'] === Availability::STATUS_RESERVED) {
            throw new BusinessRuleException($message);
        }

        if ($this->reservationRepository->existsActiveByAvailabilityId((int) $availability['id'])) {
            throw new BusinessRuleException($message);
        }
    }
}
