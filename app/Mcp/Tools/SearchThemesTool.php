<?php

namespace App\Mcp\Tools;

use App\Enums\InvitationType;
use App\Models\Theme;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('search_themes')]
#[Title('Search invitation themes')]
#[Description('Find ExoInvite invitation themes, optionally by event type or keyword. Returns each theme with a live demo link and a link to start an invitation with it.')]
#[IsReadOnly]
class SearchThemesTool extends Tool
{
    private const MAX_RESULTS = 50;

    public function handle(Request $request): ResponseFactory
    {
        $input = $request->validate([
            'event_type' => ['nullable', 'string', Rule::in(self::eventTypes())],
            'query' => ['nullable', 'string', 'max:100'],
            'limit' => ['nullable', 'integer', 'between:1,'.self::MAX_RESULTS],
        ]);

        $keyword = trim($input['query'] ?? '');

        $themes = Theme::where('is_active', true)
            ->when($input['event_type'] ?? null, fn (Builder $query, string $type) => $query->forType($type))
            ->when($keyword !== '', fn (Builder $query) => $query->where(fn (Builder $nested) => $nested
                ->where('name', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%")
                ->orWhere('category', 'like', "%{$keyword}%")))
            ->orderBy('name')
            ->limit($input['limit'] ?? 20)
            ->get();

        return Response::structured([
            'count' => $themes->count(),
            'themes' => $themes->map(function (Theme $theme): array {
                $params = ['type' => $theme->invitationType()->value, 'theme' => $theme->slug];

                return [
                    'name' => $theme->name,
                    'slug' => $theme->slug,
                    'event_type' => $params['type'],
                    'category' => $theme->category,
                    'description' => $theme->description,
                    'demo_url' => site_url(route('invitation.demo', $params, false)),
                    'create_url' => site_url(route('register', $params, false)),
                ];
            })->all(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'event_type' => $schema->string()
                ->enum(self::eventTypes())
                ->description('Only themes for this event type.'),
            'query' => $schema->string()
                ->max(100)
                ->description('Keyword matched against theme name, description, and category, in Indonesian.'),
            'limit' => $schema->integer()
                ->min(1)
                ->max(self::MAX_RESULTS)
                ->default(20)
                ->description('Maximum number of themes to return.'),
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function eventTypes(): array
    {
        return array_values(array_map(fn (InvitationType $type): string => $type->value, InvitationType::available()));
    }
}
