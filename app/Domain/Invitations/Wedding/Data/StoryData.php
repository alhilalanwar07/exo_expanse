<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class StoryData
{
    public function __construct(
        public string $date,
        public string $title,
        public string $description,
        public ?string $photoUrl,
    ) {}
}
