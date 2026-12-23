<?php

namespace App\Domain\Invitations\Wedding\Data;

use App\Domain\Invitations\Wedding\Support\BankBrand;

final readonly class BankAccountData
{
    public function __construct(
        public ?string $bank,
        public string $number,
        public string $holder,
        public ?string $logoUrl,
    ) {}

    public function brand(): BankBrand
    {
        return BankBrand::fromName($this->bank);
    }

    public function plainNumber(): string
    {
        return preg_replace('/\s+/', '', $this->number);
    }

    /**
     * "1234567890" => "1234 5678 90"
     */
    public function groupedNumber(): string
    {
        return trim(chunk_split($this->plainNumber(), 4, ' '));
    }
}
