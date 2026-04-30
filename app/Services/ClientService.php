<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ClientRepository;

class ClientService
{
    public function __construct(private readonly ClientRepository $clientRepository = new ClientRepository())
    {
    }

    public function findOrCreate(array $data): int
    {
        $email = strtolower(trim((string) $data['email']));
        $existing = $this->clientRepository->findByEmail($email);

        if ($existing) {
            $this->clientRepository->updateById((int) $existing['id'], [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'],
                'country' => $data['country'] ?? null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            return (int) $existing['id'];
        }

        return $this->clientRepository->insert([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $email,
            'phone' => $data['phone'],
            'country' => $data['country'] ?? null,
            'language' => $data['language'] ?? 'fr',
            'marketing_opt_in' => isset($data['marketing_opt_in']) ? 1 : 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
