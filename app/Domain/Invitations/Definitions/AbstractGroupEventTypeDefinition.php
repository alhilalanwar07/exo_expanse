<?php

namespace App\Domain\Invitations\Definitions;

use App\Domain\Invitations\Contracts\InvitationTypeDefinition;
use App\Models\Invitation;
use App\Models\Theme;
use Illuminate\Support\Arr;

abstract class AbstractGroupEventTypeDefinition implements InvitationTypeDefinition
{
    abstract protected function profileTabLabel(): string;

    abstract protected function profileTabIcon(): string;

    abstract protected function defaultEventPrefix(): string;

    abstract protected function defaultPrimaryEventTitle(): string;

    abstract protected function defaultSecondaryEventTitle(): string;

    abstract protected function defaultPrimaryTime(): string;

    abstract protected function defaultPrimaryEndTime(): string;

    abstract protected function defaultSecondaryTime(): string;

    abstract protected function defaultSecondaryEndTime(): string;

    abstract protected function defaultVenue(): string;

    abstract protected function defaultAddress(): string;

    abstract protected function defaultWelcomeMessage(): string;

    abstract protected function defaultClosingNote(): string;

    abstract protected function defaultPrimaryColor(): string;

    abstract protected function defaultOrganizerBaseData(): array;

    abstract protected function defaultContactData(): array;

    /**
     * @return array<int, array{time: string, title: string}>
     */
    abstract protected function defaultRundownItems(): array;

    abstract protected function defaultDetailsData(): array;

    abstract protected function defaultTitle(): string;

    abstract protected function defaultSlug(): string;

    abstract protected function defaultCoverTitle(): string;

    abstract protected function defaultCoverSubtitle(): string;

    abstract protected function metadataInviteVerb(): string;

    /**
     * Type-specific fields merged into `event_data.organizer`.
     *
     * @return array<string, mixed>
     */
    protected function extraOrganizerDefaults(): array
    {
        return [];
    }

    /**
     * Normalize type-specific fields stored under `event_data.organizer`.
     *
     * @param  array<string, mixed>  $organizer
     * @return array<string, mixed>
     */
    protected function normalizeExtraOrganizerData(array $organizer): array
    {
        return [];
    }

    /**
     * Type-specific validation rules appended to base group-event rules.
     *
     * @return array<string, mixed>
     */
    protected function extraValidationRules(): array
    {
        return [];
    }

    /**
     * Type-specific Indonesian validation attribute names.
     *
     * @return array<string, string>
     */
    protected function extraValidationAttributes(): array
    {
        return [];
    }

    protected function defaultHeadingFont(): string
    {
        return 'Cormorant Garamond';
    }

    protected function defaultBodyFont(): string
    {
        return 'Plus Jakarta Sans';
    }

    protected function defaultEnableGift(): bool
    {
        return true;
    }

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
            'organizer' => array_merge([
                'name' => '',
                'sub_name' => '',
                'tagline' => '',
                'description' => '',
                'logo' => null,
            ], $this->defaultOrganizerBaseData(), $this->extraOrganizerDefaults()),
            'contact' => array_merge([
                'person_name' => '',
                'phone' => '',
            ], $this->defaultContactData()),
            'rundown' => $this->defaultRundownItems(),
            'details' => array_merge([
                'dress_code' => '',
                'notes' => '',
                'gift_note' => '',
            ], $this->defaultDetailsData()),
            'events' => [
                'primary' => [
                    'title' => $this->defaultPrimaryEventTitle(),
                    'date' => $defaultDate,
                    'time' => $this->defaultPrimaryTime(),
                    'end_time' => $this->defaultPrimaryEndTime(),
                    'venue' => $this->defaultVenue(),
                    'address' => $this->defaultAddress(),
                    'maps_link' => 'https://maps.google.com/?q=-6.2088,106.8456',
                ],
                'secondary_enabled' => false,
                'secondary' => [
                    'title' => $this->defaultSecondaryEventTitle(),
                    'date' => $defaultDate,
                    'time' => $this->defaultSecondaryTime(),
                    'end_time' => $this->defaultSecondaryEndTime(),
                    'venue' => '',
                    'address' => '',
                    'maps_link' => '',
                ],
            ],
            'closing_note' => $this->defaultClosingNote(),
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
            'gift_enabled' => $this->defaultEnableGift(),
            'settings' => [
                'primary_color' => $this->defaultPrimaryColor(),
                'font_heading' => $this->defaultHeadingFont(),
                'font_body' => $this->defaultBodyFont(),
            ],
            'event_data' => $this->defaultEventData($defaultDate),
        ], $this->defaultQuoteState());
    }

    public function validationRules(?int $invitationId = null): array
    {
        return array_merge([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:invitations,slug'.($invitationId ? ','.$invitationId : ''),
            'timezone' => 'required|in:WIB,WITA,WIT',
            'event_data.organizer.name' => 'required|string|max:255',
            'event_data.organizer.sub_name' => 'nullable|string|max:255',
            'event_data.organizer.tagline' => 'nullable|string|max:255',
            'event_data.organizer.description' => 'nullable|string|max:1200',
            'event_data.contact.person_name' => 'nullable|string|max:150',
            'event_data.contact.phone' => 'nullable|string|max:40',
            'event_data.rundown' => 'nullable|array|max:12',
            'event_data.rundown.*.time' => 'nullable|string|max:30',
            'event_data.rundown.*.title' => 'nullable|string|max:180',
            'event_data.details.dress_code' => 'nullable|string|max:160',
            'event_data.details.notes' => 'nullable|string|max:600',
            'event_data.details.gift_note' => 'nullable|string|max:500',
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
        ], $this->extraValidationRules());
    }

    public function validationAttributes(): array
    {
        return array_merge([
            'title' => 'Judul undangan',
            'slug' => 'URL / Slug',
            'timezone' => 'Zona waktu',
            'event_data.organizer.name' => 'Nama penyelenggara / komunitas / instansi',
            'event_data.organizer.sub_name' => 'Panitia / divisi penyelenggara',
            'event_data.contact.person_name' => 'Nama narahubung / PIC',
            'event_data.contact.phone' => 'Nomor WhatsApp narahubung',
            'event_data.details.dress_code' => 'Dress code',
            'event_data.details.notes' => 'Catatan tambahan lokasi',
            'event_data.events.primary.title' => 'Nama acara utama',
            'event_data.events.primary.date' => 'Tanggal acara utama',
            'event_data.events.primary.maps_link' => 'Link Google Maps acara utama',
            'event_data.events.secondary.title' => 'Nama sesi tambahan',
            'event_data.events.secondary.date' => 'Tanggal sesi tambahan',
            'event_data.events.secondary.maps_link' => 'Link Google Maps sesi tambahan',
        ], $this->extraValidationAttributes());
    }

    public function hydrateBuilderState(Invitation $invitation): array
    {
        $fallbackDate = $invitation->akad_date?->format('Y-m-d') ?? date('Y-m-d', strtotime('+1 month'));
        $defaults = $this->defaultEventData($fallbackDate);
        $stored = is_array($invitation->event_data) ? $invitation->event_data : [];

        $storedRundown = array_key_exists('rundown', $stored)
            ? $this->normalizeRundown($stored['rundown'])
            : $defaults['rundown'];

        $merged = [
            'organizer' => array_merge($defaults['organizer'], is_array($stored['organizer'] ?? null) ? $stored['organizer'] : []),
            'contact' => array_merge($defaults['contact'], is_array($stored['contact'] ?? null) ? $stored['contact'] : []),
            'rundown' => $storedRundown,
            'details' => array_merge($defaults['details'], is_array($stored['details'] ?? null) ? $stored['details'] : []),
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
        $organizerInput = is_array($eventData['organizer'] ?? null) ? $eventData['organizer'] : [];
        $primary = is_array(Arr::get($eventData, 'events.primary')) ? Arr::get($eventData, 'events.primary') : [];
        $secondaryEnabled = (bool) Arr::get($eventData, 'events.secondary_enabled', false);
        $secondary = is_array(Arr::get($eventData, 'events.secondary')) ? Arr::get($eventData, 'events.secondary') : [];

        $primaryDate = trim((string) ($primary['date'] ?? ''));
        $primaryTime = trim((string) ($primary['time'] ?? $this->defaultPrimaryTime()));
        $secondaryDate = trim((string) ($secondary['date'] ?? ''));
        $secondaryTime = trim((string) ($secondary['time'] ?? $this->defaultSecondaryTime()));

        $timezone = in_array($state['timezone'] ?? 'WIB', ['WIB', 'WITA', 'WIT'], true) ? $state['timezone'] : 'WIB';

        $normalizedOrganizer = array_merge([
            'name' => trim((string) ($organizerInput['name'] ?? '')),
            'sub_name' => trim((string) ($organizerInput['sub_name'] ?? '')),
            'tagline' => trim((string) ($organizerInput['tagline'] ?? '')),
            'description' => trim((string) ($organizerInput['description'] ?? '')),
            'logo' => $organizerInput['logo'] ?? null,
        ], $this->normalizeExtraOrganizerData($organizerInput));

        $normalizedEventData = [
            'organizer' => $normalizedOrganizer,
            'contact' => [
                'person_name' => trim((string) Arr::get($eventData, 'contact.person_name', '')),
                'phone' => trim((string) Arr::get($eventData, 'contact.phone', '')),
            ],
            'rundown' => $this->normalizeRundown($eventData['rundown'] ?? []),
            'details' => [
                'dress_code' => trim((string) Arr::get($eventData, 'details.dress_code', '')),
                'notes' => trim((string) Arr::get($eventData, 'details.notes', '')),
                'gift_note' => trim((string) Arr::get($eventData, 'details.gift_note', '')),
            ],
            'events' => [
                'primary' => [
                    'title' => trim((string) ($primary['title'] ?? $this->defaultPrimaryEventTitle())),
                    'date' => $primaryDate,
                    'time' => $primaryTime,
                    'end_time' => trim((string) ($primary['end_time'] ?? $this->defaultPrimaryEndTime())) ?: 'Selesai',
                    'venue' => trim((string) ($primary['venue'] ?? '')),
                    'address' => trim((string) ($primary['address'] ?? '')),
                    'maps_link' => trim((string) ($primary['maps_link'] ?? '')),
                ],
                'secondary_enabled' => $secondaryEnabled,
                'secondary' => [
                    'title' => trim((string) ($secondary['title'] ?? $this->defaultSecondaryEventTitle())),
                    'date' => $secondaryDate,
                    'time' => $secondaryTime,
                    'end_time' => trim((string) ($secondary['end_time'] ?? $this->defaultSecondaryEndTime())) ?: 'Selesai',
                    'venue' => trim((string) ($secondary['venue'] ?? '')),
                    'address' => trim((string) ($secondary['address'] ?? '')),
                    'maps_link' => trim((string) ($secondary['maps_link'] ?? '')),
                ],
            ],
            'closing_note' => trim((string) ($eventData['closing_note'] ?? '')),
        ];

        $organizerName = $normalizedOrganizer['name'];
        $organizerShort = $normalizedOrganizer['sub_name'] ?: $organizerName;

        return [
            'invitation_type' => $this->type()->value,
            'title' => $state['title'],
            'slug' => $state['slug'],
            'theme_id' => $state['theme_id'],

            // Safe non-null fallback strings for legacy wedding columns
            'groom_name' => $organizerName,
            'groom_nickname' => $organizerShort,
            'groom_father' => $normalizedEventData['contact']['person_name'] ?: null,
            'groom_mother' => null,
            'groom_photo' => $normalizedOrganizer['logo'],
            'instagram_groom' => null,

            'bride_name' => '',
            'bride_nickname' => null,
            'bride_father' => null,
            'bride_mother' => null,
            'bride_photo' => null,
            'instagram_bride' => null,

            // Sync primary & optional secondary session into legacy sortable schedule columns
            'akad_date' => $primaryDate !== '' ? trim($primaryDate.' '.($primaryTime ?: $this->defaultPrimaryTime())) : null,
            'akad_time' => $primaryTime ?: null,
            'akad_venue' => $normalizedEventData['events']['primary']['venue'] ?: null,
            'akad_address' => $normalizedEventData['events']['primary']['address'] ?: null,
            'akad_maps_link' => $normalizedEventData['events']['primary']['maps_link'] ?: null,

            'resepsi_date' => ($secondaryEnabled && $secondaryDate !== '')
                ? trim($secondaryDate.' '.($secondaryTime ?: $this->defaultSecondaryTime()))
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
                'cover_title' => $state['cover_title'] ?? $organizerName,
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
        return 'livewire.pages.invitation.partials.tabs.events-group';
    }

    public function buildMetadata(Invitation $invitation, array $ogMeta, ?string $guestName = null): array
    {
        $organizerName = trim((string) ($invitation->eventData('organizer.name') ?: $invitation->title));
        $invitationTitle = trim((string) ($invitation->title ?? ''));
        $ogTitle = $invitationTitle !== '' ? $invitationTitle : ($this->defaultEventPrefix().' '.$organizerName);

        $guest = trim((string) $guestName);
        $inviteSentence = 'Kami mengundang Bapak/Ibu/Rekan untuk menghadiri '.$this->metadataInviteVerb().' bersama '.$organizerName.'.';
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
        $organizerName = trim((string) $invitation->eventData('organizer.name', ''));
        if ($organizerName !== '') {
            return $this->defaultEventPrefix().' '.$organizerName;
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
        $enableGift = $this->defaultEnableGift();

        $invitation = new Invitation;
        $invitation->forceFill([
            'id' => 0,
            'theme_id' => $theme?->id,
            'user_id' => 1,
            'invitation_type' => $this->type()->value,
            'title' => $this->defaultTitle(),
            'slug' => 'demo',

            'groom_name' => $eventData['organizer']['name'],
            'groom_nickname' => $eventData['organizer']['sub_name'] ?: $eventData['organizer']['name'],
            'groom_father' => $eventData['contact']['person_name'] ?: null,
            'groom_mother' => null,
            'groom_photo' => null,

            'bride_name' => '',
            'bride_nickname' => null,
            'bride_father' => null,
            'bride_mother' => null,
            'bride_photo' => null,

            'akad_date' => $demoDate.' '.$this->defaultPrimaryTime().':00',
            'akad_time' => $eventData['events']['primary']['time'],
            'akad_venue' => $eventData['events']['primary']['venue'],
            'akad_address' => $eventData['events']['primary']['address'],
            'akad_maps_link' => $eventData['events']['primary']['maps_link'],

            'resepsi_date' => $demoDate.' '.$this->defaultSecondaryTime().':00',
            'resepsi_time' => $eventData['events']['secondary']['time'],
            'resepsi_venue' => $eventData['events']['secondary']['venue'],
            'resepsi_address' => $eventData['events']['secondary']['address'],
            'resepsi_maps_link' => $eventData['events']['secondary']['maps_link'],

            'cover_image' => null,
            'background_music' => null,
            'gallery_images' => [],
            'love_story' => [],

            'bank_accounts' => $enableGift ? [
                ['bank' => 'BSI', 'account_number' => '7123456789', 'account_name' => $eventData['organizer']['name']],
                ['bank' => 'BCA', 'account_number' => '8290123456', 'account_name' => $eventData['organizer']['name']],
            ] : [],

            'is_published' => true,
            'enable_rsvp' => true,
            'enable_wishes' => true,
            'enable_gallery' => true,
            'enable_gift' => $enableGift,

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
     * Normalize rundown items, removing blank entries and capping at 12 rows.
     *
     * @return array<int, array{time: string, title: string}>
     */
    protected function normalizeRundown(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $normalized = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $time = trim((string) ($item['time'] ?? ''));
            $title = trim((string) ($item['title'] ?? ''));

            if ($time === '' && $title === '') {
                continue;
            }

            $normalized[] = [
                'time' => $time,
                'title' => $title,
            ];

            if (count($normalized) >= 12) {
                break;
            }
        }

        return $normalized;
    }

    /**
     * Format a group-event session time cleanly using the invitation's timezone.
     *
     * @param  array<string, mixed>  $session
     */
    protected function formatSessionTime(Invitation $invitation, array $session): string
    {
        $fallback = $this->defaultPrimaryTime();
        $start = trim((string) ($session['time'] ?? $fallback)) ?: $fallback;
        $end = trim((string) ($session['end_time'] ?? 'Selesai'));

        if ($end === '' || strcasecmp($end, 'selesai') === 0) {
            return $invitation->formatCustomTime($start, $fallback, true);
        }

        return $invitation->formatCustomTime($start, $fallback, false).' - '.$end;
    }
}
