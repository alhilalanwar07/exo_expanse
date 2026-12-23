<?php

namespace App\Domain\Invitations\Wedding\Support;

/**
 * Wordmark badge in the bank's own colors, for banks and e-wallets without an image logo.
 */
final readonly class BankBrand
{
    /** Needle in the bank name => [label, background, foreground, accent] */
    private const BRANDS = [
        'bca' => ['BCA', '#0060AF', '#FFFFFF', '#FFFFFF'],
        'bni' => ['BNI', '#00677F', '#FFFFFF', '#F15A23'],
        'bri' => ['BRI', '#00529C', '#FFFFFF', '#F37021'],
        'mandiri' => ['mandiri', '#003D79', '#FFFFFF', '#FFB700'],
        'bsi' => ['BSI', '#00A39D', '#FFFFFF', '#F8AD3C'],
        'syariah indonesia' => ['BSI', '#00A39D', '#FFFFFF', '#F8AD3C'],
        'btn' => ['BTN', '#0057A8', '#FFFFFF', '#F7B500'],
        'cimb' => ['CIMB Niaga', '#7A0016', '#FFFFFF', '#FFFFFF'],
        'permata' => ['PermataBank', '#00843D', '#FFFFFF', '#C8102E'],
        'danamon' => ['Danamon', '#003F87', '#FFFFFF', '#F7A21B'],
        'jago' => ['Jago', '#FDB813', '#1C1C1C', '#1C1C1C'],
        'seabank' => ['SeaBank', '#EE4D2D', '#FFFFFF', '#FFFFFF'],
        'dana' => ['DANA', '#108EE9', '#FFFFFF', '#FFFFFF'],
        'gopay' => ['gopay', '#00AED6', '#FFFFFF', '#FFFFFF'],
        'ovo' => ['OVO', '#4C3494', '#FFFFFF', '#FFFFFF'],
        'shopeepay' => ['ShopeePay', '#EE4D2D', '#FFFFFF', '#FFFFFF'],
    ];

    private function __construct(
        public string $label,
        public string $background,
        public string $foreground,
        public string $accent,
    ) {}

    public static function fromName(?string $bankName): self
    {
        $name = trim((string) $bankName);

        foreach (self::BRANDS as $needle => $brand) {
            if (preg_match('/\b'.preg_quote($needle, '/').'\b/i', $name)) {
                return new self(...$brand);
            }
        }

        return new self($name !== '' ? $name : 'BANK', '#645345', '#FFFFFF', '#AC873C');
    }
}
