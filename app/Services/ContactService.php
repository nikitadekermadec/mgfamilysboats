<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ContactMessageRepository;

class ContactService
{
    public function __construct(
        private readonly ContactMessageRepository $contactMessageRepository = new ContactMessageRepository(),
        private readonly EmailService $emailService = new EmailService()
    ) {
    }

    public function createMessage(array $payload): int
    {
        $id = $this->contactMessageRepository->insert([
            'full_name' => $payload['full_name'],
            'email' => $payload['email'],
            'phone' => $payload['phone'] ?? null,
            'subject' => $payload['subject'] ?? null,
            'message' => $payload['message'],
            'status' => 'new',
            'source_page' => '/contact',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->emailService->send(
            'contact_notification',
            (string) config('mail.admin_address'),
            'Nouveau message de contact',
            '<p>Nouveau message de ' . e((string) $payload['full_name']) . '</p>',
            ['contact_id' => $id]
        );

        return $id;
    }
}
