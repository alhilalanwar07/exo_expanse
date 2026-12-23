<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class QuoteData
{
    public function __construct(
        public string $title,
        public string $verse,
        public string $reference,
        public ?string $photoUrl,
        public ?string $arabic = null,
    ) {}
}
