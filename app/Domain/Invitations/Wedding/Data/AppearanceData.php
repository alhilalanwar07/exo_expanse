<?php

namespace App\Domain\Invitations\Wedding\Data;

use App\Domain\Invitations\Wedding\Support\Palette;

/**
 * Optional overrides from Builder > Pengaturan. Null means the theme's own look.
 */
final readonly class AppearanceData
{
    public function __construct(
        public ?string $textColor,
        public ?string $backgroundUrl,
        public ?string $primaryColor = null,
    ) {}

    /** @return array{r: string, g: string, b: string}|null */
    public function ornamentTint(): ?array
    {
        return $this->textColor === null ? null : Palette::duotone($this->textColor);
    }
}
