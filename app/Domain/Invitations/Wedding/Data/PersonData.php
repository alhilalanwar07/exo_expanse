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

    /**
     * The line above the parents' names. Falls back to one that does not guess the birth order.
     */
    public function lineage(): string
    {
        return $this->childOrder !== '' ? $this->childOrder : ($this->isBride ? 'Putri dari' : 'Putra dari');
    }
}
