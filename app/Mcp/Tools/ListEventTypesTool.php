<?php

namespace App\Mcp\Tools;

use App\Enums\InvitationType;
use App\Models\Theme;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list_event_types')]
#[Title('List event types')]
#[Description('List the event types ExoInvite can make digital invitations for, with what each invitation includes, how many themes it has, and links to a live demo and to start creating one.')]
#[IsReadOnly]
class ListEventTypesTool extends Tool
{
    public function handle(): ResponseFactory
    {
        return Response::structured([
            'event_types' => array_map(fn (InvitationType $type): array => [
                'type' => $type->value,
                'label' => $type->label(),
                'description' => $type->tagline(),
                'includes' => $type->highlights(),
                'theme_count' => Theme::where('is_active', true)->forType($type)->count(),
                'demo_url' => site_url(route('invitation.demo', ['type' => $type->value], false)),
                'create_url' => site_url(route('register', ['type' => $type->value], false)),
            ], array_values(InvitationType::available())),
        ]);
    }
}
