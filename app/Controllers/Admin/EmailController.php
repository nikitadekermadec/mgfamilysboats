<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Services\EmailRetryService;
use App\Services\MailboxService;

class EmailController extends Controller
{
    public function index(): void
    {
        $inbox = (new MailboxService())->latestInboxMessages();

        $this->view('admin/emails/index', [
            'pageTitle' => 'Boîte mail',
            'inbox' => $inbox,
        ]);
    }

    public function send(): void
    {
        $recipient = strtolower(trim((string) $this->request->post('recipient', '')));
        $subject = trim((string) $this->request->post('subject', ''));
        $message = trim((string) $this->request->post('message', ''));

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
            Session::flash('error', 'Merci de saisir un destinataire valide, un sujet et un message.');
            $this->redirect('/admin/emails');
        }

        $sent = (new \App\Services\EmailService())->sendManualMessage($recipient, $subject, $message);
        Session::flash($sent ? 'success' : 'error', $sent ? 'Email envoyé depuis contact@mgfamilysboats.fr.' : 'Envoi impossible. Vérifiez la configuration SMTP.');
        $this->redirect('/admin/emails');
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
}
