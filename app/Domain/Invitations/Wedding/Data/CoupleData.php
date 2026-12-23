<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class CoupleData
{
    public function __construct(
        public PersonData $groom,
        public PersonData $bride,
        public bool $brideFirst,
    ) {}

    public function first(): PersonData
    {
        return $this->brideFirst ? $this->bride : $this->groom;
    }

    public function second(): PersonData
    {
        return $this->brideFirst ? $this->groom : $this->bride;
    }

    /** @return list<PersonData> In display order, without those whose parents are not filled in */
    public function withParents(): array
    {
        return array_values(array_filter(
            [$this->first(), $this->second()],
            fn (PersonData $person): bool => $person->parents !== '',
        ));
    }

    public function initials(): string
    {
        return mb_substr($this->first()->nickname, 0, 1).'&'.mb_substr($this->second()->nickname, 0, 1);
    }

    public function nicknames(): string
    {
        return $this->first()->nickname.' & '.$this->second()->nickname;
    }
}
