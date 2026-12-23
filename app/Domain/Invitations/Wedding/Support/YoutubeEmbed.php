<?php

namespace App\Domain\Invitations\Wedding\Support;

final class YoutubeEmbed
{
    private const VIDEO_URL = '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,15})~';

    private const EMBED_PREFIXES = [
        'https://www.youtube.com/embed/',
        'https://www.youtube-nocookie.com/embed/',
    ];

    /**
     * Turn any common YouTube link into an embeddable URL. Anything else is rejected.
     */
    public static function url(?string $link): ?string
    {
        $link = trim((string) $link);

        if (preg_match(self::VIDEO_URL, $link, $match)) {
            return 'https://www.youtube.com/embed/'.$match[1].'?rel=0';
        }

        foreach (self::EMBED_PREFIXES as $prefix) {
            if (str_starts_with($link, $prefix)) {
                return $link;
            }
        }

        return null;
    }
}
