<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class CoverData
{
    public function __construct(
        public string $title,
        public string $subtitle,
        public ?string $photoUrl,
    ) {}
}
