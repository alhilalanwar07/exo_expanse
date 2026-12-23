<?php

namespace App\Domain\Invitations\Wedding\Data;

/**
 * An event is null when it is switched off in the Builder or has not been filled in.
 */
final readonly class EventsData
{
    public function __construct(
        public ?EventData $akad,
        public ?EventData $resepsi,
        public ?EventData $unduhMantu,
        public ?string $streamingUrl,
    ) {}
}
