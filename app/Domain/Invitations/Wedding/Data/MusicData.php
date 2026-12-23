<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class MusicData
{
    public string $mimeType;

    public function __construct(public string $url)
    {
        $extension = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));

        $this->mimeType = match ($extension) {
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'm4a', 'mp4' => 'audio/mp4',
            'aac' => 'audio/aac',
            'webm' => 'audio/webm',
            default => 'audio/mpeg',
        };
    }
}
