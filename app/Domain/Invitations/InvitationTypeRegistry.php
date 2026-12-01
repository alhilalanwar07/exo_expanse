<?php

namespace App\Domain\Invitations;

use App\Domain\Invitations\Contracts\InvitationTypeDefinition;
use App\Enums\InvitationType;
use App\Models\Invitation;
use InvalidArgumentException;

class InvitationTypeRegistry
{
    /** @var array<string, InvitationTypeDefinition> */
    private array $definitions = [];

    /**
     * @param  iterable<int, InvitationTypeDefinition>  $definitions
     */
    public function __construct(iterable $definitions = [])
    {
        foreach ($definitions as $definition) {
            $this->register($definition);
        }
    }

    public function register(InvitationTypeDefinition $definition): void
    {
        $this->definitions[$definition->type()->value] = $definition;
    }

    public function forType(InvitationType|string|null $type): InvitationTypeDefinition
    {
        $resolved = InvitationType::resolve($type);

        if (isset($this->definitions[$resolved->value])) {
            return $this->definitions[$resolved->value];
        }

        if (isset($this->definitions[InvitationType::WEDDING->value])) {
            return $this->definitions[InvitationType::WEDDING->value];
        }

        throw new InvalidArgumentException("No InvitationTypeDefinition registered for [{$resolved->value}].");
    }

    public function forInvitation(Invitation $invitation): InvitationTypeDefinition
    {
        return $this->forType($invitation->invitationType());
    }

    public function has(InvitationType|string $type): bool
    {
        $resolved = InvitationType::resolve($type);

        return isset($this->definitions[$resolved->value]);
    }

    /**
     * @return array<string, InvitationTypeDefinition>
     */
    public function all(): array
    {
        return $this->definitions;
    }
}
