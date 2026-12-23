<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class PhotoboothData
{
    /**
     * @param  string|null  $framePath  Same-origin path of the couple's own frame, so the
     *                                  canvas stays exportable when APP_URL uses another host
     */
    public function __construct(
        public bool $enabled,
        public string $filename,
        public ?string $framePath,
    ) {}
}
