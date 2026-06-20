<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class TryOnService
{
    private const SPACE_URL = 'https://yisol-idm-vton.hf.space';
    private const MAX_POLL_SECONDS = 120;

    public function generate(
        string $userImageBase64,
        string $userImageMime,
        string $productImageBase64,
        string $productImageMime,
        string $productName,
        ?string $productCategory = null
    ): array {
        $token = config('services.huggingface.token');

        if (empty($token)) {
            throw new RuntimeException(
                'HUGGINGFACE_TOKEN is not configured. Add it to .env. ' .
                'Get a free token at https://huggingface.co/settings/tokens'
            );
        }

        $personFile  = $this->uploadFile($userImageBase64,    $userImageMime,    'person.jpg',  $token);
        $garmentFile = $this->uploadFile($productImageBase64, $productImageMime, 'garment.jpg', $token);

        $description = $productCategory
            ? "{$productName} ({$productCategory})"
            : $productName;

        $payload = [
            'data' => [
                [
                    'background' => $personFile,
                    'layers'     => [],
                    'composite'  => $personFile,
                ],
                $garmentFile,
                $description,
                true,
                true,
                30,
                42,
            ],
        ];

        $response = Http::withHeaders([
                'Authorization' => "Bearer {$token}",
                'Content-Type'  => 'application/json',
            ])
            ->timeout(30)
            ->post(self::SPACE_URL . '/call/tryon', $payload);

        if (!$response->successful()) {
            $this->throwSpaceError($response->status(), $response->body());
        }

        $eventId = $response->json('event_id');

        if (empty($eventId)) {
            throw new RuntimeException('AI service did not start the job. Please try Quick Preview instead.');
        }

        return $this->pollResult($eventId, $token);
    }

    private function uploadFile(string $base64, string $mime, string $filename, string $token): array
    {
        $bytes = base64_decode($base64);
        if ($bytes === false || $bytes === '') {
            throw new RuntimeException('Could not read uploaded image data.');
        }

        $uploadId = bin2hex(random_bytes(8));

        $response = Http::withHeaders(['Authorization' => "Bearer {$token}"])
            ->attach('files', $bytes, $filename, ['Content-Type' => $mime])
            ->timeout(45)
            ->post(self::SPACE_URL . '/upload?upload_id=' . $uploadId);

        if (!$response->successful()) {
            $this->throwSpaceError($response->status(), $response->body());
        }

        $paths = $response->json();
        $path  = is_array($paths) ? ($paths[0] ?? null) : null;

        if (!$path) {
            throw new RuntimeException('AI service did not accept the image upload.');
        }

        return [
            'path'      => $path,
            'url'       => self::SPACE_URL . '/file=' . $path,
            'orig_name' => $filename,
            'size'      => strlen($bytes),
            'mime_type' => $mime,
            'meta'      => ['_type' => 'gradio.FileData'],
        ];
    }

    private function pollResult(string $eventId, string $token): array
    {
        $url   = self::SPACE_URL . '/call/tryon/' . $eventId;
        $start = time();

        while ((time() - $start) < self::MAX_POLL_SECONDS) {
            $response = Http::withHeaders([
                    'Authorization' => "Bearer {$token}",
                    'Accept'        => 'text/event-stream',
                ])
                ->timeout(self::MAX_POLL_SECONDS)
                ->get($url);

            if (!$response->successful()) {
                sleep(2);
                continue;
            }

            foreach ($this->parseSse($response->body()) as $event) {
                if ($event['event'] === 'complete') {
                    $imageRef = $this->extractImageRef($event['data']);
                    if ($imageRef) {
                        return $this->fetchResultImage($imageRef, $token);
                    }
                }
                if ($event['event'] === 'error') {
                    Log::error('HF Space try-on error', ['data' => $event['data']]);
                    throw new RuntimeException('AI service had an error. Try Quick Preview for instant results.');
                }
            }

            sleep(2);
        }

        throw new RuntimeException(
            'AI try-on is taking too long (server is busy). ' .
            'Use Quick Preview for instant results, or try again in a few minutes.'
        );
    }

    private function parseSse(string $body): array
    {
        $events     = [];
        $current    = ['event' => 'message', 'data' => ''];
        $hasContent = false;

        foreach (preg_split("/\r\n|\r|\n/", $body) as $line) {
            if ($line === '') {
                if ($hasContent) {
                    $events[]   = $current;
                    $current    = ['event' => 'message', 'data' => ''];
                    $hasContent = false;
                }
                continue;
            }

            if (str_starts_with($line, 'event:')) {
                $current['event'] = trim(substr($line, 6));
                $hasContent = true;
            } elseif (str_starts_with($line, 'data:')) {
                $current['data'] .= ($current['data'] === '' ? '' : "\n") . trim(substr($line, 5));
                $hasContent = true;
            }
        }

        if ($hasContent) {
            $events[] = $current;
        }

        return $events;
    }

    private function extractImageRef(string $jsonData): ?string
    {
        $decoded = json_decode($jsonData, true);
        if (!is_array($decoded)) return null;

        $first = $decoded[0] ?? null;

        if (is_string($first) && $first !== '') return $first;
        if (is_array($first)) return $first['url'] ?? $first['path'] ?? null;

        return null;
    }

    private function fetchResultImage(string $ref, string $token): array
    {
        $url = str_starts_with($ref, 'http')
            ? $ref
            : self::SPACE_URL . '/file=' . ltrim($ref, '/');

        $response = Http::withHeaders(['Authorization' => "Bearer {$token}"])
            ->timeout(30)
            ->get($url);

        if (!$response->successful()) {
            throw new RuntimeException('Could not download the generated try-on image.');
        }

        $mime = trim(explode(';', $response->header('Content-Type') ?: 'image/png')[0]);

        return [
            'image' => base64_encode($response->body()),
            'mime'  => $mime ?: 'image/png',
        ];
    }

    private function throwSpaceError(int $status, string $body): void
    {
        Log::error('HF Space try-on failed', ['status' => $status, 'body' => $body]);

        $msg = match ($status) {
            401, 403 => 'Hugging Face token is invalid or missing. Check HUGGINGFACE_TOKEN in your .env.',
            404      => 'AI service is unavailable right now. Try Quick Preview instead.',
            429      => 'AI service is rate-limited right now. Wait a minute or use Quick Preview.',
            500, 502, 503, 504 => 'AI service is starting up (this can take 30-60 sec on first run). Please try again shortly.',
            default  => 'AI try-on failed. Please use Quick Preview or try again later.',
        };

        throw new RuntimeException($msg);
    }

    public function fetchRemoteImage(string $url): array
    {
        $response = Http::timeout(15)->get($url);

        if (!$response->successful()) {
            throw new RuntimeException("Could not fetch product image from: $url");
        }

        $mime = trim(explode(';', $response->header('Content-Type') ?: 'image/jpeg')[0]);

        return [
            'data' => base64_encode($response->body()),
            'mime' => $mime ?: 'image/jpeg',
        ];
    }
}
