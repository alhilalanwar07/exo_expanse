<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class GalleryPhotoData
{
    private const WIDE_FROM = 1.2;

    private const WIDEST = 2.4;

    public function __construct(public string $url, private ?float $ratio = null) {}

    /**
     * Wide photos span the full row of the collage.
     */
    public function isWide(): bool
    {
        return $this->ratio !== null && $this->ratio >= self::WIDE_FROM;
    }

    public function displayRatio(): ?float
    {
        return $this->ratio === null ? null : max(self::WIDE_FROM, min(self::WIDEST, $this->ratio));
    }
}
