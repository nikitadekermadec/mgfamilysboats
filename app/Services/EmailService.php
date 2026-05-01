<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\EmailLogRepository;
use PHPMailer\PHPMailer\PHPMailer;
use Throwable;

class EmailService
{
    public function __construct(private readonly EmailLogRepository $emailLogRepository = new EmailLogRepository())
    {
    }

    public function send(string $eventType, string $to, string $subject, string $html, array $meta = [], ?string $text = null): bool
    {
        $recipient = strtolower(trim($to));
        $logId = null;

        if ($recipient === '') {
            logger('error', 'Email send skipped: missing recipient', [
                'event' => $eventType,
                'reservation_id' => $meta['reservation_id'] ?? null,
                'contact_id' => $meta['contact_id'] ?? null,
            ]);

            return false;
        }

        try {
            $logId = $this->emailLogRepository->insert([
                'event_type' => $eventType,
                'recipient_email' => $recipient,
                'subject' => $subject,
                'status' => 'pending',
                'related_reservation_id' => $meta['reservation_id'] ?? null,
                'related_contact_id' => $meta['contact_id'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $e) {
            logger('error', 'Email log insert failed', [
                'event' => $eventType,
                'to' => $recipient,
                'reservation_id' => $meta['reservation_id'] ?? null,
                'contact_id' => $meta['contact_id'] ?? null,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);
        }

        try {
            if (!class_exists(PHPMailer::class)) {
                throw new \RuntimeException('PHPMailer is not installed or autoloaded.');
            }

            $mailer = new PHPMailer(true);
            $this->configureMailer($mailer);

            $mailer->setFrom((string) config('mail.from.address'), (string) config('mail.from.name'));
            $mailer->addAddress($recipient);
            $mailer->isHTML(true);
            $mailer->Subject = $subject;
            $mailer->Body = $html;
            $mailer->AltBody = $this->normalizeTextBody($text, $html);

            $mailer->send();
            $providerMessageId = trim((string) $mailer->getLastMessageID());

            if (is_int($logId)) {
                try {
                    $this->emailLogRepository->markSent($logId, $providerMessageId !== '' ? $providerMessageId : null);
                } catch (Throwable $e) {
                    logger('error', 'Email log success update failed', [
                        'event' => $eventType,
                        'to' => $recipient,
                        'reservation_id' => $meta['reservation_id'] ?? null,
                        'contact_id' => $meta['contact_id'] ?? null,
                        'error' => $this->sanitizeErrorMessage($e->getMessage()),
                    ]);
                }
            }

            return true;
        } catch (Throwable $e) {
            $errorMessage = $this->sanitizeErrorMessage($e->getMessage());

            if (is_int($logId)) {
                try {
                    $this->emailLogRepository->markFailed($logId, $errorMessage);
                } catch (Throwable $logException) {
                    logger('error', 'Email log failure update failed', [
                        'event' => $eventType,
                        'to' => $recipient,
                        'reservation_id' => $meta['reservation_id'] ?? null,
                        'contact_id' => $meta['contact_id'] ?? null,
                        'error' => $this->sanitizeErrorMessage($logException->getMessage()),
                    ]);
                }
            }

            logger('error', 'Email send failed', [
                'event' => $eventType,
                'to' => $recipient,
                'reservation_id' => $meta['reservation_id'] ?? null,
                'contact_id' => $meta['contact_id'] ?? null,
                'error' => $errorMessage,
            ]);

            return false;
        }
    }

    public function sendReservationRequestToClient(array $reservationData): bool
    {
        try {
            $recipient = (string) ($reservationData['email'] ?? '');
            return $this->sendReservationRequestToClientRecipient($recipient, $reservationData);
        } catch (Throwable $e) {
            logger('error', 'Client reservation email preparation failed', [
                'reservation_id' => $reservationData['id'] ?? null,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);

            return false;
        }
    }

    public function sendReservationRequestToClientRecipient(string $recipient, array $reservationData): bool
    {
        try {
            $subject = 'Votre demande de reservation a bien ete recue';
            $html = $this->renderTemplate('reservation_request_client.php', [
                'reservation' => $reservationData,
            ]);
            $text = $this->renderTemplate('reservation_request_client.txt.php', [
                'reservation' => $reservationData,
            ]);

            return $this->send('reservation_request_client', $recipient, $subject, $html, [
                'reservation_id' => $reservationData['id'] ?? null,
            ], $text);
        } catch (Throwable $e) {
            logger('error', 'Client reservation email retry preparation failed', [
                'reservation_id' => $reservationData['id'] ?? null,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);

            return false;
        }
    }

    public function sendReservationRequestToAdmin(array $reservationData): bool
    {
        try {
            $recipient = trim((string) config('mail.admin_address', ''));

            if ($recipient === '') {
                logger('error', 'Admin reservation email skipped: missing admin recipient', [
                    'reservation_id' => $reservationData['id'] ?? null,
                ]);

                return false;
            }

            $subject = 'Nouvelle demande de reservation en attente';
            $html = $this->renderTemplate('reservation_request_admin.php', [
                'reservation' => $reservationData,
            ]);
            $text = $this->renderTemplate('reservation_request_admin.txt.php', [
                'reservation' => $reservationData,
            ]);

            return $this->send('reservation_request_admin', $recipient, $subject, $html, [
                'reservation_id' => $reservationData['id'] ?? null,
            ], $text);
        } catch (Throwable $e) {
            logger('error', 'Admin reservation email preparation failed', [
                'reservation_id' => $reservationData['id'] ?? null,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);

            return false;
        }
    }

    public function sendReservationRequestToAdminRecipient(string $recipient, array $reservationData): bool
    {
        try {
            $recipient = trim($recipient);

            if ($recipient === '') {
                logger('error', 'Admin reservation email retry skipped: missing recipient', [
                    'reservation_id' => $reservationData['id'] ?? null,
                ]);

                return false;
            }

            $subject = 'Nouvelle demande de reservation en attente';
            $html = $this->renderTemplate('reservation_request_admin.php', [
                'reservation' => $reservationData,
            ]);
            $text = $this->renderTemplate('reservation_request_admin.txt.php', [
                'reservation' => $reservationData,
            ]);

            return $this->send('reservation_request_admin', $recipient, $subject, $html, [
                'reservation_id' => $reservationData['id'] ?? null,
            ], $text);
        } catch (Throwable $e) {
            logger('error', 'Admin reservation email retry preparation failed', [
                'reservation_id' => $reservationData['id'] ?? null,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);

            return false;
        }
    }

    public function sendReservationStatusUpdate(string $eventType, array $reservationData): bool
    {
        try {
            $recipient = strtolower(trim((string) ($reservationData['email'] ?? '')));

            if ($recipient === '') {
                logger('error', 'Reservation status email skipped: missing client recipient', [
                    'reservation_id' => $reservationData['id'] ?? null,
                    'event' => $eventType,
                ]);

                return false;
            }

            $subject = match ($eventType) {
                'reservation_confirmed' => 'Votre reservation est confirmee',
                'reservation_rejected' => 'Votre demande de reservation n\'a pas pu etre confirmee',
                'reservation_cancelled' => 'Votre reservation a ete annulee',
                default => 'Mise a jour de votre reservation',
            };

            $html = $this->renderTemplate('reservation_status_client.php', [
                'reservation' => $reservationData,
                'eventType' => $eventType,
            ]);
            $text = $this->renderTemplate('reservation_status_client.txt.php', [
                'reservation' => $reservationData,
                'eventType' => $eventType,
            ]);

            return $this->send($eventType, $recipient, $subject, $html, [
                'reservation_id' => $reservationData['id'] ?? null,
            ], $text);
        } catch (Throwable $e) {
            logger('error', 'Reservation status email preparation failed', [
                'reservation_id' => $reservationData['id'] ?? null,
                'event' => $eventType,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);

            return false;
        }
    }

    public function sendContactMessageToAdmin(array $contactData): bool
    {
        try {
            $recipient = trim((string) config('mail.admin_address', ''));

            if ($recipient === '') {
                logger('error', 'Admin contact email skipped: missing admin recipient', [
                    'contact_id' => $contactData['id'] ?? null,
                ]);

                return false;
            }

            $subject = 'Nouveau message de contact';
            $html = $this->renderTemplate('contact_notification_admin.php', [
                'contact' => $contactData,
            ]);
            $text = $this->renderTemplate('contact_notification_admin.txt.php', [
                'contact' => $contactData,
            ]);

            return $this->send('contact_notification', $recipient, $subject, $html, [
                'contact_id' => $contactData['id'] ?? null,
            ], $text);
        } catch (Throwable $e) {
            logger('error', 'Admin contact email preparation failed', [
                'contact_id' => $contactData['id'] ?? null,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);

            return false;
        }
    }

    public function sendContactAcknowledgementToClient(array $contactData): bool
    {
        try {
            $recipient = strtolower(trim((string) ($contactData['email'] ?? '')));

            if ($recipient === '') {
                logger('error', 'Client contact acknowledgement skipped: missing recipient', [
                    'contact_id' => $contactData['id'] ?? null,
                ]);

                return false;
            }

            $subject = 'Votre message a bien ete recu';
            $html = $this->renderTemplate('contact_acknowledgement_client.php', [
                'contact' => $contactData,
            ]);
            $text = $this->renderTemplate('contact_acknowledgement_client.txt.php', [
                'contact' => $contactData,
            ]);

            return $this->send('contact_acknowledgement', $recipient, $subject, $html, [
                'contact_id' => $contactData['id'] ?? null,
            ], $text);
        } catch (Throwable $e) {
            logger('error', 'Client contact acknowledgement preparation failed', [
                'contact_id' => $contactData['id'] ?? null,
                'error' => $this->sanitizeErrorMessage($e->getMessage()),
            ]);

            return false;
        }
    }

    private function configureMailer(PHPMailer $mailer): void
    {
        $host = trim((string) config('mail.host', ''));
        $port = (int) config('mail.port', 587);
        $username = trim((string) config('mail.username', ''));
        $password = (string) config('mail.password', '');
        $encryption = strtolower(trim((string) config('mail.encryption', '')));

        if ($host === '') {
            throw new \RuntimeException('SMTP host is not configured.');
        }

        $mailer->isSMTP();
        $mailer->Host = $host;
        $mailer->Port = $port;
        $mailer->CharSet = 'UTF-8';
        $mailer->Timeout = 15;

        if ($username !== '' || $password !== '') {
            $mailer->SMTPAuth = true;
            $mailer->Username = $username;
            $mailer->Password = $password;
        } else {
            $mailer->SMTPAuth = false;
        }

        if (in_array($encryption, ['tls', 'starttls'], true)) {
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif (in_array($encryption, ['ssl', 'smtps'], true)) {
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        }
    }

    private function renderTemplate(string $template, array $data): string
    {
        $path = base_path('app/Views/emails/' . ltrim($template, '/'));

        if (!is_file($path)) {
            throw new \RuntimeException('Email template not found: ' . $template);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $path;
        return (string) ob_get_clean();
    }

    private function normalizeTextBody(?string $text, string $html): string
    {
        if ($text !== null && trim($text) !== '') {
            return trim($text);
        }

        $plainText = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $html)), ENT_QUOTES, 'UTF-8'));

        return $plainText !== '' ? $plainText : 'Notification email';
    }

    private function sanitizeErrorMessage(string $message): string
    {
        $sanitized = $message;
        $smtpPassword = (string) config('mail.password', '');

        if ($smtpPassword !== '') {
            $sanitized = str_replace($smtpPassword, '[redacted]', $sanitized);
        }

        return mb_substr($sanitized, 0, 2000);
    }
}
