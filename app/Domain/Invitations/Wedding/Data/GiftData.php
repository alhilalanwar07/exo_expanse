<?php

namespace App\Domain\Invitations\Wedding\Data;

final readonly class GiftData
{
    /**
     * @param  string  $address  Empty when the couple does not want physical gifts
     * @param  list<BankAccountData>  $accounts
     */
    public function __construct(
        public bool $enabled,
        public string $recipient,
        public string $address,
        public array $accounts,
    ) {}
}
