<?php

namespace App\Domain\Invitations\Wedding\Support;

use Illuminate\Support\Facades\Cache;

final class ImageRatio
{
    /**
     * Width divided by height, or null when the file is missing or not an image.
     */
    public static function of(string $absolutePath): ?float
    {
        if (! is_file($absolutePath)) {
            return null;
        }

        return Cache::rememberForever(
            'img-ratio:'.md5($absolutePath.'|'.filemtime($absolutePath)),
            function () use ($absolutePath): ?float {
                $size = @getimagesize($absolutePath);

                return ($size && $size[1] > 0) ? round($size[0] / $size[1], 4) : null;
            }
        );
    }
}
