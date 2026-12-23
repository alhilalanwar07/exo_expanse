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

    public function nicknames(): string
    {
        return $this->first()->nickname.' & '.$this->second()->nickname;
    }
}
