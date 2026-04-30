<?php

declare(strict_types=1);

namespace App\Repositories;

class ClientRepository extends BaseRepository
{
    protected string $table = 'clients';

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM clients WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
