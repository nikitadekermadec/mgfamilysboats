<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\EmailLogRepository;

class EmailRetryService
{
    public function __construct(
        private readonly EmailLogRepository $emailLogRepository = new EmailLogRepository(),
        private readonly EmailService $emailService = new EmailService()
    ) {
    }

    public function resend(int $emailLogId): array
    {
        $log = $this->emailLogRepository->findByIdWithReservation($emailLogId);

        if (!$log) {
            return ['success' => false, 'message' => 'Log email introuvable.'];
        }

        if (!in_array((string) $log['status'], ['failed', 'pending'], true)) {
            return ['success' => false, 'message' => 'Seuls les emails en échec ou en attente peuvent être renvoyés.'];
        }

        if (!$this->canResend($log)) {
            return ['success' => false, 'message' => 'Renvoi indisponible pour ce log email.'];
        }

        $sent = match ((string) $log['event_type']) {
            'reservation_request_client', 'reservation_request_admin' => $this->resendReservationRequest($log),
            'reservation_confirmed', 'reservation_rejected', 'reservation_cancelled' => $this->resendReservationStatusUpdate($log),
            'contact_notification', 'contact_acknowledgement' => $this->resendContactEmail($log),
            default => false,
        };

        return [
            'success' => $sent,
            'message' => $sent
                ? 'Email remis en file et envoyé avec succès.'
                : 'La tentative de renvoi a échoué. Un nouveau log email a été créé.',
        ];
    }

    public function canResend(array $log): bool
    {
        if (!in_array((string) ($log['status'] ?? ''), ['failed', 'pending'], true)) {
            return false;
        }

        if (trim((string) ($log['recipient_email'] ?? '')) === '') {
            return false;
        }

        $eventType = (string) ($log['event_type'] ?? '');

        if (in_array($eventType, ['reservation_request_client', 'reservation_request_admin'], true)) {
            return (int) ($log['related_reservation_id'] ?? 0) > 0;
        }

        if (in_array($eventType, ['contact_notification', 'contact_acknowledgement'], true)) {
            return (int) ($log['related_contact_id'] ?? 0) > 0;
        }

        if ((int) ($log['related_reservation_id'] ?? 0) < 1) {
            return false;
        }

        $expectedStatus = match ($eventType) {
            'reservation_confirmed' => 'confirmed',
            'reservation_rejected' => 'rejected',
            'reservation_cancelled' => 'cancelled',
            default => null,
        };

        return $expectedStatus !== null && (string) ($log['reservation_status'] ?? '') === $expectedStatus;
    }

    private function resendReservationRequest(array $log): bool
    {
        $reservationData = $this->reservationDataFromLog($log);
        $recipient = strtolower(trim((string) $log['recipient_email']));
        $clientEmail = strtolower(trim((string) ($log['email'] ?? '')));

        if ($recipient === $clientEmail) {
            return $this->emailService->sendReservationRequestToClientRecipient($recipient, $reservationData);
        }

        return $this->emailService->sendReservationRequestToAdminRecipient($recipient, $reservationData);
    }

    private function resendReservationStatusUpdate(array $log): bool
    {
        $reservationData = $this->reservationDataFromLog($log);

        return $this->emailService->sendReservationStatusUpdate((string) $log['event_type'], $reservationData);
    }

    private function resendContactEmail(array $log): bool
    {
        $contactData = [
            'id' => (int) ($log['related_contact_id'] ?? 0),
            'full_name' => (string) ($log['contact_full_name'] ?? ''),
            'email' => (string) ($log['contact_email'] ?? ''),
            'phone' => (string) ($log['contact_phone'] ?? ''),
            'subject' => (string) ($log['contact_subject'] ?? ''),
            'message' => (string) ($log['contact_message'] ?? ''),
        ];

        return match ((string) $log['event_type']) {
            'contact_notification' => $this->emailService->sendContactMessageToAdmin($contactData),
            'contact_acknowledgement' => $this->emailService->sendContactAcknowledgementToClient($contactData),
            default => false,
        };
    }

    private function reservationDataFromLog(array $log): array
    {
        return [
            'id' => (int) $log['related_reservation_id'],
            'reference' => (string) ($log['reference'] ?? ''),
            'boat_name' => (string) ($log['boat_name'] ?? ''),
            'slot_date' => (string) ($log['slot_date'] ?? ''),
            'start_time' => (string) ($log['start_time'] ?? ''),
            'end_time' => (string) ($log['end_time'] ?? ''),
            'participants_count' => (int) ($log['participants_count'] ?? 0),
            'requested_payment_method' => (string) ($log['requested_payment_method'] ?? ''),
            'payment_status' => (string) ($log['payment_status'] ?? 'pending'),
            'total_amount' => $log['total_amount'] ?? null,
            'currency' => (string) ($log['currency'] ?? 'EUR'),
            'payment' => (new ReservationService())->paymentSummaryForReservation([
                'reference' => (string) ($log['reference'] ?? ''),
                'requested_payment_method' => (string) ($log['requested_payment_method'] ?? ''),
                'payment_status' => (string) ($log['payment_status'] ?? 'pending'),
                'total_amount' => $log['total_amount'] ?? null,
                'currency' => (string) ($log['currency'] ?? 'EUR'),
            ]),
            'status' => (string) ($log['reservation_status'] ?? ''),
            'special_requests' => (string) ($log['special_requests'] ?? ''),
            'requested_at' => (string) ($log['requested_at'] ?? ''),
            'first_name' => (string) ($log['first_name'] ?? ''),
            'last_name' => (string) ($log['last_name'] ?? ''),
            'email' => (string) ($log['email'] ?? ''),
            'phone' => (string) ($log['phone'] ?? ''),
            'country' => (string) ($log['country'] ?? ''),
        ];
    }
}
