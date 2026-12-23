<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class CountdownData
{
    public function __construct(
        public bool $enabled,
        public int $timestamp,
        public string $calendarUrl,
        private bool $hasDate,
    ) {}

    /**
     * Without a date there is nothing to count down to; the timestamp is then a placeholder.
     */
    public function isVisible(): bool
    {
        return $this->enabled && $this->hasDate;
    }
}
