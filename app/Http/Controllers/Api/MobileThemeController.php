<?php

namespace App\Http\Controllers\Api;

use App\Enums\InvitationType;
use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MobileThemeController extends Controller
{
    /**
     * GET /api/mobile/themes
     * Returns active themes for the mobile catalog.
     * Defaults to `wedding` when `type` is omitted to stay backward-compatible with live mobile clients.
     * Pass `?type=aqiqah`, `?type=khitan`, or `?type=all` to filter or fetch all types.
     * Public endpoint — no authentication required.
     */
    public function index(Request $request): JsonResponse
    {
        $requestedType = strtolower(trim((string) $request->query('type', InvitationType::WEDDING->value)));

        $query = Theme::where('is_active', true);
        if ($requestedType !== 'all') {
            $query->forType(InvitationType::resolve($requestedType));
        }

        $themes = $query
            ->orderBy('is_premium')        // free first
            ->orderBy('name')
            ->get()
            ->map(fn (Theme $theme) => [
                'id' => $theme->id,
                'name' => $theme->name,
                'slug' => $theme->slug,
                'invitation_type' => $theme->invitationType()->value,
                'is_premium' => $theme->is_premium,
                'thumbnail_url' => $theme->protected_thumbnail,
                'preview_url' => $theme->slug
                    ? url("/i/demo?theme={$theme->slug}")
                    : url('/i/demo'),
                'colors' => [
                    'primary' => $theme->primary_color,
                    'secondary' => $theme->secondary_color,
                    'accent' => $theme->accent_color,
                    'background' => $theme->background_color,
                ],
            ]);

        return response()->json([
            'data' => $themes,
        ]);
    }
}
