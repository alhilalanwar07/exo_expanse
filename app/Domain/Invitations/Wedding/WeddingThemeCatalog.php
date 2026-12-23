<?php

namespace App\Domain\Invitations\Wedding;

use App\Models\Theme;
use Illuminate\Support\Collection;

/**
 * Shows the current design of the wedding themes in the catalog. It only updates themes
 * that exist: whether a theme is offered, and under what name, stays up to the admin.
 */
final class WeddingThemeCatalog
{
    /** @return Collection<int, Theme> themes whose picture is not that of their current design */
    public static function outdated(): Collection
    {
        return Theme::whereIn('slug', array_keys(config('wedding-themes')))
            ->orderBy('name')
            ->get()
            ->filter(fn (Theme $theme) => ! in_array(self::picture($theme), [null, $theme->thumbnail_url], true))
            ->values();
    }

    /** @return Collection<int, Theme> the updated themes */
    public static function sync(): Collection
    {
        return self::outdated()->each(fn (Theme $theme) => $theme->update(['thumbnail_url' => self::picture($theme)]));
    }

    public static function picture(Theme $theme): ?string
    {
        return ThemeManifest::for($theme->slug)->thumbnailUrl();
    }
}
