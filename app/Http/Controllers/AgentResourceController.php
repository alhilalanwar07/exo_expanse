<?php

namespace App\Http\Controllers;

use App\Mcp\Servers\ExoInviteServer;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AgentResourceController extends Controller
{
    private const CACHE_CONTROL = 'public, max-age=3600';

    public function llms(): Response
    {
        return response()
            ->view('agents.llms', [
                'articles' => Article::published()->orderByDesc('published_at')->limit(20)->get(),
            ])
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', self::CACHE_CONTROL);
    }

    /**
     * name, version, description, and remotes follow the final format (SEP-2127);
     * capabilities is kept for clients of the earlier draft (SEP-1649).
     */
    public function mcpServerCard(): JsonResponse
    {
        return response()
            ->json([
                '$schema' => 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json',
                'name' => ExoInviteServer::NAME,
                'version' => ExoInviteServer::VERSION,
                'title' => config('site.name'),
                'description' => 'Find Indonesian digital invitation themes, event types, and guides on ExoInvite.',
                'websiteUrl' => site_url(),
                'remotes' => [
                    ['type' => 'streamable-http', 'url' => site_url(route('mcp', [], false))],
                ],
                'capabilities' => ['tools' => ['listChanged' => false]],
            ], options: JSON_UNESCAPED_SLASHES)
            ->header('Cache-Control', self::CACHE_CONTROL);
    }
}
