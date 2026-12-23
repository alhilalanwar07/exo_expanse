<?php

namespace App\Domain\Invitations\Wedding\Data;

use Carbon\CarbonInterface;

final readonly class EventData
{
    public function __construct(
        public ?CarbonInterface $date,
        public string $time,
        public ?string $venue,
        public ?string $address,
        public ?string $mapsUrl,
    ) {}

    public function dayName(): ?string
    {
        return $this->date?->locale('id')->isoFormat('dddd');
    }

    public function monthYear(): ?string
    {
        return $this->date?->locale('id')->isoFormat('MMMM Y');
    }

    public function longDate(): ?string
    {
        return $this->date?->locale('id')->isoFormat('D MMMM Y');
    }
}
