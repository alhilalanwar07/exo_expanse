<?php

namespace App\Domain\Invitations\Definitions;

use App\Domain\Invitations\Contracts\InvitationTypeDefinition;
use App\Models\Invitation;
use App\Models\Theme;
use Illuminate\Support\Arr;

abstract class AbstractChildEventTypeDefinition implements InvitationTypeDefinition
{
    abstract protected function profileTabLabel(): string;

    abstract protected function profileTabIcon(): string;

    abstract protected function defaultEventPrefix(): string;

    abstract protected function defaultPrimaryEventTitle(): string;

    abstract protected function defaultSecondaryEventTitle(): string;

    abstract protected function defaultWelcomeMessage(): string;

    abstract protected function defaultPrimaryColor(): string;

    abstract protected function defaultChildData(string $defaultDate): array;

    abstract protected function defaultParentsData(): array;

    abstract protected function defaultTitle(): string;

    abstract protected function defaultSlug(): string;

    abstract protected function defaultCoverTitle(): string;

    abstract protected function defaultCoverSubtitle(): string;

    abstract protected function metadataInviteVerb(): string;

    public function tabs(): array
    {
        return [
            'cover' => ['label' => 'Cover', 'icon' => '🎨'],
            'mempelai' => ['label' => $this->profileTabLabel(), 'icon' => $this->profileTabIcon()],
            'acara' => ['label' => 'Acara', 'icon' => '📅'],
            'gallery' => ['label' => 'Gallery', 'icon' => '📸'],
            'tamu' => ['label' => 'Tamu', 'icon' => '👥'],
            'settings' => ['label' => 'Settings', 'icon' => '⚙️'],
        ];
    }

    public function defaultEventData(string $defaultDate): array
    {
        return [
            'child' => array_merge([
                'full_name' => '',
                'nickname' => '',
                'gender' => 'male',
                'child_order' => 'Putra Pertama Dari',
                'birth_date' => '',
                'birth_time' => '',
                'birth_place' => '',
                'birth_weight' => '',
                'birth_length' => '',
                'age' => '',
                'photo' => null,
            ], $this->defaultChildData($defaultDate)),
            'parents' => array_merge([
                'father_name' => '',
                'mother_name' => '',
                'family_note' => 'Turut mengundang segenap keluarga besar',
            ], $this->defaultParentsData()),
            'events' => [
                'primary' => [
                    'title' => $this->defaultPrimaryEventTitle(),
                    'date' => $defaultDate,
                    'time' => '09:00',
                    'end_time' => 'Selesai',
                    'venue' => 'Kediaman Keluarga',
                    'address' => 'Jl. Melati No. 12, Jakarta Selatan',
                    'maps_link' => 'https://maps.google.com/?q=-6.2088,106.8456',
                ],
                'secondary_enabled' => false,
                'secondary' => [
                    'title' => $this->defaultSecondaryEventTitle(),
                    'date' => $defaultDate,
                    'time' => '11:00',
                    'end_time' => 'Selesai',
                    'venue' => '',
                    'address' => '',
                    'maps_link' => '',
                ],
            ],
            'closing_note' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.',
        ];
    }

    public function defaultBuilderState(string $defaultDate): array
    {
        return array_merge([
            'title' => $this->defaultTitle(),
            'slug' => $this->defaultSlug(),
            'cover_title' => $this->defaultCoverTitle(),
            'cover_subtitle' => $this->defaultCoverSubtitle(),
            'event_date' => $defaultDate,
            'akad_date' => $defaultDate,
            'resepsi_date' => $defaultDate,
            'welcome_message' => $this->defaultWelcomeMessage(),
            'settings' => [
                'primary_color' => $this->defaultPrimaryColor(),
                'font_heading' => 'Cormorant Garamond',
                'font_body' => 'Plus Jakarta Sans',
            ],
            'event_data' => $this->defaultEventData($defaultDate),
        ], $this->defaultQuoteState());
    }

    public function validationRules(?int $invitationId = null): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:invitations,slug'.($invitationId ? ','.$invitationId : ''),
            'timezone' => 'required|in:WIB,WITA,WIT',
            'event_data.child.full_name' => 'required|string|max:255',
            'event_data.child.nickname' => 'required|string|max:100',
            'event_data.child.gender' => 'nullable|in:male,female',
            'event_data.parents.father_name' => 'nullable|string|max:255',
            'event_data.parents.mother_name' => 'nullable|string|max:255',
            'event_data.events.primary.title' => 'required|string|max:150',
            'event_data.events.primary.date' => 'required|date',
            'event_data.events.primary.time' => 'nullable|string|max:30',
            'event_data.events.primary.venue' => 'nullable|string|max:255',
            'event_data.events.primary.address' => 'nullable|string|max:1000',
            'event_data.events.primary.maps_link' => 'nullable|url|max:1000',
            'event_data.events.secondary_enabled' => 'boolean',
            'event_data.events.secondary.title' => 'nullable|required_if:event_data.events.secondary_enabled,true|string|max:150',
            'event_data.events.secondary.date' => 'nullable|required_if:event_data.events.secondary_enabled,true|date',
            'event_data.events.secondary.time' => 'nullable|string|max:30',
            'event_data.events.secondary.venue' => 'nullable|string|max:255',
            'event_data.events.secondary.address' => 'nullable|string|max:1000',
            'event_data.events.secondary.maps_link' => 'nullable|url|max:1000',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'title' => 'Judul undangan',
            'slug' => 'URL / Slug',
            'timezone' => 'Zona waktu',
            'event_data.child.full_name' => 'Nama lengkap anak',
            'event_data.child.nickname' => 'Nama panggilan anak',
            'event_data.events.primary.title' => 'Nama acara utama',
            'event_data.events.primary.date' => 'Tanggal acara utama',
            'event_data.events.primary.maps_link' => 'Link Google Maps acara utama',
            'event_data.events.secondary.title' => 'Nama sesi tambahan',
            'event_data.events.secondary.date' => 'Tanggal sesi tambahan',
            'event_data.events.secondary.maps_link' => 'Link Google Maps sesi tambahan',
        ];
    }

    public function hydrateBuilderState(Invitation $invitation): array
    {
        $fallbackDate = $invitation->akad_date?->format('Y-m-d') ?? date('Y-m-d', strtotime('+1 month'));
        $defaults = $this->defaultEventData($fallbackDate);
        $stored = is_array($invitation->event_data) ? $invitation->event_data : [];

        $merged = [
            'child' => array_merge($defaults['child'], is_array($stored['child'] ?? null) ? $stored['child'] : []),
            'parents' => array_merge($defaults['parents'], is_array($stored['parents'] ?? null) ? $stored['parents'] : []),
            'events' => [
                'primary' => array_merge(
                    $defaults['events']['primary'],
                    is_array(Arr::get($stored, 'events.primary')) ? Arr::get($stored, 'events.primary') : []
                ),
                'secondary_enabled' => (bool) Arr::get($stored, 'events.secondary_enabled', false),
                'secondary' => array_merge(
                    $defaults['events']['secondary'],
                    is_array(Arr::get($stored, 'events.secondary')) ? Arr::get($stored, 'events.secondary') : []
                ),
            ],
            'closing_note' => (string) ($stored['closing_note'] ?? $defaults['closing_note']),
        ];

        $quoteDefaults = $this->defaultQuoteState();
        $styles = $invitation->custom_styles ?? [];

        return [
            'event_data' => $merged,
            'event_date' => $merged['events']['primary']['date'] ?: $fallbackDate,
            'quote_title' => (isset($styles['quote_title']) && trim((string) $styles['quote_title']) !== '')
                ? $styles['quote_title']
                : $quoteDefaults['quote_title'],
            'quran_verse' => (isset($styles['quran_verse']) && trim((string) $styles['quran_verse']) !== '')
                ? $styles['quran_verse']
                : $quoteDefaults['quran_verse'],
            'quran_ref' => array_key_exists('quran_ref', $styles)
                ? (string) ($styles['quran_ref'] ?? '')
                : $quoteDefaults['quran_ref'],
            'welcome_message' => (isset($styles['welcome_message']) && trim((string) $styles['welcome_message']) !== '')
                ? $styles['welcome_message']
                : $this->defaultWelcomeMessage(),
        ];
    }

    public function buildPersistencePayload(array $state, ?Invitation $existing = null): array
    {
        $eventData = is_array($state['event_data'] ?? null) ? $state['event_data'] : [];
        $primary = is_array(Arr::get($eventData, 'events.primary')) ? Arr::get($eventData, 'events.primary') : [];
        $secondaryEnabled = (bool) Arr::get($eventData, 'events.secondary_enabled', false);
        $secondary = is_array(Arr::get($eventData, 'events.secondary')) ? Arr::get($eventData, 'events.secondary') : [];

        $primaryDate = trim((string) ($primary['date'] ?? ''));
        $primaryTime = trim((string) ($primary['time'] ?? '09:00'));
        $secondaryDate = trim((string) ($secondary['date'] ?? ''));
        $secondaryTime = trim((string) ($secondary['time'] ?? '11:00'));

        $timezone = in_array($state['timezone'] ?? 'WIB', ['WIB', 'WITA', 'WIT'], true) ? $state['timezone'] : 'WIB';

        $normalizedEventData = [
            'child' => [
                'full_name' => trim((string) Arr::get($eventData, 'child.full_name', '')),
                'nickname' => trim((string) Arr::get($eventData, 'child.nickname', '')),
                'gender' => in_array(Arr::get($eventData, 'child.gender'), ['male', 'female'], true)
                    ? Arr::get($eventData, 'child.gender')
                    : 'male',
                'child_order' => trim((string) Arr::get($eventData, 'child.child_order', '')),
                'birth_date' => trim((string) Arr::get($eventData, 'child.birth_date', '')),
                'birth_time' => trim((string) Arr::get($eventData, 'child.birth_time', '')),
                'birth_place' => trim((string) Arr::get($eventData, 'child.birth_place', '')),
                'birth_weight' => trim((string) Arr::get($eventData, 'child.birth_weight', '')),
                'birth_length' => trim((string) Arr::get($eventData, 'child.birth_length', '')),
                'age' => trim((string) Arr::get($eventData, 'child.age', '')),
                'photo' => Arr::get($eventData, 'child.photo'),
            ],
            'parents' => [
                'father_name' => trim((string) Arr::get($eventData, 'parents.father_name', '')),
                'mother_name' => trim((string) Arr::get($eventData, 'parents.mother_name', '')),
                'family_note' => trim((string) Arr::get($eventData, 'parents.family_note', '')),
            ],
            'events' => [
                'primary' => [
                    'title' => trim((string) ($primary['title'] ?? $this->defaultPrimaryEventTitle())),
                    'date' => $primaryDate,
                    'time' => $primaryTime,
                    'end_time' => trim((string) ($primary['end_time'] ?? 'Selesai')) ?: 'Selesai',
                    'venue' => trim((string) ($primary['venue'] ?? '')),
                    'address' => trim((string) ($primary['address'] ?? '')),
                    'maps_link' => trim((string) ($primary['maps_link'] ?? '')),
                ],
                'secondary_enabled' => $secondaryEnabled,
                'secondary' => [
                    'title' => trim((string) ($secondary['title'] ?? $this->defaultSecondaryEventTitle())),
                    'date' => $secondaryDate,
                    'time' => $secondaryTime,
                    'end_time' => trim((string) ($secondary['end_time'] ?? 'Selesai')) ?: 'Selesai',
                    'venue' => trim((string) ($secondary['venue'] ?? '')),
                    'address' => trim((string) ($secondary['address'] ?? '')),
                    'maps_link' => trim((string) ($secondary['maps_link'] ?? '')),
                ],
            ],
            'closing_note' => trim((string) ($eventData['closing_note'] ?? '')),
        ];

        $childFullName = $normalizedEventData['child']['full_name'];
        $childNickname = $normalizedEventData['child']['nickname'] ?: $childFullName;

        return [
            'invitation_type' => $this->type()->value,
            'title' => $state['title'],
            'slug' => $state['slug'],
            'theme_id' => $state['theme_id'],

            // Safe non-null fallback strings for legacy wedding columns
            'groom_name' => $childFullName,
            'groom_nickname' => $childNickname,
            'groom_father' => $normalizedEventData['parents']['father_name'] ?: null,
            'groom_mother' => $normalizedEventData['parents']['mother_name'] ?: null,
            'groom_photo' => $normalizedEventData['child']['photo'],
            'instagram_groom' => null,

            'bride_name' => '',
            'bride_nickname' => null,
            'bride_father' => null,
            'bride_mother' => null,
            'bride_photo' => null,
            'instagram_bride' => null,

            // Sync primary & optional secondary session into legacy sortable schedule columns
            'akad_date' => $primaryDate !== '' ? trim($primaryDate.' '.($primaryTime ?: '09:00')) : null,
            'akad_time' => $primaryTime ?: null,
            'akad_venue' => $normalizedEventData['events']['primary']['venue'] ?: null,
            'akad_address' => $normalizedEventData['events']['primary']['address'] ?: null,
            'akad_maps_link' => $normalizedEventData['events']['primary']['maps_link'] ?: null,

            'resepsi_date' => ($secondaryEnabled && $secondaryDate !== '')
                ? trim($secondaryDate.' '.($secondaryTime ?: '11:00'))
                : null,
            'resepsi_time' => $secondaryEnabled ? ($secondaryTime ?: null) : null,
            'resepsi_venue' => $secondaryEnabled ? ($normalizedEventData['events']['secondary']['venue'] ?: null) : null,
            'resepsi_address' => $secondaryEnabled ? ($normalizedEventData['events']['secondary']['address'] ?: null) : null,
            'resepsi_maps_link' => $secondaryEnabled ? ($normalizedEventData['events']['secondary']['maps_link'] ?: null) : null,

            // Media & Content
            'cover_image' => $state['cover_photo'],
            'background_music' => (($state['music_enabled'] ?? false) && empty($state['music_id'])) ? (($state['music_url'] ?? null) ?: null) : null,
            'music_id' => ($state['music_enabled'] ?? false) ? (($state['music_id'] ?? null) ?: null) : null,
            'love_story' => [],
            'bank_accounts' => ($state['gift_enabled'] ?? false) ? ($state['bank_accounts'] ?? []) : null,

            // Feature toggles
            'enable_rsvp' => (bool) ($state['rsvp_enabled'] ?? true),
            'enable_wishes' => (bool) ($state['wishes_enabled'] ?? true),
            'enable_gallery' => (bool) ($state['gallery_enabled'] ?? true),
            'enable_gift' => (bool) ($state['gift_enabled'] ?? false),
            'is_published' => $existing?->is_published ?? false,

            // Styling JSON
            'custom_colors' => [
                'primary' => $state['settings']['primary_color'] ?? $this->defaultPrimaryColor(),
            ],
            'custom_styles' => array_merge($existing?->custom_styles ?? [], [
                'event_type' => $secondaryEnabled ? 'both' : 'akad_only',
                'timezone' => $timezone,
                'event_date' => $primaryDate,
                'cover_title' => $state['cover_title'] ?? $childNickname,
                'cover_subtitle' => $state['cover_subtitle'] ?? $this->defaultCoverSubtitle(),
                'maps_embed' => $state['maps_embed'] ?? '',
                'welcome_message' => $state['welcome_message'] ?? $this->defaultWelcomeMessage(),
                'quote_title' => $state['quote_title'] ?? '',
                'quran_verse' => $state['quran_verse'] ?? '',
                'quran_ref' => $state['quran_ref'] ?? '',
                'quote_image' => $state['quote_photo'] ?? null,
                'countdown_enabled' => (bool) ($state['countdown_enabled'] ?? true),
            ]),
            'custom_fonts' => [
                'heading' => $state['settings']['font_heading'] ?? null,
                'body' => $state['settings']['font_body'] ?? null,
            ],
            'event_data' => $normalizedEventData,
        ];
    }

    public function eventTabView(): ?string
    {
        return 'livewire.pages.invitation.partials.tabs.events-child';
    }

    public function buildMetadata(Invitation $invitation, array $ogMeta, ?string $guestName = null): array
    {
        $childName = trim((string) ($invitation->eventData('child.full_name') ?: $invitation->eventData('child.nickname') ?: $invitation->title));
        $invitationTitle = trim((string) ($invitation->title ?? ''));
        $ogTitle = $invitationTitle !== '' ? $invitationTitle : ($this->defaultEventPrefix().' '.$childName);

        $guest = trim((string) $guestName);
        $inviteSentence = 'Kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara '.$this->metadataInviteVerb().' '.$childName.'.';
        $description = $guest !== '' ? ('Kepada Yth. '.$guest.' — '.$inviteSentence) : $inviteSentence;

        return [
            'title' => $ogTitle,
            'description' => $description,
            'image' => $ogMeta['url'],
            'image_alt' => $ogTitle,
            'image_type' => $ogMeta['type'],
            'image_width' => $ogMeta['width'],
            'image_height' => $ogMeta['height'],
            'url' => request()->fullUrl(),
        ];
    }

    public function buildShareTitle(Invitation $invitation): string
    {
        $childName = trim((string) $invitation->eventData('child.full_name', ''));
        if ($childName !== '') {
            return $this->defaultEventPrefix().' '.$childName;
        }

        return (string) $invitation->title;
    }

    public function buildShareEventBlocks(Invitation $invitation): array
    {
        $blocks = [];

        $primary = $invitation->eventData('events.primary', []);
        if (is_array($primary) && ! empty($primary['date'])) {
            $blocks[] = [
                'title' => 'Pada: '.($primary['title'] ?: $this->defaultPrimaryEventTitle()),
                'date' => $primary['date'],
                'time_formatted' => $this->formatSessionTime($invitation, $primary),
                'address' => ($primary['address'] ?? '') ?: ($primary['venue'] ?? null),
            ];
        }

        $secondaryEnabled = (bool) $invitation->eventData('events.secondary_enabled', false);
        $secondary = $invitation->eventData('events.secondary', []);
        if ($secondaryEnabled && is_array($secondary) && ! empty($secondary['date'])) {
            $blocks[] = [
                'title' => 'Pada: '.($secondary['title'] ?: $this->defaultSecondaryEventTitle()),
                'date' => $secondary['date'],
                'time_formatted' => $this->formatSessionTime($invitation, $secondary),
                'address' => ($secondary['address'] ?? '') ?: ($secondary['venue'] ?? null),
            ];
        }

        return $blocks;
    }

    public function buildDemoInvitation(?Theme $theme = null): Invitation
    {
        $demoDate = now()->addMonths(1)->format('Y-m-d');
        $eventData = $this->defaultEventData($demoDate);
        $eventData['events']['secondary_enabled'] = true;
        $eventData['events']['secondary']['venue'] = $eventData['events']['primary']['venue'];
        $eventData['events']['secondary']['address'] = $eventData['events']['primary']['address'];
        $eventData['events']['secondary']['maps_link'] = $eventData['events']['primary']['maps_link'];

        $quote = $this->defaultQuoteState();

        $invitation = new Invitation;
        $invitation->forceFill([
            'id' => 0,
            'theme_id' => $theme?->id,
            'user_id' => 1,
            'invitation_type' => $this->type()->value,
            'title' => $this->defaultTitle(),
            'slug' => 'demo',

            'groom_name' => $eventData['child']['full_name'],
            'groom_nickname' => $eventData['child']['nickname'],
            'groom_father' => $eventData['parents']['father_name'],
            'groom_mother' => $eventData['parents']['mother_name'],
            'groom_photo' => null,

            'bride_name' => '',
            'bride_nickname' => null,
            'bride_father' => null,
            'bride_mother' => null,
            'bride_photo' => null,

            'akad_date' => $demoDate.' 09:00:00',
            'akad_time' => $eventData['events']['primary']['time'],
            'akad_venue' => $eventData['events']['primary']['venue'],
            'akad_address' => $eventData['events']['primary']['address'],
            'akad_maps_link' => $eventData['events']['primary']['maps_link'],

            'resepsi_date' => $demoDate.' 11:00:00',
            'resepsi_time' => $eventData['events']['secondary']['time'],
            'resepsi_venue' => $eventData['events']['secondary']['venue'],
            'resepsi_address' => $eventData['events']['secondary']['address'],
            'resepsi_maps_link' => $eventData['events']['secondary']['maps_link'],

            'cover_image' => null,
            'background_music' => null,
            'gallery_images' => [],
            'love_story' => [],

            'bank_accounts' => [
                ['bank' => 'BSI', 'account_number' => '7123456789', 'account_name' => $eventData['parents']['father_name']],
                ['bank' => 'BCA', 'account_number' => '0987654321', 'account_name' => $eventData['parents']['mother_name']],
            ],

            'is_published' => true,
            'enable_rsvp' => true,
            'enable_wishes' => true,
            'enable_gallery' => true,
            'enable_gift' => true,

            'custom_colors' => ['primary' => $this->defaultPrimaryColor()],
            'custom_fonts' => [],
            'custom_styles' => [
                'timezone' => 'WIB',
                'event_date' => $demoDate,
                'cover_title' => $this->defaultCoverTitle(),
                'cover_subtitle' => $this->defaultCoverSubtitle(),
                'welcome_message' => $this->defaultWelcomeMessage(),
                'quote_title' => $quote['quote_title'],
                'quran_verse' => $quote['quran_verse'],
                'quran_ref' => $quote['quran_ref'],
                'countdown_enabled' => true,
            ],
            'event_data' => $eventData,
        ]);

        $invitation->setRelation('theme', $theme);
        $invitation->setRelation('wishes', collect([]));
        $invitation->setRelation('guests', collect([]));
        $invitation->setRelation('photos', collect([]));

        return $invitation;
    }

    /**
     * Format a child-event session time cleanly using the invitation's timezone.
     *
     * @param  array<string, mixed>  $session
     */
    protected function formatSessionTime(Invitation $invitation, array $session): string
    {
        $start = trim((string) ($session['time'] ?? '09:00')) ?: '09:00';
        $end = trim((string) ($session['end_time'] ?? 'Selesai'));

        if ($end === '' || strcasecmp($end, 'selesai') === 0) {
            return $invitation->formatCustomTime($start, '09:00', true);
        }

        return $invitation->formatCustomTime($start, '09:00', false).' - '.$end;
    }
}
