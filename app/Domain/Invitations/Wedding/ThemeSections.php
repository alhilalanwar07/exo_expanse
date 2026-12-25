<?php

namespace App\Domain\Invitations\Wedding;

/**
 * The parts of an invitation as the Theme Builder lists them. Their order is the same in every
 * theme and set by <x-themes.wedding.invitation>; a theme made by an admin can leave out the
 * optional ones and bring its own words.
 */
final class ThemeSections
{
    /** "hides" is the id of the section on the page, for the parts a theme can leave out */
    private const DEFINITIONS = [
        'cover' => [
            'label' => 'Sampul', 'icon' => '🏠', 'description' => 'Nama mempelai, nama tamu, dan tombol pembuka',
            'config' => ['title_text' => 'The Wedding Of', 'button_text' => 'Buka Undangan'],
        ],
        'opening' => ['label' => 'Pembuka', 'icon' => '💒', 'description' => 'Nama mempelai, tanggal, dan hashtag'],
        'quote' => [
            'label' => 'Kutipan', 'icon' => '📖', 'description' => 'Ayat suci atau kutipan', 'hides' => 'quote',
            'config' => [
                'quote_title' => 'QS. Ar-Rum 21',
                'quote_text' => 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda (kebesaran Allah) bagi kaum yang berpikir.',
            ],
        ],
        'couple' => ['label' => 'Mempelai', 'icon' => '👫', 'description' => 'Foto, nama lengkap, dan orang tua'],
        'countdown' => ['label' => 'Hitung mundur', 'icon' => '⏳', 'description' => 'Waktu tersisa dan simpan ke kalender', 'hides' => 'countdown'],
        'events' => ['label' => 'Waktu dan tempat', 'icon' => '📅', 'description' => 'Akad, resepsi, unduh mantu, peta, dan siaran langsung'],
        'gallery' => ['label' => 'Galeri', 'icon' => '🖼️', 'description' => 'Foto dan video', 'hides' => 'gallery'],
        'lovestory' => ['label' => 'Kisah kami', 'icon' => '❤️', 'description' => 'Perjalanan kedua mempelai', 'hides' => 'story'],
        'gift' => ['label' => 'Tanda kasih', 'icon' => '🎁', 'description' => 'Rekening dan alamat kirim hadiah', 'hides' => 'gift'],
        'rsvp' => ['label' => 'Kehadiran dan ucapan', 'icon' => '💬', 'description' => 'Konfirmasi kehadiran dan ucapan tamu', 'hides' => 'rsvp'],
        'closing' => ['label' => 'Penutup', 'icon' => '🙏', 'description' => 'Turut mengundang dan ucapan terima kasih'],
    ];

    /** @return array{label: string, icon: string, description: string, optional: bool} */
    public static function describe(string $id): array
    {
        $definition = self::DEFINITIONS[$id];

        return [
            'label' => $definition['label'],
            'icon' => $definition['icon'],
            'description' => $definition['description'],
            'optional' => isset($definition['hides']),
        ];
    }

    /**
     * What a theme saved, completed with the defaults and in the order of the page. Parts that
     * no longer exist on their own, such as the separate map, are dropped.
     *
     * @param  list<array<string, mixed>>  $saved
     * @return array<string, array{id: string, enabled: bool, config: array<string, string>}>
     */
    public static function merge(array $saved): array
    {
        $saved = array_column($saved, null, 'id');
        $sections = [];

        foreach (self::DEFINITIONS as $id => $definition) {
            $defaults = $definition['config'] ?? [];
            $config = array_filter(array_intersect_key($saved[$id]['config'] ?? [], $defaults), filled(...));

            $sections[$id] = [
                'id' => $id,
                'enabled' => ! isset($definition['hides']) || (bool) ($saved[$id]['enabled'] ?? true),
                'config' => [...$defaults, ...$config],
            ];
        }

        return $sections;
    }

    /**
     * @param  array<string, array{enabled: bool}>  $sections
     * @return list<string> Ids of the sections on the page
     */
    public static function hidden(array $sections): array
    {
        $disabled = array_filter($sections, fn (array $section) => ! $section['enabled']);

        return array_values(array_column(array_intersect_key(self::DEFINITIONS, $disabled), 'hides'));
    }
}
