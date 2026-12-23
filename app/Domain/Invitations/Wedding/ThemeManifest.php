<?php

namespace App\Domain\Invitations\Wedding;

use App\Domain\Invitations\Wedding\Support\Palette;
use InvalidArgumentException;

/**
 * What a theme brings along besides its Blade view: assets and demo content. Defined per theme
 * in config/wedding-themes.php, or by CustomTheme for a theme made in the Theme Builder.
 */
final readonly class ThemeManifest
{
    /** Sections in the dark colors, unless a theme lists its own. The cover is always dark. */
    private const DEEP_SECTIONS = ['countdown', 'gift'];

    /** @param  array<string, mixed>  $config */
    public function __construct(public string $slug, private array $config) {}

    public static function for(string $slug): self
    {
        return new self($slug, config('wedding-themes.'.$slug)
            ?? throw new InvalidArgumentException("Tema [{$slug}] belum terdaftar di config/wedding-themes.php."));
    }

    public function asset(string $path): string
    {
        return asset($this->path($path));
    }

    public function assetFile(string $path): string
    {
        return public_path($this->path($path));
    }

    /**
     * Opening greeting of the couple section, or null for themes of no particular tradition.
     */
    public function greeting(): ?string
    {
        return $this->config['greeting'] ?? null;
    }

    /**
     * Words of the theme's own tradition, for text that the couple left as it was. The roles are
     * listed in config/wedding-themes.php.
     */
    public function words(string $role): ?string
    {
        return $this->config['words'][$role] ?? null;
    }

    /**
     * The Arabic text of Ar-Rum 21, for themes that show it above the translation.
     */
    public function arabicVerse(): ?string
    {
        return $this->config['arabic_verse'] ?? null;
    }

    public function isDeep(string $section): bool
    {
        return in_array($section, $this->config['deep_sections'] ?? self::DEEP_SECTIONS, true);
    }

    /**
     * Whether the theme leaves this section out, whatever the couple filled in.
     */
    public function hides(string $section): bool
    {
        return in_array($section, $this->config['hidden_sections'] ?? [], true);
    }

    /**
     * Whether "Warna Utama" from the Builder repaints this theme's headings and buttons.
     */
    public function usesChosenPrimary(): bool
    {
        return $this->config['chosen_primary'] ?? false;
    }

    public function musicUrl(): ?string
    {
        return $this->optionalAsset($this->config['music'] ?? null);
    }

    /**
     * Photo shown only in the demo, never on a customer's invitation.
     */
    public function demoPhoto(string $slot): ?string
    {
        return $this->optionalAsset($this->config['demo'][$slot] ?? null);
    }

    /** @return list<string> Paths relative to the theme's asset folder */
    public function demoGallery(): array
    {
        return $this->config['demo']['gallery'] ?? [];
    }

    /** @return list<string> */
    public function demoStoryPhotos(): array
    {
        return array_map($this->asset(...), $this->config['demo']['stories'] ?? []);
    }

    /** @return array<string, string> Role => hex color; see the tokens in resources/css/themes/core.css */
    public function colors(): array
    {
        return $this->config['colors'] ?? [];
    }

    /**
     * Whether the "deep" sections are pale after all, as in an all-white theme.
     */
    public function hasPaleDeepSections(): bool
    {
        return ! Palette::isReadable('#FFFFFF', $this->colors()['deep'] ?? '#000000');
    }

    /** @return array<string, string> Role (heading, body, script) => CSS font-family */
    public function fonts(): array
    {
        return $this->config['fonts'] ?? [];
    }

    public function fontsUrl(): ?string
    {
        return $this->config['fonts_url'] ?? null;
    }

    /** @return array<string, string> Name => URL of a single-color shape, painted through a CSS mask */
    public function ornaments(): array
    {
        return array_map($this->asset(...), $this->config['ornaments'] ?? []);
    }

    /** @return array<string, string> Name => value of CSS variables that only this theme uses */
    public function tokens(): array
    {
        return $this->config['tokens'] ?? [];
    }

    /** @return array<string, string> Position (tl, tr, bl, br, left, right) => URL of an uploaded picture */
    public function frameImages(): array
    {
        return $this->config['frame_images'] ?? [];
    }

    public function customCss(): ?string
    {
        return $this->config['custom_css'] ?? null;
    }

    /**
     * The first logo whose key occurs in the bank name, so list specific names first.
     */
    public function bankLogo(string $bankName): ?string
    {
        foreach ($this->config['bank_logos'] ?? [] as $needle => $path) {
            if (str_contains(strtolower($bankName), $needle)) {
                return $this->asset($path);
            }
        }

        return null;
    }

    /**
     * Picture for the theme catalog, as stored in themes.thumbnail_url. A theme gets the
     * file when its design is released; until then the catalog keeps the current one.
     */
    public function thumbnailUrl(): ?string
    {
        return is_file($this->assetFile('thumbnail.webp')) ? '/'.$this->path('thumbnail.webp') : null;
    }

    private function optionalAsset(?string $path): ?string
    {
        return $path === null ? null : $this->asset($path);
    }

    private function path(string $path): string
    {
        return 'themes/'.$this->slug.'/assets/'.$path;
    }
}
