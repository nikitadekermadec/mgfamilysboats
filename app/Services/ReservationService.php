<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Session;
use App\Exceptions\BusinessRuleException;
use App\Models\Availability;
use App\Models\Reservation;
use App\Repositories\AvailabilityRepository;
use App\Repositories\ReservationRepository;
use App\Repositories\ReservationStatusHistoryRepository;
use App\Repositories\SumupLinkRepository;

class ReservationService
{
    private const MISSING_PAYMENT_LINK_CLIENT_MESSAGE = 'Nous ne pouvons pas traiter correctement votre demande pour le moment. Merci de contacter MG FAMILY’S BOATS afin de finaliser votre réservation.';

    private const PAYMENT_TRACKING_COLUMNS = [
        'requested_payment_method',
        'payment_status',
        'payment_request_sent_at',
        'payment_received_at',
    ];

    public function __construct(
        private readonly ReservationRepository $reservationRepository = new ReservationRepository(),
        private readonly ReservationStatusHistoryRepository $historyRepository = new ReservationStatusHistoryRepository(),
        private readonly ClientService $clientService = new ClientService(),
        private readonly AvailabilityRepository $availabilityRepository = new AvailabilityRepository(),
        private readonly AvailabilityService $availabilityService = new AvailabilityService(),
        private readonly EmailService $emailService = new EmailService(),
        private readonly SumupLinkRepository $sumupLinkRepository = new SumupLinkRepository()
    ) {
    }

    public function createReservationRequest(array $payload): int
    {
        $connection = Database::connection();
        $availabilityId = (int) ($payload['availability_id'] ?? 0);
        $participantsCount = (int) ($payload['participants_count'] ?? 0);
        $clientEmail = strtolower(trim((string) ($payload['client']['email'] ?? '')));
        $reservationId = 0;
        $reservationEmailData = [];
        $missingPaymentLinkContext = null;

        $payload['client']['email'] = $clientEmail;

        $connection->beginTransaction();

        try {
            $availability = $this->availabilityRepository->findByIdWithBoatForUpdate($availabilityId);

            if (!$availability || (string) $availability['status'] !== 'available') {
                throw new BusinessRuleException("Ce créneau n'est plus disponible.");
            }

            if ((string) $availability['boat_status'] !== 'active') {
                throw new BusinessRuleException("Ce bateau n'est pas disponible à la réservation.");
            }

            if ((string) $availability['date'] < date('Y-m-d')) {
                throw new BusinessRuleException("Cette date n'est plus réservable.");
            }

            if ($participantsCount < 1) {
                throw new BusinessRuleException('Le nombre de participants est invalide.');
            }

            if ($participantsCount > (int) $availability['boat_capacity']) {
                throw new BusinessRuleException('Le nombre de participants dépasse la capacité du bateau.');
            }

            if ($this->reservationRepository->existsActiveByAvailabilityId((int) $availability['id'])) {
                throw new BusinessRuleException("Ce créneau n'est plus disponible.");
            }

            $clientId = $this->clientService->findOrCreate($payload['client']);
            $reference = $this->generateReference();
            $timestamp = date('Y-m-d H:i:s');

            $requestedPaymentMethod = $this->normalizeRequestedPaymentMethod($payload['requested_payment_method'] ?? null);
            if ($requestedPaymentMethod === null) {
                throw new BusinessRuleException('Le mode de suivi du paiement est invalide.');
            }

            $totalAmount = is_numeric($availability['boat_price_full_day'] ?? null)
                ? number_format((float) $availability['boat_price_full_day'], 2, '.', '')
                : null;
            $paymentSummary = $this->paymentSummary([
                'reference' => $reference,
                'requested_payment_method' => $requestedPaymentMethod,
                'payment_status' => Reservation::PAYMENT_STATUS_PENDING,
                'total_amount' => $totalAmount,
                'currency' => 'EUR',
            ]);

            if (!$this->hasUsablePaymentLink($paymentSummary)) {
                $missingPaymentLinkContext = [
                    'reservation_id' => null,
                    'reference' => $reference,
                    'boat_id' => (int) $availability['boat_id'],
                    'boat_name' => (string) $availability['boat_name'],
                    'amount' => $totalAmount,
                    'currency' => 'EUR',
                    'slot_date' => (string) $availability['date'],
                    'client_email' => $clientEmail,
                ];

                throw new BusinessRuleException(self::MISSING_PAYMENT_LINK_CLIENT_MESSAGE);
            }

            $reservationData = [
                'reference' => $reference,
                'client_id' => $clientId,
                'boat_id' => (int) $availability['boat_id'],
                'availability_id' => (int) $availability['id'],
                'slot_date' => (string) $availability['date'],
                'start_time' => (string) $availability['start_time'],
                'end_time' => (string) $availability['end_time'],
                'participants_count' => $participantsCount,
                'status' => 'pending',
                'source' => 'web',
                'total_amount' => $totalAmount,
                'special_requests' => $payload['special_requests'] ?? null,
                'requested_at' => $timestamp,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];

            if ($this->reservationRepository->hasColumn('requested_payment_method')) {
                $reservationData['requested_payment_method'] = $requestedPaymentMethod;
            }

            if ($this->reservationRepository->hasColumn('payment_status')) {
                $reservationData['payment_status'] = Reservation::PAYMENT_STATUS_PENDING;
            }

            $reservationId = $this->reservationRepository->insert($reservationData);

            $reservationEmailData = [
                'id' => $reservationId,
                'reference' => $reference,
                'boat_name' => (string) $availability['boat_name'],
                'slot_date' => (string) $availability['date'],
                'start_time' => (string) $availability['start_time'],
                'end_time' => (string) $availability['end_time'],
                'participants_count' => $participantsCount,
                'requested_payment_method' => $requestedPaymentMethod,
                'payment_status' => Reservation::PAYMENT_STATUS_PENDING,
                'total_amount' => $totalAmount,
                'currency' => 'EUR',
                'payment' => $paymentSummary,
                'status' => 'pending',
                'special_requests' => (string) ($payload['special_requests'] ?? ''),
                'requested_at' => $timestamp,
                'first_name' => (string) ($payload['client']['first_name'] ?? ''),
                'last_name' => (string) ($payload['client']['last_name'] ?? ''),
                'email' => $clientEmail,
                'phone' => (string) ($payload['client']['phone'] ?? ''),
                'country' => (string) ($payload['client']['country'] ?? ''),
            ];

            $reserved = $this->availabilityRepository->reserveIfAvailable((int) $availability['id']);

            if (!$reserved) {
                throw new BusinessRuleException("Ce créneau n'est plus disponible.");
            }

            $this->historyRepository->createEntry($reservationId, null, 'pending', null, 'Demande envoyée via le front-office.');

            $connection->commit();
        } catch (\Throwable $e) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            if ($missingPaymentLinkContext !== null) {
                logger('error', 'No active payment link found for reservation amount', $missingPaymentLinkContext);
                $this->emailService->sendMissingPaymentLinkAlert($missingPaymentLinkContext);
            }

            throw $e;
        }

        if ($reservationEmailData !== []) {
            $this->emailService->sendReservationRequestToClient($reservationEmailData);
            $this->emailService->sendReservationRequestToAdmin($reservationEmailData);
        }

        return $reservationId;
    }

    public function markPaymentRequestSent(int $reservationId): void
    {
        $this->updatePaymentStatus($reservationId, Reservation::PAYMENT_STATUS_REQUEST_SENT, [
            'payment_request_sent_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function paymentSummaryForReservation(array $reservation): array
    {
        return $this->paymentSummary($reservation);
    }

    public function updateStatus(int $reservationId, string $newStatus, ?string $note = null): bool
    {
        return (bool) $this->updateStatusWithOutcome($reservationId, $newStatus, $note)['success'];
    }

    public function updateStatusWithOutcome(int $reservationId, string $newStatus, ?string $note = null): array
    {
        $connection = Database::connection();
        $emailEvent = null;
        $emailSent = null;

        $connection->beginTransaction();

        try {
            $reservation = $this->reservationRepository->findByIdForUpdate($reservationId);

            if (!$reservation) {
                $connection->rollBack();
                return false;
            }

            $oldStatus = (string) $reservation['status'];
            $allowedTransitions = Reservation::ALLOWED_TRANSITIONS[$oldStatus] ?? [];

            if (!in_array($newStatus, $allowedTransitions, true)) {
                throw new BusinessRuleException('Transition de statut non autorisée.');
            }

            $availability = $this->availabilityRepository->findByIdWithBoatForUpdate((int) $reservation['availability_id']);

            if (!$availability) {
                throw new BusinessRuleException('La disponibilité liée à cette réservation est introuvable.');
            }

            $this->assertReservationCanTransition($reservation, $availability, $newStatus);

            $updateData = [
                'status' => $newStatus,
                'updated_at' => date('Y-m-d H:i:s'),
                'decision_reason' => $note,
            ];

            if ($newStatus === Reservation::STATUS_CONFIRMED) {
                $updateData['confirmed_at'] = date('Y-m-d H:i:s');
            }

            if ($newStatus === Reservation::STATUS_CANCELLED) {
                $updateData['cancelled_at'] = date('Y-m-d H:i:s');
            }

            $updated = $this->reservationRepository->updateById($reservationId, $updateData);

            if (!$updated) {
                $connection->rollBack();
                return false;
            }

            $this->syncAvailabilityStatus((int) $availability['id'], (string) $availability['status'], $newStatus);

            $this->historyRepository->createEntry(
                $reservationId,
                $oldStatus,
                $newStatus,
                (int) Session::get('admin.id'),
                $note
            );

            $connection->commit();

            $emailEvent = match ($newStatus) {
                Reservation::STATUS_CONFIRMED => 'reservation_confirmed',
                Reservation::STATUS_REJECTED => 'reservation_rejected',
                Reservation::STATUS_CANCELLED => 'reservation_cancelled',
                default => null,
            };
        } catch (\Throwable $e) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            throw $e;
        }

        if ($emailEvent !== null) {
            $reservation = $this->reservationRepository->findByIdWithRelations($reservationId);

            if ($reservation) {
                $emailSent = $this->emailService->sendReservationStatusUpdate($emailEvent, $reservation);
            }
        }

        return [
            'success' => true,
            'email_expected' => $emailEvent !== null,
            'email_sent' => $emailSent,
        ];
    }

    private function generateReference(): string
    {
        return 'MFB-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }

    private function normalizeRequestedPaymentMethod(mixed $method): ?string
    {
        $method = trim((string) $method);
        if ($method === 'transfer') {
            $method = Reservation::PAYMENT_METHOD_BANK_TRANSFER;
        }

        return in_array($method, Reservation::PAYMENT_METHODS, true) ? $method : null;
    }

    private function updatePaymentStatus(int $reservationId, string $paymentStatus, array $extraData = []): void
    {
        if (!in_array($paymentStatus, Reservation::PAYMENT_STATUSES, true)) {
            throw new BusinessRuleException('Statut de paiement invalide.');
        }

        $this->assertPaymentTrackingAvailable();

        $reservation = $this->reservationRepository->findById($reservationId);
        if (!$reservation) {
            throw new BusinessRuleException('Réservation introuvable.');
        }

        $data = array_merge($extraData, [
            'payment_status' => $paymentStatus,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->reservationRepository->updateById($reservationId, $data);
    }

    private function assertPaymentTrackingAvailable(): void
    {
        foreach (self::PAYMENT_TRACKING_COLUMNS as $column) {
            if (!$this->reservationRepository->hasColumn($column)) {
                throw new BusinessRuleException('Le suivi de paiement n’est pas encore disponible en base. Appliquez la migration paiement V1.');
            }
        }
    }

    private function paymentSummary(array $reservation): array
    {
        $method = $this->normalizeRequestedPaymentMethod($reservation['requested_payment_method'] ?? null);
        $amount = is_numeric($reservation['total_amount'] ?? null) ? (float) $reservation['total_amount'] : null;
        $currency = (string) ($reservation['currency'] ?? 'EUR');
        $settings = (new SettingService())->all();
        $summary = [
            'method' => $method,
            'method_label' => $this->paymentMethodLabel($method),
            'status' => (string) ($reservation['payment_status'] ?? Reservation::PAYMENT_STATUS_PENDING),
            'status_label' => $this->paymentStatusLabel((string) ($reservation['payment_status'] ?? Reservation::PAYMENT_STATUS_PENDING)),
            'amount' => $amount,
            'amount_label' => $amount !== null ? number_format($amount, 0, ',', ' ') . ' ' . $currency : 'Montant à confirmer',
            'reference' => (string) ($reservation['reference'] ?? ''),
            'bank_iban' => trim((string) ($settings['payment_bank_iban'] ?? '')),
            'bank_bic' => trim((string) ($settings['payment_bank_bic'] ?? '')),
            'bank_account_holder' => trim((string) ($settings['payment_bank_account_holder'] ?? '')),
            'bank_instructions' => trim((string) ($settings['payment_bank_instructions'] ?? '')),
            'payment_link_note' => 'Lien de paiement à transmettre après validation.',
            'payment_url' => '',
            'payment_label' => '',
            'payment_link_missing' => false,
            'sumup_url' => '',
            'sumup_label' => '',
            'sumup_missing' => false,
        ];

        if (in_array($method, [Reservation::PAYMENT_METHOD_SUMUP_LINK, Reservation::PAYMENT_METHOD_PAYMENT_LINK], true)) {
            $paymentLink = $this->matchingSumupLink($amount);
            $summary['payment_url'] = $paymentLink['url'];
            $summary['payment_label'] = $paymentLink['label'];
            $summary['payment_link_missing'] = $paymentLink['url'] === '';
            $summary['sumup_url'] = $paymentLink['url'];
            $summary['sumup_label'] = $paymentLink['label'];
            $summary['sumup_missing'] = $paymentLink['url'] === '';

            if ($summary['payment_link_missing']) {
                logger('error', 'Missing active payment link for reservation amount', [
                    'reference' => $summary['reference'],
                    'amount' => $amount,
                    'currency' => $currency,
                ]);
            }
        }

        return $summary;
    }

    private function hasUsablePaymentLink(array $paymentSummary): bool
    {
        return trim((string) ($paymentSummary['payment_url'] ?? '')) !== '';
    }

    private function matchingSumupLink(?float $amount): array
    {
        if ($amount === null) {
            return ['label' => '', 'url' => ''];
        }

        try {
            $link = $this->sumupLinkRepository->findActiveByAmount($amount);
        } catch (\Throwable $e) {
            logger('error', 'Payment link lookup failed', [
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);

            return ['label' => '', 'url' => ''];
        }

        if (!$link) {
            return ['label' => '', 'url' => ''];
        }

        return [
            'label' => trim((string) ($link['label'] ?? '')),
            'url' => trim((string) ($link['url'] ?? '')),
        ];
    }

    private function paymentMethodLabel(?string $method): string
    {
        return match ($method) {
            Reservation::PAYMENT_METHOD_BANK_TRANSFER,
            Reservation::PAYMENT_METHOD_SUMUP_LINK,
            Reservation::PAYMENT_METHOD_PAYMENT_LINK => 'Lien de paiement à transmettre',
            default => 'Non renseigné',
        };
    }

    private function paymentStatusLabel(string $status): string
    {
        return match ($status) {
            Reservation::PAYMENT_STATUS_REQUEST_SENT => 'Demande envoyée',
            Reservation::PAYMENT_STATUS_PAID => 'Payé',
            Reservation::PAYMENT_STATUS_REFUNDED => 'Remboursé',
            default => 'En attente',
        };
    }

    private function syncAvailabilityStatus(int $availabilityId, string $currentStatus, string $newStatus): void
    {
        if (in_array($newStatus, Reservation::RELEASING_STATUSES, true)) {
            if ($currentStatus === Availability::STATUS_RESERVED) {
                $released = $this->availabilityRepository->releaseIfReserved($availabilityId);

                if (!$released) {
                    throw new BusinessRuleException("Impossible de libérer le créneau lié à cette réservation.");
                }
            } elseif ($currentStatus !== Availability::STATUS_AVAILABLE) {
                throw new BusinessRuleException("La disponibilité liée à cette réservation n'est pas dans un état cohérent.");
            }

            return;
        }

        if (!in_array($newStatus, Reservation::ACTIVE_SLOT_STATUSES, true)) {
            throw new BusinessRuleException('Transition de statut non autorisée.');
        }

        if ($currentStatus === Availability::STATUS_RESERVED) {
            return;
        }

        if ($currentStatus !== Availability::STATUS_AVAILABLE) {
            throw new BusinessRuleException("La disponibilité liée à cette réservation n'est pas dans un état cohérent.");
        }

        $reserved = $this->availabilityRepository->reserveIfAvailable($availabilityId);

        if (!$reserved) {
            throw new BusinessRuleException("Impossible de bloquer le créneau lié à cette réservation.");
        }
    }

    private function assertReservationCanTransition(array $reservation, array $availability, string $newStatus): void
    {
        $reservationId = (int) ($reservation['id'] ?? 0);
        $reservationBoatId = (int) ($reservation['boat_id'] ?? 0);
        $availabilityBoatId = (int) ($availability['boat_id'] ?? 0);
        $reservationDate = (string) ($reservation['slot_date'] ?? '');
        $availabilityDate = (string) ($availability['date'] ?? '');

        if ($reservationBoatId <= 0 || $availabilityBoatId <= 0) {
            throw new BusinessRuleException('Le bateau lié à cette réservation est introuvable.');
        }

        if ($reservationBoatId !== $availabilityBoatId) {
            throw new BusinessRuleException('La réservation et la disponibilité ne concernent pas le même bateau.');
        }

        if ($reservationDate === '' || $reservationDate !== $availabilityDate) {
            throw new BusinessRuleException('La date de réservation ne correspond pas à la disponibilité liée.');
        }

        if (
            (string) ($reservation['start_time'] ?? '') !== (string) ($availability['start_time'] ?? '')
            || (string) ($reservation['end_time'] ?? '') !== (string) ($availability['end_time'] ?? '')
            || (string) ($availability['slot_type'] ?? '') !== 'full_day'
        ) {
            throw new BusinessRuleException('La réservation ne correspond pas à une journée complète cohérente.');
        }

        if ($newStatus !== Reservation::STATUS_CONFIRMED) {
            return;
        }

        if ((string) ($availability['boat_status'] ?? '') !== 'active') {
            throw new BusinessRuleException("Le bateau n'est pas actif côté site. Clarifiez la situation avant de confirmer le client.");
        }

        if (!in_array((string) ($availability['status'] ?? ''), [Availability::STATUS_RESERVED, Availability::STATUS_AVAILABLE], true)) {
            throw new BusinessRuleException("La journée liée n'est pas dans un état confirmable.");
        }

        if ($reservationDate < date('Y-m-d')) {
            throw new BusinessRuleException('Cette réservation concerne une date passée. Clarifiez la situation avant confirmation.');
        }

        $conflict = $this->reservationRepository->findActiveConflictByBoatAndDate(
            $reservationBoatId,
            $reservationDate,
            $reservationId
        );

        if ($conflict) {
            $clientName = trim((string) ($conflict['first_name'] ?? '') . ' ' . (string) ($conflict['last_name'] ?? ''));
            throw new BusinessRuleException(
                'Conflit détecté : une autre réservation active existe déjà pour ce bateau à cette date'
                . ($clientName !== '' ? ' (' . $clientName . ')' : '')
                . '.'
            );
        }
    }
}
