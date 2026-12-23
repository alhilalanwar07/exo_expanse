<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves the homepage as Markdown to clients that prefer it, and points every
 * client at the machine-readable resources through a Link header (RFC 8288).
 */
class ServeHomepageToAgents
{
    private const LINKS = [
        '</llms.txt>; rel="describedby"; type="text/plain"',
        '</>; rel="alternate"; type="text/markdown"',
        '</.well-known/mcp/server-card.json>; rel="service-desc"; type="application/json"',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $request->prefers(['text/html', 'text/markdown']) === 'text/markdown'
            ? response()->view('agents.home', [], 200, ['Content-Type' => 'text/markdown; charset=utf-8'])
            : $next($request);

        $response->headers->set('Link', implode(', ', self::LINKS));
        $response->setVary('Accept', false);

        return $response;
    }
}
