<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class PersonData
{
    public function __construct(
        public bool $isBride,
        public string $nickname,
        public string $fullName,
        public string $parents,
        public string $childOrder,
        public ?string $photoUrl,
        public string $instagram,
    ) {}
}
