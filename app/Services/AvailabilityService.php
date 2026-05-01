<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Exceptions\BusinessRuleException;
use App\Models\Availability;
use App\Repositories\AvailabilityRepository;
use App\Repositories\ReservationRepository;
use DateTimeImmutable;

class AvailabilityService
{
    private const DAY_START_TIME = '09:00:00';
    private const DAY_END_TIME = '16:00:00';
    private const DAY_SLOT_TYPE = 'full_day';

    public function __construct(
        private readonly AvailabilityRepository $availabilityRepository = new AvailabilityRepository(),
        private readonly ReservationRepository $reservationRepository = new ReservationRepository(),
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
