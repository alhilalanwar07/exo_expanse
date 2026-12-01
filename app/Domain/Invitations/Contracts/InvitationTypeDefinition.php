<?php

namespace App\Domain\Invitations\Contracts;

use App\Enums\InvitationType;
use App\Models\Invitation;
use App\Models\Theme;
use Illuminate\Support\Collection;

interface InvitationTypeDefinition
{
    public function type(): InvitationType;

    /**
     * Builder navigation tabs for this invitation type.
     *
     * @return array<string, array{label: string, icon: string}>
     */
    public function tabs(): array;

    /**
     * Default form state for creating a new invitation in Builder.
     *
     * @return array<string, mixed>
     */
    public function defaultBuilderState(string $defaultDate): array;

    /**
     * Default quote section values (used for defaults and "Reset Default").
     *
     * @return array{quote_title: string, quran_verse: string, quran_ref: string}
     */
    public function defaultQuoteState(): array;

    /**
     * Validation rules when saving or publishing from Builder.
     *
     * @return array<string, mixed>
     */
    public function validationRules(?int $invitationId = null): array;

    /**
     * Friendly Indonesian attribute labels for validation error messages.
     *
     * @return array<string, string>
     */
    public function validationAttributes(): array;

    /**
     * Hydrate type-specific builder state from an existing Invitation model.
     *
     * @return array<string, mixed>
     */
    public function hydrateBuilderState(Invitation $invitation): array;

    /**
     * Build the persistence payload passed to InvitationService::create()/update().
     *
     * @param  array<string, mixed>  $state
     * @return array<string, mixed>
     */
    public function buildPersistencePayload(array $state, ?Invitation $existing = null): array;

    /**
     * Blade partial path for the profile tab (null uses the default wedding block).
     */
    public function profileTabView(): ?string;

    /**
     * Blade partial path for the events tab (null uses the default wedding block).
     */
    public function eventTabView(): ?string;

    /**
     * Build SEO & Open Graph metadata for ThemePage.
     *
     * @param  array{url: string, type: string, width: int, height: int}  $ogMeta
     * @return array<string, mixed>
     */
    public function buildMetadata(Invitation $invitation, array $ogMeta, ?string $guestName = null): array;

    /**
     * Build the title header used in WhatsApp & Instagram share messages.
     */
    public function buildShareTitle(Invitation $invitation): string;

    /**
     * Build event schedule blocks used in WhatsApp & Instagram share messages.
     *
     * @return array<int, array{title: string, date: mixed, time_formatted: string, address: ?string}>
     */
    public function buildShareEventBlocks(Invitation $invitation): array;

    /**
     * Build an in-memory demo Invitation instance for /i/demo and previews.
     */
    public function buildDemoInvitation(?Theme $theme = null): Invitation;

    /**
     * Build realistic demo wishes appropriate for this invitation type.
     *
     * @return Collection<int, object>
     */
    public function buildDemoWishes(): Collection;
}
