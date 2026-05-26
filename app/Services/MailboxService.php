<?php

declare(strict_types=1);

namespace App\Services;

class MailboxService
{
    /** @var resource|null */
    private $stream = null;

    private int $tagCounter = 1;
    private array $lastLiterals = [];

    public function latestInboxMessages(int $limit = 20): array
    {
        $limit = max(1, min($limit, 50));

        try {
            $this->connect();
            $this->command('LOGIN ' . $this->quote((string) config('mail.mailbox.username')) . ' ' . $this->quote((string) config('mail.mailbox.password')));
            $this->command('EXAMINE INBOX');
            $search = $this->command('UID SEARCH ALL');
            $uids = $this->uidsFromSearch($search['raw']);
            $uids = array_slice(array_reverse($uids), 0, $limit);
            $messages = [];

            foreach ($uids as $uid) {
                $fetch = $this->command('UID FETCH ' . $uid . ' (UID BODY.PEEK[HEADER.FIELDS (FROM SUBJECT DATE)] BODY.PEEK[TEXT]<0.1200>)');
                $messages[] = $this->messageFromFetch($uid, $fetch['raw'], $fetch['literals']);
            }

            $this->command('LOGOUT', false);
            $this->close();

            return [
                'ok' => true,
                'messages' => $messages,
                'error' => '',
            ];
        } catch (\Throwable $e) {
            $this->close();
            logger('error', 'Mailbox inbox load failed', ['error' => $e->getMessage()]);

            return [
                'ok' => false,
                'messages' => [],
                'error' => 'Impossible de charger la boîte mail. Vérifiez la configuration IMAP.',
            ];
        }
    }

    private function connect(): void
    {
        $host = trim((string) config('mail.mailbox.host', ''));
        $port = (int) config('mail.mailbox.port', 993);
        $password = (string) config('mail.mailbox.password', '');

        if ($host === '' || $password === '') {
            throw new \RuntimeException('Mailbox IMAP credentials are incomplete.');
        }

        $scheme = strtolower((string) config('mail.mailbox.encryption', 'ssl')) === 'ssl' ? 'ssl' : 'tcp';
        $target = $scheme . '://' . $host . ':' . $port;
        $this->stream = @stream_socket_client($target, $errno, $errstr, 15);

        if (!is_resource($this->stream)) {
            throw new \RuntimeException('IMAP connection failed: ' . $errstr);
        }

        stream_set_timeout($this->stream, 15);
        fgets($this->stream);
    }

    private function command(string $command, bool $requireOk = true): array
    {
        if (!is_resource($this->stream)) {
            throw new \RuntimeException('IMAP stream is not connected.');
        }

        $tag = 'A' . str_pad((string) $this->tagCounter++, 4, '0', STR_PAD_LEFT);
        $this->lastLiterals = [];
        fwrite($this->stream, $tag . ' ' . $command . "\r\n");
        $raw = $this->readResponse($tag);

        if ($requireOk && !preg_match('/^' . preg_quote($tag, '/') . '\s+OK\b/mi', $raw)) {
            throw new \RuntimeException('IMAP command failed: ' . $command);
        }

        return [
            'raw' => $raw,
            'literals' => $this->lastLiterals,
        ];
    }

    private function readResponse(string $tag): string
    {
        $raw = '';

        while (is_resource($this->stream) && !feof($this->stream)) {
            $line = (string) fgets($this->stream);
            $raw .= $line;

            if (preg_match('/\{(\d+)\}\r?\n$/', $line, $matches)) {
                $literalLength = (int) $matches[1];
                $literal = '';

                while (strlen($literal) < $literalLength && is_resource($this->stream) && !feof($this->stream)) {
                    $literal .= (string) fread($this->stream, $literalLength - strlen($literal));
                }

                $this->lastLiterals[] = $literal;
                $raw .= $literal;
                continue;
            }

            if (preg_match('/^' . preg_quote($tag, '/') . '\s+/i', $line)) {
                break;
            }
        }

        return $raw;
    }

    private function uidsFromSearch(string $raw): array
    {
        if (!preg_match('/^\*\s+SEARCH\s*(.*)$/mi', $raw, $matches)) {
            return [];
        }

        $uids = array_filter(array_map('intval', preg_split('/\s+/', trim($matches[1])) ?: []));

        return array_values($uids);
    }

    private function messageFromFetch(int $uid, string $raw, array $literals): array
    {
        $headers = (string) ($literals[0] ?? $raw);
        $body = (string) ($literals[1] ?? '');
        $date = $this->headerValue($headers, 'Date');
        $formattedDate = $this->formatDate($date);

        return [
            'uid' => $uid,
            'from' => $this->decodeHeader($this->headerValue($headers, 'From')),
            'subject' => $this->decodeHeader($this->headerValue($headers, 'Subject')),
            'date' => $date,
            'date_display' => $formattedDate['date'],
            'time_display' => $formattedDate['time'],
            'preview' => $this->preview($body),
        ];
    }

    private function formatDate(string $date): array
    {
        if ($date === '') {
            return ['date' => '', 'time' => ''];
        }

        try {
            $dateTime = new \DateTimeImmutable($date);
            $dateTime = $dateTime->setTimezone(new \DateTimeZone((string) config('app.timezone', 'America/Guadeloupe')));

            return [
                'date' => $dateTime->format('d-m-Y'),
                'time' => $dateTime->format('H:i'),
            ];
        } catch (\Throwable) {
            return ['date' => $date, 'time' => ''];
        }
    }

    private function headerValue(string $headers, string $name): string
    {
        if (!preg_match('/^' . preg_quote($name, '/') . ':\s*(.+(?:\r?\n[ \t].+)*)/mi', $headers, $matches)) {
            return '';
        }

        return trim(preg_replace('/\r?\n[ \t]+/', ' ', $matches[1]) ?? '');
    }

    private function decodeHeader(string $value): string
    {
        if ($value === '') {
            return '';
        }

        $decoded = iconv_mime_decode($value, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8');

        return is_string($decoded) && $decoded !== '' ? $decoded : $value;
    }

    private function preview(string $body): string
    {
        $body = $this->messageText($body);
        $body = trim(preg_replace('/\s+/', ' ', $body) ?? '');

        return mb_substr($body, 0, 220);
    }

    private function messageText(string $body): string
    {
        $body = str_replace(["\r\n", "\r"], "\n", $body);
        $plainParts = [];
        $htmlParts = [];

        if (preg_match('/^--([^\s-][^\n]*)/m', $body, $matches)) {
            $boundary = trim($matches[1]);
            $parts = preg_split('/^--' . preg_quote($boundary, '/') . '(?:--)?\s*$/m', $body) ?: [];

            foreach ($parts as $part) {
                [$headers, $content] = $this->splitPart($part);

                if (trim($content) === '') {
                    continue;
                }

                $decoded = $this->decodePartContent($content, $headers);
                $contentType = strtolower($this->partHeaderValue($headers, 'Content-Type'));

                if (str_contains($contentType, 'text/plain')) {
                    $plainParts[] = $decoded;
                } elseif (str_contains($contentType, 'text/html')) {
                    $htmlParts[] = html_entity_decode(strip_tags($decoded), ENT_QUOTES, 'UTF-8');
                }
            }
        }

        if ($plainParts !== []) {
            return trim(implode("\n", $plainParts));
        }

        if ($htmlParts !== []) {
            return trim(implode("\n", $htmlParts));
        }

        [, $content] = $this->splitPart($body);

        return trim(html_entity_decode(strip_tags(quoted_printable_decode($content)), ENT_QUOTES, 'UTF-8'));
    }

    private function splitPart(string $part): array
    {
        $part = trim($part);

        if (str_contains($part, "\n\n")) {
            return explode("\n\n", $part, 2);
        }

        return ['', $part];
    }

    private function decodePartContent(string $content, string $headers): string
    {
        $encoding = strtolower($this->partHeaderValue($headers, 'Content-Transfer-Encoding'));
        $content = trim($content);

        if ($encoding === 'base64') {
            $decoded = base64_decode(preg_replace('/\s+/', '', $content) ?? '', true);

            return is_string($decoded) ? $decoded : $content;
        }

        if ($encoding === 'quoted-printable') {
            return quoted_printable_decode($content);
        }

        return $content;
    }

    private function partHeaderValue(string $headers, string $name): string
    {
        if (!preg_match('/^' . preg_quote($name, '/') . ':\s*(.+(?:\n[ \t].+)*)/mi', $headers, $matches)) {
            return '';
        }

        return trim(preg_replace('/\n[ \t]+/', ' ', $matches[1]) ?? '');
    }

    private function quote(string $value): string
    {
        return '"' . addcslashes($value, "\\\"") . '"';
    }

    private function close(): void
    {
        if (is_resource($this->stream)) {
            fclose($this->stream);
        }

        $this->stream = null;
    }
}
