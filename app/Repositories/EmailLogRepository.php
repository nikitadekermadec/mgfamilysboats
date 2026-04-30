<?php

declare(strict_types=1);

namespace App\Repositories;

class EmailLogRepository extends BaseRepository
{
    protected string $table = 'email_logs';

    public function markSent(int $id, ?string $providerMessageId = null): bool
    {
        return $this->updateById($id, [
            'status' => 'sent',
            'provider_message_id' => $providerMessageId,
            'sent_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function markFailed(int $id, string $error): bool
    {
        return $this->updateById($id, [
            'status' => 'failed',
            'error_message' => mb_substr($error, 0, 2000),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
