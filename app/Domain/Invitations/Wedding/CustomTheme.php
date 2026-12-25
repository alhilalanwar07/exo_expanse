<?php

namespace App\Domain\Invitations\Wedding;

use App\Domain\Invitations\Definitions\WeddingTypeDefinition;
use App\Domain\Invitations\Wedding\Support\CustomPalette;
use App\Models\Theme;
use App\Services\ThemeBuilderService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * A theme an admin made in the Theme Builder: the invitation every theme shares, painted with
 * the settings in its row of the themes table. Nothing about it is stored in a file.
 */
final class CustomTheme
{
    /** Name of its view, stylesheet and folder of demo photos */
    public const SLUG = 'generic';

    /** What a new theme starts with, and what stands in for a setting that is missing or invalid */
    public const DEFAULTS = [
        'primary_color' => '#C9A227',
        'secondary_color' => '#1A1A1A',
        'accent_color' => '#E8D5A3',
        'text_color' => '#4A4A4A',
        'heading_color' => '#1A1A1A',
        'background_color' => '#FDF8F0',
        'heading_font' => 'Playfair Display',
        'body_font' => 'Inter',
        'accent_font' => 'Great Vibes',
        'container_max_width' => 480,
        'heading_size' => 40,
        'border_radius' => '16px',
        'overlay_opacity' => 60,
        'button_style' => 'rounded',
        'custom_css' => '',
    ];

    /** Where a picture of the frame can be, as the Theme Builder names it */
    public const FRAME_POSITIONS = [
        'tl' => 'Kiri atas', 'tr' => 'Kanan atas', 'bl' => 'Kiri bawah',
        'br' => 'Kanan bawah', 'left' => 'Sisi kiri', 'right' => 'Sisi kanan',
    ];

    private const BUTTON_RADIUS = ['rounded' => '0.75rem', 'pill' => '999px', 'square' => '0px', 'boxy' => '0.25rem'];

    private const DEMO = [
        'groom' => 'foto/groom.webp',
        'bride' => 'foto/bride.webp',
        'cover' => 'foto/cover.webp',
        'quote' => 'foto/galeri-1.webp',
        'closing' => 'foto/closing.webp',
        'gallery' => ['foto/galeri-1.webp', 'foto/galeri-2.webp', 'foto/galeri-3.webp', 'foto/galeri-4.webp'],
        'stories' => ['foto/galeri-4.webp', 'foto/galeri-2.webp', 'foto/closing.webp'],
    ];

    /**
     * The settings a theme is painted with, as plain values that Livewire can carry along.
     *
     * @return array<string, mixed>
     */
    public static function settings(?Theme $theme): array
    {
        return $theme?->only([...array_keys(self::DEFAULTS), 'sections_config']) ?? [];
    }

    /** @param  array<string, mixed>  $settings */
    public static function manifest(array $settings): ThemeManifest
    {
        $saved = $settings['sections_config'] ?? [];
        $sections = ThemeSections::merge($saved['sections'] ?? []);
        $frame = self::frameImages($saved['frame'] ?? []);
        $style = [...self::DEFAULTS, ...array_filter(array_intersect_key($settings, self::DEFAULTS), filled(...))];

        return new ThemeManifest(self::SLUG, [
            'colors' => CustomPalette::from(self::colors($style)),
            'fonts' => self::fonts($style),
            'fonts_url' => self::fontsUrl($style),
            'ornaments' => array_filter([
                'corner' => $frame === [] ? 'ornamen/sudut.svg' : null,
                'title' => 'ornamen/hiasan.svg',
            ]),
            'frame_images' => $frame,
            'tokens' => self::tokens($style),
            'custom_css' => self::customCss($style['custom_css']),
            'words' => [
                'cover' => $sections['cover']['config']['title_text'],
                'open' => $sections['cover']['config']['button_text'],
                'verse' => $sections['quote']['config']['quote_text'],
                'verse_reference' => $sections['quote']['config']['quote_title'],
            ],
            'hidden_sections' => ThemeSections::hidden($sections),
            'chosen_primary' => true,
            'demo' => self::DEMO,
        ]);
    }

    /**
     * @param  array<string, mixed>  $style
     * @return array<string, string>
     */
    private static function colors(array $style): array
    {
        $colors = [];

        foreach (['primary', 'secondary', 'accent', 'text', 'heading', 'background'] as $role) {
            $colors[$role] = WeddingTypeDefinition::normalizeHexColor((string) $style[$role.'_color'])
                ?: self::DEFAULTS[$role.'_color'];
        }

        return $colors;
    }

    /**
     * @param  array<string, mixed>  $style
     * @return array<string, string>
     */
    private static function fonts(array $style): array
    {
        return [
            'heading' => self::fontFamily($style['heading_font'], 'serif'),
            'body' => self::fontFamily($style['body_font'], 'sans-serif'),
            'script' => self::fontFamily($style['accent_font'], 'cursive'),
        ];
    }

    private static function fontFamily(string $font, string $fallback): string
    {
        return "'".self::fontName($font)."', ".(ThemeBuilderService::getAvailableFonts()[$font] ?? $fallback);
    }

    /** @param  array<string, mixed>  $style */
    private static function fontsUrl(array $style): string
    {
        $families = collect([$style['heading_font'], $style['body_font'], $style['accent_font']])
            ->unique()
            ->map(fn (string $font) => 'family='.str_replace(' ', '+', self::fontName($font)).':wght@400;500;600;700')
            ->implode('&');

        return "https://fonts.googleapis.com/css2?{$families}&display=swap";
    }

    /** Only what a font name can consist of, because it ends up in a stylesheet. */
    private static function fontName(string $font): string
    {
        return trim(preg_replace('/[^\pL\pN \-]/u', '', $font));
    }

    /**
     * @param  array<string, mixed>  $style
     * @return array<string, string>
     */
    private static function tokens(array $style): array
    {
        $radius = (string) $style['border_radius'];

        return [
            'radius' => preg_match('/^\d+(\.\d+)?(px|rem|em)$/', $radius) ? $radius : self::DEFAULTS['border_radius'],
            'button-radius' => self::BUTTON_RADIUS[$style['button_style']] ?? self::BUTTON_RADIUS['rounded'],
            'column' => (int) $style['container_max_width'].'px',
            'heading-size' => (int) $style['heading_size'].'px',
            'cover-shade' => min(100, max(0, (int) $style['overlay_opacity'])).'%',
        ];
    }

    private static function customCss(string $css): ?string
    {
        if (trim($css) === '' || ! ThemeBuilderService::validateCustomCss($css)) {
            return null;
        }

        // Keeps the stylesheet from closing its own <style> element; to CSS both mean the same
        return str_replace('</', '<\/', $css);
    }

    /**
     * @param  array<string, string|null>  $frame
     * @return array<string, string> Position => URL, without images whose upload is gone
     */
    private static function frameImages(array $frame): array
    {
        return collect($frame)
            ->only(array_keys(self::FRAME_POSITIONS))
            ->filter(fn (?string $path) => filled($path) && self::imageExists($path))
            ->map(self::imageUrl(...))
            ->all();
    }

    /** An upload is served by the app itself, a picture that ships with it by the web server. */
    public static function imageUrl(string $path): string
    {
        return str_starts_with($path, '/storage/') ? img_url(Str::after($path, '/storage/')) : asset($path);
    }

    private static function imageExists(string $path): bool
    {
        return str_starts_with($path, '/storage/')
            ? Storage::disk('public')->exists(Str::after($path, '/storage/'))
            : is_file(public_path($path));
    }
}
