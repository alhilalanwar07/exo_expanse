<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\ListEventTypesTool;
use App\Mcp\Tools\SearchArticlesTool;
use App\Mcp\Tools\SearchThemesTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;
use Laravel\Mcp\Server\ServerContext;
use Laravel\Mcp\Server\Transport\JsonRpcRequest;

/**
 * Public, read-only MCP server. Tools may only return what a visitor without an
 * account can already see; never users, invitations, guests, or wishes.
 */
#[Name(self::NAME)]
#[Version(self::VERSION)]
#[Instructions('ExoInvite is an Indonesian platform for making digital invitations. Use these read-only tools to find event types, themes with live demo links, and blog guides. To create an invitation, send the user to the create_url of an event type or theme; they need a free account. Content is in Indonesian.')]
class ExoInviteServer extends Server
{
    public const NAME = 'site.exoinvite/public';

    public const VERSION = '1.0.0';

    private const TOOLS = [
        ListEventTypesTool::class,
        SearchThemesTool::class,
        SearchArticlesTool::class,
    ];

    protected array $capabilities = [
        self::CAPABILITY_TOOLS => [
            'listChanged' => false,
        ],
    ];

    protected array $tools = self::TOOLS;

    /**
     * Tool definitions for the homepage, where WebMCP registers the same tools.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function toolDefinitions(): array
    {
        return array_map(fn (string $tool): array => app($tool)->toArray(), self::TOOLS);
    }

    /**
     * MCP asks servers to answer an unknown protocol version with one they do
     * support. The package returns an error instead, which locks out newer clients.
     */
    protected function handleInitializeMessage(JsonRpcRequest $request, ServerContext $context): void
    {
        $requested = $request->params['protocolVersion'] ?? null;

        if (! in_array($requested, $context->supportedProtocolVersions, true)) {
            unset($request->params['protocolVersion']);
        }

        parent::handleInitializeMessage($request, $context);
    }
}
