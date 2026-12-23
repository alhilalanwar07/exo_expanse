<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class CountdownData
{
    public function __construct(
        public bool $enabled,
        public int $timestamp,
        public string $calendarUrl,
    ) {}
}
