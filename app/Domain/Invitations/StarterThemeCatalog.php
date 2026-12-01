<?php

namespace App\Domain\Invitations;

use App\Enums\InvitationType;
use App\Models\Theme;
use Illuminate\Support\Facades\Schema;

class StarterThemeCatalog
{
    /**
     * Definitions for built-in non-wedding starter themes.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function definitions(): array
    {
        return [
            [
                'name' => 'Aqiqah Serenity',
                'slug' => 'aqiqah-serenity',
                'invitation_type' => InvitationType::AQIQAH->value,
                'view_file' => 'themes.aqiqah-serenity',
                'thumbnail_url' => '/themes/aqiqah-serenity/thumbnail.svg',
                'is_active' => true,
                'is_premium' => false,
                'category' => 'Islamic',
                'description' => 'Tema aqiqah lembut bernuansa Sage Cream & Warm Gold (adaptif aksen putra/putri) dengan ornamen islami halus, profil kelahiran bayi, doa aqiqah, 1–2 sesi acara, galeri lightbox, tanda kasih digital, dan RSVP.',
                'primary_color' => '#5C7C6B',
                'secondary_color' => '#3B5447',
                'accent_color' => '#C9A25B',
                'text_color' => '#2F3A34',
                'heading_color' => '#2F473A',
                'background_color' => '#FAF7F0',
                'heading_font' => 'Cormorant Garamond',
                'body_font' => 'Plus Jakarta Sans',
                'accent_font' => 'Amiri',
                'container_max_width' => 460,
                'heading_size' => 38,
                'border_radius' => '20px',
                'button_style' => 'rounded',
                'overlay_opacity' => 35,
            ],
            [
                'name' => 'Khitan Royal Emerald',
                'slug' => 'khitan-royal-emerald',
                'invitation_type' => InvitationType::KHITAN->value,
                'view_file' => 'themes.khitan-royal-emerald',
                'thumbnail_url' => '/themes/khitan-royal-emerald/thumbnail.svg',
                'is_active' => true,
                'is_premium' => false,
                'category' => 'Islamic',
                'description' => 'Tema walimatul khitan elegan bernuansa Royal Emerald & Champagne Gold dengan ornamen geometris islami, profil jagoan khitan, doa anak sholeh, 1–2 sesi acara, countdown, peta, amplop digital, dan RSVP.',
                'primary_color' => '#0F5132',
                'secondary_color' => '#093421',
                'accent_color' => '#D4AF37',
                'text_color' => '#1F2D27',
                'heading_color' => '#0F5132',
                'background_color' => '#F5F7F4',
                'heading_font' => 'Cinzel',
                'body_font' => 'DM Sans',
                'accent_font' => 'Amiri',
                'container_max_width' => 460,
                'heading_size' => 36,
                'border_radius' => '18px',
                'button_style' => 'rounded',
                'overlay_opacity' => 45,
            ],
            [
                'name' => 'Birthday Lumière',
                'slug' => 'birthday-lumiere',
                'invitation_type' => InvitationType::BIRTHDAY->value,
                'view_file' => 'themes.birthday-lumiere',
                'thumbnail_url' => '/themes/birthday-lumiere/thumbnail.svg',
                'is_active' => true,
                'is_premium' => false,
                'category' => 'Modern',
                'description' => 'Tema ulang tahun adaptif 2 suasana — Elegant (Champagne & Rose Gold untuk Sweet 17 / Dewasa) dan Playful (Warm Coral & Buttercream untuk Anak) dengan kartu usia, dress code, 1–2 sesi acara, galeri, kado digital, dan RSVP.',
                'primary_color' => '#B8863B',
                'secondary_color' => '#2B211E',
                'accent_color' => '#BE5A6A',
                'text_color' => '#3C302B',
                'heading_color' => '#261E1B',
                'background_color' => '#FBF8F3',
                'heading_font' => 'Cormorant Garamond',
                'body_font' => 'Plus Jakarta Sans',
                'accent_font' => 'Cormorant Garamond',
                'container_max_width' => 460,
                'heading_size' => 38,
                'border_radius' => '20px',
                'button_style' => 'rounded',
                'overlay_opacity' => 30,
            ],
            [
                'name' => 'Graduation Prestige',
                'slug' => 'graduation-prestige',
                'invitation_type' => InvitationType::GRADUATION->value,
                'view_file' => 'themes.graduation-prestige',
                'thumbnail_url' => '/themes/graduation-prestige/thumbnail.svg',
                'is_active' => true,
                'is_premium' => false,
                'category' => 'Academic',
                'description' => 'Tema wisuda & syukuran kelulusan bernuansa Oxford Academic Navy, Warm Ivory Parchment & Antique Gold dengan profil wisudawan lengkap (gelar, universitas, fakultas, jurusan, predikat Cum Laude), 1–2 sesi acara, dress code, galeri toga, tanda kasih digital, dan RSVP.',
                'primary_color' => '#16263B',
                'secondary_color' => '#0D1928',
                'accent_color' => '#C59B43',
                'text_color' => '#253142',
                'heading_color' => '#16263B',
                'background_color' => '#FBF9F4',
                'heading_font' => 'Cinzel',
                'body_font' => 'Plus Jakarta Sans',
                'accent_font' => 'Cormorant Garamond',
                'container_max_width' => 460,
                'heading_size' => 36,
                'border_radius' => '20px',
                'button_style' => 'rounded',
                'overlay_opacity' => 40,
            ],
        ];
    }

    /**
     * Idempotently sync all starter themes into the themes table.
     *
     * @return array<int, Theme>
     */
    public static function sync(): array
    {
        $existingColumns = Schema::getColumnListing('themes');
        $synced = [];

        foreach (self::definitions() as $definition) {
            $payload = $existingColumns !== []
                ? array_intersect_key($definition, array_flip($existingColumns))
                : $definition;

            $synced[] = Theme::updateOrCreate(
                ['slug' => $definition['slug']],
                $payload
            );
        }

        return $synced;
    }
}
