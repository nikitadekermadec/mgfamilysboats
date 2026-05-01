<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Repositories\EmailLogRepository;
use App\Services\EmailRetryService;

class EmailController extends Controller
{
    public function index(): void
    {
        $filters = [
            'status' => $this->normalizeFilter((string) $this->request->query('status', ''), ['pending', 'sent', 'failed']),
            'event_type' => $this->normalizeFilter((string) $this->request->query('event_type', ''), [
                'reservation_request_client',
                'reservation_request_admin',
                'reservation_confirmed',
                'reservation_rejected',
                'reservation_cancelled',
                'contact_notification',
                'contact_acknowledgement',
                'manual',
            ]),
            'recipient' => trim((string) $this->request->query('recipient', '')),
        ];

        $emailLogs = [];
        $retryService = new EmailRetryService();

        try {
            $emailLogs = (new EmailLogRepository())->findWithFilters($filters);
        } catch (\Throwable $e) {
            logger('error', 'Admin email logs load failed', ['error' => $e->getMessage()]);
            Session::flash('error', 'Chargement des emails impossible.');
        }

        $this->view('admin/emails/index', [
            'pageTitle' => 'Diagnostic emails',
            'emailLogs' => $emailLogs,
            'filters' => $filters,
            'retryService' => $retryService,
            'statuses' => ['' => 'Tous les statuts', 'failed' => 'Échec', 'pending' => 'En attente', 'sent' => 'Envoyé'],
            'eventTypes' => [
                '' => 'Tous les événements',
                'reservation_request_client' => 'Demande de réservation client',
                'reservation_request_admin' => 'Notification admin nouvelle réservation',
                'reservation_confirmed' => 'Réservation confirmée',
                'reservation_rejected' => 'Réservation refusée',
                'reservation_cancelled' => 'Réservation annulée',
                'contact_notification' => 'Notification admin contact',
                'contact_acknowledgement' => 'Accusé client contact',
                'manual' => 'Manuel',
            ],
        ]);
    }

    public function resend(string $id): void
    {
        try {
            $result = (new EmailRetryService())->resend((int) $id);
            Session::flash($result['success'] ? 'success' : 'error', $result['message']);
        } catch (\Throwable $e) {
            logger('error', 'Admin email resend failed', ['error' => $e->getMessage(), 'id' => $id]);
            Session::flash('error', 'Renvoi impossible.');
        }

        $this->redirect('/admin/emails');
    }

    private function normalizeFilter(string $value, array $allowed): string
    {
        return in_array($value, $allowed, true) ? $value : '';
    }
}
