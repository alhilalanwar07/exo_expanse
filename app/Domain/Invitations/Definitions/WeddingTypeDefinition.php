<?php

namespace App\Domain\Invitations\Definitions;

use App\Domain\Invitations\Contracts\InvitationTypeDefinition;
use App\Enums\InvitationType;
use App\Models\Invitation;
use App\Models\Theme;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class WeddingTypeDefinition implements InvitationTypeDefinition
{
    /** Saved with every wedding, even when the customer never picked a color. */
    public const DEFAULT_PRIMARY_COLOR = '#d97706';

    public const DEFAULT_COVER_SUBTITLE = 'The Wedding of';

    public const DEFAULT_WELCOME = 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.';

    public const DEFAULT_VERSE = 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.';

    /**
     * Text the Builder has filled in by itself and saved along with the rest, by custom style.
     * Finding it on an invitation does not mean that the couple chose it.
     */
    public const PREFILLED_TEXT = [
        'cover_subtitle' => [self::DEFAULT_COVER_SUBTITLE],
        'welcome_message' => [self::DEFAULT_WELCOME],
        'quran_verse' => [
            self::DEFAULT_VERSE,
            // An earlier translation, still stored with older invitations
            'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya. (QS. Ar-Rum: 21)',
        ],
    ];

    public function type(): InvitationType
    {
        return InvitationType::WEDDING;
    }

    public function tabs(): array
    {
        return [
            'cover' => ['label' => 'Cover', 'icon' => '🎨'],
            'mempelai' => ['label' => 'Mempelai', 'icon' => '💑'],
            'acara' => ['label' => 'Acara', 'icon' => '📅'],
            'gallery' => ['label' => 'Gallery', 'icon' => '📸'],
            'tamu' => ['label' => 'Tamu', 'icon' => '👥'],
            'settings' => ['label' => 'Settings', 'icon' => '⚙️'],
        ];
    }

    public function defaultBuilderState(string $defaultDate): array
    {
        return array_merge([
            'title' => 'Pernikahan Andi & Rina',
            'slug' => 'pernikahan-andi-rina',
            'cover_title' => 'Andi & Rina',
            'cover_subtitle' => self::DEFAULT_COVER_SUBTITLE,
            'event_date' => $defaultDate,
            'akad_date' => $defaultDate,
            'resepsi_date' => $defaultDate,
            'welcome_message' => self::DEFAULT_WELCOME,
            'hashtag_enabled' => true,
            'hashtag' => self::defaultHashtag('Andi', 'Rina', 'groom_first'),
            'turut_mengundang_enabled' => true,
            'turut_mengundang' => self::defaultTurutMengundang('Bpk. Budiman', 'Ibu Siti', 'Bpk. Ahmad', 'Ibu Dewi', 'groom_first'),
            'settings' => [
                'primary_color' => self::DEFAULT_PRIMARY_COLOR,
                'font_heading' => 'Great Vibes',
                'font_body' => 'Serif',
            ],
            'event_data' => [],
        ], $this->defaultQuoteState());
    }

    public function defaultQuoteState(): array
    {
        return [
            'quote_title' => 'WE FOUND LOVE',
            'quran_verse' => self::DEFAULT_VERSE,
            'quran_ref' => 'Q.S Ar-Rum : 21',
        ];
    }

    public static function defaultHashtag(?string $groomNickname, ?string $brideNickname, string $nameOrder = 'groom_first'): string
    {
        $groom = trim((string) $groomNickname);
        $bride = trim((string) $brideNickname);

        $first = $nameOrder === 'bride_first' ? ($bride !== '' ? $bride : 'Mempelai') : ($groom !== '' ? $groom : 'Mempelai');
        $second = $nameOrder === 'bride_first' ? ($groom !== '' ? $groom : 'Pasangan') : ($bride !== '' ? $bride : 'Pasangan');

        $slug = preg_replace('/[^A-Za-z0-9]/', '', $first.$second) ?: 'WeddingDay';

        return '#'.$slug;
    }

    public static function normalizeHashtag(?string $value, string $fallback): string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '') {
            return $fallback;
        }

        return str_starts_with($trimmed, '#') ? $trimmed : '#'.$trimmed;
    }

    /**
     * Default "Nama Penerima" for the physical gift card: the couple's nicknames
     * in the chosen name order (e.g. "Andi & Rina").
     */
    public static function defaultGiftRecipient(?string $groomNickname, ?string $brideNickname, string $nameOrder = 'groom_first'): string
    {
        $groom = trim((string) $groomNickname);
        $bride = trim((string) $brideNickname);
        $names = $nameOrder === 'bride_first' ? [$bride, $groom] : [$groom, $bride];

        return collect($names)->filter(fn ($name) => $name !== '')->implode(' & ');
    }

    /**
     * Default "Alamat Penerima" for the physical gift card: the main event address
     * (resepsi when there is no akad, otherwise akad, then resepsi), same as the themes.
     */
    public static function defaultGiftAddress(
        ?string $eventType,
        ?string $akadAddress,
        ?string $akadVenue,
        ?string $resepsiAddress,
        ?string $resepsiVenue
    ): string {
        $candidates = $eventType === 'resepsi_only'
            ? [$resepsiAddress, $resepsiVenue]
            : [$akadAddress, $akadVenue, $resepsiAddress, $resepsiVenue];

        foreach ($candidates as $candidate) {
            $value = trim((string) $candidate);
            if ($value !== '') {
                return $value;
            }
        }

        return '';
    }

    /**
     * Store a gift field only when it differs from its default, so an untouched
     * field keeps following the couple's names / event address.
     */
    protected static function giftFieldValue(mixed $value, string $default): string
    {
        $trimmed = trim((string) $value);

        return ($trimmed === '' || $trimmed === $default) ? '' : $trimmed;
    }

    /**
     * Normalize a user supplied color to "#RRGGBB", or '' when empty/invalid
     * (empty means "keep the theme's original colors").
     */
    public static function normalizeHexColor(?string $value): string
    {
        $trimmed = ltrim(trim((string) $value), '#');
        if (preg_match('/^[0-9A-Fa-f]{3}$/', $trimmed)) {
            $trimmed = preg_replace('/(.)/', '$1$1', $trimmed);
        }

        return preg_match('/^[0-9A-Fa-f]{6}$/', $trimmed) ? '#'.strtoupper($trimmed) : '';
    }

    public static function defaultTurutMengundang(
        ?string $groomFather,
        ?string $groomMother,
        ?string $brideFather,
        ?string $brideMother,
        string $nameOrder = 'groom_first'
    ): string {
        $groomParents = self::formatParentNames($groomFather, $groomMother, 'Bpk. Budiman & Ibu Siti');
        $brideParents = self::formatParentNames($brideFather, $brideMother, 'Bpk. Ahmad & Ibu Dewi');

        $groomBlock = "Keluarga Besar Mempelai Pria\n".$groomParents;
        $brideBlock = "Keluarga Besar Mempelai Wanita\n".$brideParents;

        return $nameOrder === 'bride_first'
            ? $brideBlock."\n\n".$groomBlock
            : $groomBlock."\n\n".$brideBlock;
    }

    public static function formatParentNames(?string $father, ?string $mother, string $fallback): string
    {
        $f = trim((string) $father);
        $m = trim((string) $mother);

        if ($f === '' && $m === '') {
            return $fallback;
        }

        $fFormatted = $f !== '' ? (preg_match('/^(bpk|bapak|h\.|hj\.|prof\.|dr\.)/i', $f) ? $f : 'Bpk. '.$f) : '';
        $mFormatted = $m !== '' ? (preg_match('/^(ibu|ny\.|hj\.|prof\.|dr\.)/i', $m) ? $m : 'Ibu '.$m) : '';

        return collect([$fFormatted, $mFormatted])->filter()->implode(' & ');
    }

    public function validationRules(?int $invitationId = null): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:invitations,slug'.($invitationId ? ','.$invitationId : ''),
            'timezone' => 'required|in:WIB,WITA,WIT',
            'hashtag_enabled' => 'boolean',
            'hashtag' => 'nullable|string|max:80',
            'turut_mengundang_enabled' => 'boolean',
            'turut_mengundang' => 'nullable|string|max:2000',
            'text_color' => ['nullable', 'string', 'regex:/^#?([0-9A-Fa-f]{3}|[0-9A-Fa-f]{6})$/'],
            'photobooth_enabled' => 'boolean',
            'photobooth_frame' => 'nullable|string|max:255',
            'gift_address_enabled' => 'boolean',
            'gift_recipient' => 'nullable|string|max:150',
            'gift_address' => 'nullable|string|max:500',
        ];
    }

    public function validationAttributes(): array
    {
        return [
            'title' => 'Judul undangan',
            'slug' => 'URL / Slug',
            'timezone' => 'Zona waktu',
            'hashtag' => 'Hashtag pernikahan',
            'turut_mengundang' => 'Daftar turut mengundang',
            'text_color' => 'Warna tulisan',
            'gift_recipient' => 'Nama penerima kado',
            'gift_address' => 'Alamat kirim kado',
        ];
    }

    public function hydrateBuilderState(Invitation $invitation): array
    {
        $styles = is_array($invitation->custom_styles) ? $invitation->custom_styles : [];
        $nameOrder = (string) ($styles['name_order'] ?? 'groom_first');

        $defaultHashtag = self::defaultHashtag($invitation->groom_nickname, $invitation->bride_nickname, $nameOrder);
        $storedHashtag = trim((string) ($styles['hashtag'] ?? ''));

        $defaultTurutMengundang = self::defaultTurutMengundang(
            $invitation->groom_father,
            $invitation->groom_mother,
            $invitation->bride_father,
            $invitation->bride_mother,
            $nameOrder
        );
        $storedTurutMengundang = trim((string) ($styles['turut_mengundang'] ?? ''));

        return [
            'event_data' => is_array($invitation->event_data) ? $invitation->event_data : [],
            'hashtag_enabled' => array_key_exists('hashtag_enabled', $styles) ? (bool) $styles['hashtag_enabled'] : true,
            'hashtag' => $storedHashtag !== '' ? $storedHashtag : $defaultHashtag,
            'turut_mengundang_enabled' => array_key_exists('turut_mengundang_enabled', $styles) ? (bool) $styles['turut_mengundang_enabled'] : true,
            'turut_mengundang' => $storedTurutMengundang !== '' ? $storedTurutMengundang : $defaultTurutMengundang,
            'text_color' => self::normalizeHexColor($styles['text_color'] ?? ''),
            'background_photo' => ! empty($styles['background_image']) ? (string) $styles['background_image'] : null,
            'photobooth_enabled' => array_key_exists('photobooth_enabled', $styles) ? (bool) $styles['photobooth_enabled'] : true,
            'photobooth_frame' => ! empty($styles['photobooth_frame']) ? (string) $styles['photobooth_frame'] : null,
            'gift_address_enabled' => array_key_exists('gift_address_enabled', $styles) ? (bool) $styles['gift_address_enabled'] : true,
            'gift_recipient' => trim((string) ($styles['gift_recipient'] ?? '')) !== ''
                ? trim((string) $styles['gift_recipient'])
                : self::defaultGiftRecipient($invitation->groom_nickname, $invitation->bride_nickname, $nameOrder),
            'gift_address' => trim((string) ($styles['gift_address'] ?? '')) !== ''
                ? trim((string) $styles['gift_address'])
                : self::defaultGiftAddress(
                    $styles['event_type'] ?? null,
                    $invitation->akad_address,
                    $invitation->akad_venue,
                    $invitation->resepsi_address,
                    $invitation->resepsi_venue
                ),
            'groom_photo_source' => ! empty($styles['groom_photo_source']) ? (string) $styles['groom_photo_source'] : null,
            'bride_photo_source' => ! empty($styles['bride_photo_source']) ? (string) $styles['bride_photo_source'] : null,
            'quote_photo_source' => ! empty($styles['quote_image_source']) ? (string) $styles['quote_image_source'] : null,
            'cover_photo_source' => ! empty($styles['cover_image_source']) ? (string) $styles['cover_image_source'] : null,
        ];
    }

    public function buildPersistencePayload(array $state, ?Invitation $existing = null): array
    {
        $eventType = $state['event_type'] ?? 'both';
        $akadDate = $state['akad_date'] ?? '';
        $akadTime = $state['akad_time'] ?? '';
        $resepsiDate = $state['resepsi_date'] ?? '';
        $resepsiTime = $state['resepsi_time'] ?? '';
        $timezone = in_array($state['timezone'] ?? 'WIB', ['WIB', 'WITA', 'WIT'], true) ? $state['timezone'] : 'WIB';
        $nameOrder = (string) ($state['name_order'] ?? 'groom_first');

        $hashtagEnabled = (bool) ($state['hashtag_enabled'] ?? true);
        $defaultHashtag = self::defaultHashtag($state['groom_nickname'] ?? null, $state['bride_nickname'] ?? null, $nameOrder);
        $hashtagValue = $hashtagEnabled
            ? self::normalizeHashtag($state['hashtag'] ?? '', $defaultHashtag)
            : trim((string) ($state['hashtag'] ?? ''));

        $turutMengundangEnabled = (bool) ($state['turut_mengundang_enabled'] ?? true);
        $defaultTurutMengundang = self::defaultTurutMengundang(
            $state['groom_father'] ?? null,
            $state['groom_mother'] ?? null,
            $state['bride_father'] ?? null,
            $state['bride_mother'] ?? null,
            $nameOrder
        );
        $turutMengundangTrimmed = trim((string) ($state['turut_mengundang'] ?? ''));
        $turutMengundangValue = $turutMengundangEnabled
            ? ($turutMengundangTrimmed !== '' ? $turutMengundangTrimmed : $defaultTurutMengundang)
            : $turutMengundangTrimmed;

        return [
            'invitation_type' => InvitationType::WEDDING->value,
            'title' => $state['title'],
            'slug' => $state['slug'],
            'theme_id' => $state['theme_id'],

            // Couple
            'groom_name' => $state['groom_name'],
            'groom_nickname' => $state['groom_nickname'],
            'groom_father' => $state['groom_father'],
            'groom_mother' => $state['groom_mother'],
            'groom_photo' => $state['groom_photo'],
            'instagram_groom' => $state['groom_instagram'],

            'bride_name' => $state['bride_name'],
            'bride_nickname' => $state['bride_nickname'],
            'bride_father' => $state['bride_father'],
            'bride_mother' => $state['bride_mother'],
            'bride_photo' => $state['bride_photo'],
            'instagram_bride' => $state['bride_instagram'],

            // Events
            'akad_date' => ($eventType === 'resepsi_only' || empty($akadDate))
                ? null
                : trim($akadDate.' '.($akadTime ?: '08:00')),
            'akad_time' => $eventType === 'resepsi_only' ? null : $akadTime,
            'akad_venue' => $eventType === 'resepsi_only' ? null : ($state['akad_venue'] ?? null),
            'akad_address' => $eventType === 'resepsi_only' ? null : ($state['akad_address'] ?? null),
            'akad_maps_link' => $eventType === 'resepsi_only' ? null : ($state['akad_maps_link'] ?? null),

            'resepsi_date' => ($eventType === 'akad_only' || empty($resepsiDate))
                ? null
                : trim($resepsiDate.' '.($resepsiTime ?: '11:00')),
            'resepsi_time' => $eventType === 'akad_only' ? null : $resepsiTime,
            'resepsi_venue' => $eventType === 'akad_only' ? null : ($state['resepsi_venue'] ?? null),
            'resepsi_address' => $eventType === 'akad_only' ? null : ($state['resepsi_address'] ?? null),
            'resepsi_maps_link' => $eventType === 'akad_only' ? null : ($state['resepsi_maps_link'] ?? null),

            // Media & Content
            'cover_image' => $state['cover_photo'],
            'background_music' => (($state['music_enabled'] ?? false) && empty($state['music_id'])) ? (($state['music_url'] ?? null) ?: null) : null,
            'music_id' => ($state['music_enabled'] ?? false) ? (($state['music_id'] ?? null) ?: null) : null,
            'love_story' => $state['love_story'] ?? [],
            'bank_accounts' => ($state['gift_enabled'] ?? false) ? ($state['bank_accounts'] ?? []) : null,

            // Settings Columns
            'enable_rsvp' => (bool) ($state['rsvp_enabled'] ?? true),
            'enable_wishes' => (bool) ($state['wishes_enabled'] ?? true),
            'enable_gallery' => (bool) ($state['gallery_enabled'] ?? true),
            'enable_gift' => (bool) ($state['gift_enabled'] ?? false),
            'is_published' => $existing?->is_published ?? false,

            // JSON Columns
            'custom_colors' => [
                'primary' => $state['settings']['primary_color'] ?? self::DEFAULT_PRIMARY_COLOR,
            ],
            'custom_styles' => array_merge($existing?->custom_styles ?? [], [
                'name_order' => $nameOrder,
                'groom_child_order' => trim((string) ($state['groom_child_order'] ?? '')) !== '' ? trim((string) $state['groom_child_order']) : 'Putra Pertama Dari',
                'bride_child_order' => trim((string) ($state['bride_child_order'] ?? '')) !== '' ? trim((string) $state['bride_child_order']) : 'Putri Pertama Dari',
                'event_type' => $eventType,
                'timezone' => $timezone,
                'event_date' => $state['event_date'] ?? '',
                'cover_title' => $state['cover_title'] ?? '',
                'cover_subtitle' => $state['cover_subtitle'] ?? '',
                'maps_embed' => $state['maps_embed'] ?? '',
                'welcome_message' => $state['welcome_message'] ?? '',
                'quote_title' => $state['quote_title'] ?? '',
                'quran_verse' => $state['quran_verse'] ?? '',
                'quran_ref' => $state['quran_ref'] ?? '',
                'quote_image' => $state['quote_photo'] ?? null,
                'countdown_enabled' => (bool) ($state['countdown_enabled'] ?? true),
                'hashtag_enabled' => $hashtagEnabled,
                'hashtag' => $hashtagValue,
                'turut_mengundang_enabled' => $turutMengundangEnabled,
                'turut_mengundang' => $turutMengundangValue,
                'text_color' => self::normalizeHexColor($state['text_color'] ?? ''),
                'background_image' => ! empty($state['background_photo']) ? (string) $state['background_photo'] : null,
                'photobooth_enabled' => (bool) ($state['photobooth_enabled'] ?? true),
                'photobooth_frame' => ! empty($state['photobooth_frame']) ? (string) $state['photobooth_frame'] : null,
                'gift_address_enabled' => (bool) ($state['gift_address_enabled'] ?? true),
                'gift_recipient' => self::giftFieldValue(
                    $state['gift_recipient'] ?? '',
                    self::defaultGiftRecipient($state['groom_nickname'] ?? null, $state['bride_nickname'] ?? null, $nameOrder)
                ),
                'gift_address' => self::giftFieldValue(
                    $state['gift_address'] ?? '',
                    self::defaultGiftAddress(
                        $eventType,
                        $state['akad_address'] ?? null,
                        $state['akad_venue'] ?? null,
                        $state['resepsi_address'] ?? null,
                        $state['resepsi_venue'] ?? null
                    )
                ),
                'groom_photo_source' => ! empty($state['groom_photo_source']) ? (string) $state['groom_photo_source'] : null,
                'bride_photo_source' => ! empty($state['bride_photo_source']) ? (string) $state['bride_photo_source'] : null,
                'quote_image_source' => ! empty($state['quote_photo_source']) ? (string) $state['quote_photo_source'] : null,
                'cover_image_source' => ! empty($state['cover_photo_source']) ? (string) $state['cover_photo_source'] : null,
            ]),
            'custom_fonts' => [
                'heading' => $state['settings']['font_heading'] ?? null,
                'body' => $state['settings']['font_body'] ?? null,
            ],
            'event_data' => $existing?->event_data,
        ];
    }

    public function profileTabView(): ?string
    {
        return null;
    }

    public function eventTabView(): ?string
    {
        return null;
    }

    public function buildMetadata(Invitation $invitation, array $ogMeta, ?string $guestName = null): array
    {
        $order = $invitation->custom_styles['name_order'] ?? 'groom_first';
        $groomOrBride = $order === 'bride_first'
            ? $invitation->bride_nickname.' & '.$invitation->groom_nickname
            : $invitation->groom_nickname.' & '.$invitation->bride_nickname;

        $invitationTitle = trim((string) ($invitation->title ?? ''));
        $ogTitle = $invitationTitle !== '' ? $invitationTitle : ('The Wedding of '.$groomOrBride);
        $guest = trim((string) $guestName);
        $inviteSentence = 'Kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan '.$groomOrBride.'.';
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
        if ($invitation->groom_name && $invitation->bride_name) {
            $styles = $invitation->custom_styles ?? [];
            $order = $styles['name_order'] ?? 'groom_first';
            $first = $order === 'bride_first' ? $invitation->bride_name : $invitation->groom_name;
            $second = $order === 'bride_first' ? $invitation->groom_name : $invitation->bride_name;

            return "The Wedding of {$first} dan {$second}";
        }

        return (string) $invitation->title;
    }

    public function buildShareEventBlocks(Invitation $invitation): array
    {
        $eventType = $invitation->event_type;
        $blocks = [];

        if (in_array($eventType, ['akad_only', 'both'], true) && $invitation->akad_date) {
            $blocks[] = [
                'title' => 'Pada: Akad Pernikahan',
                'date' => $invitation->akad_date,
                'time_formatted' => $invitation->formatEventTime('akad', true),
                'address' => $invitation->akad_address ?: $invitation->akad_venue,
            ];
        }

        if (in_array($eventType, ['resepsi_only', 'both'], true) && $invitation->resepsi_date) {
            $blocks[] = [
                'title' => 'Pada: Resepsi Pernikahan',
                'date' => $invitation->resepsi_date,
                'time_formatted' => $invitation->formatEventTime('resepsi', true),
                'address' => $invitation->resepsi_address ?: $invitation->resepsi_venue,
            ];
        }

        return $blocks;
    }

    public function buildDemoInvitation(?Theme $theme = null): Invitation
    {
        $invitation = new Invitation;
        $invitation->forceFill([
            'id' => 0,
            'theme_id' => $theme?->id,
            'user_id' => 1,
            'invitation_type' => InvitationType::WEDDING->value,
            'title' => 'Undangan Pernikahan Arya & Sari',
            'slug' => 'demo',

            'groom_name' => 'Arya Kusuma Wijaya',
            'groom_nickname' => 'Arya',
            'groom_father' => 'Bapak Hendra Wijaya',
            'groom_mother' => 'Ibu Ratna Sari',
            'groom_photo' => null,

            'bride_name' => 'Sari Permata Dewi',
            'bride_nickname' => 'Sari',
            'bride_father' => 'Bapak Darmawan Dewi',
            'bride_mother' => 'Ibu Kartini Dewi',
            'bride_photo' => null,

            'akad_date' => now()->addMonths(2)->format('Y-m-d'),
            'akad_time' => '08:00',
            'akad_venue' => 'Kediaman Mempelai Wanita',
            'akad_address' => 'Jl. Taman Wijaya Kusuma, Jakarta Pusat',
            'akad_maps_link' => 'https://maps.google.com',

            'resepsi_date' => now()->addMonths(2)->format('Y-m-d'),
            'resepsi_time' => '11:00',
            'resepsi_venue' => 'Balai Kartini Grand Ballroom',
            'resepsi_address' => 'Jl. Gatot Subroto Kav.37, Jakarta Selatan',
            'resepsi_maps_link' => 'https://maps.google.com',

            'cover_image' => null,
            'background_music' => null,
            'gallery_images' => [],

            'love_story' => [
                ['title' => 'Pertama Bertemu', 'date' => '2020', 'story' => 'Kami pertama kali bertemu di sebuah acara kampus. Senyuman hangat menjadi awal dari segalanya.'],
                ['title' => 'Mulai Dekat', 'date' => '2021', 'story' => 'Dari pertemanan biasa, kami mulai sering menghabiskan waktu bersama dan merasa ada yang spesial.'],
                ['title' => 'Lamaran', 'date' => '2025', 'story' => 'Dengan penuh keyakinan dan doa, kami memutuskan untuk melangkah ke jenjang pernikahan.'],
            ],

            'bank_accounts' => [
                ['bank' => 'BCA', 'account_number' => '1234567890', 'account_name' => 'Arya Kusuma Wijaya'],
                ['bank' => 'Mandiri', 'account_number' => '0987654321', 'account_name' => 'Sari Permata Dewi'],
            ],

            'is_published' => true,
            'enable_rsvp' => true,
            'enable_wishes' => true,
            'enable_gallery' => true,
            'enable_gift' => true,

            'custom_colors' => [],
            'custom_fonts' => [],
            'custom_styles' => ['name_order' => 'groom_first'],
            'event_data' => [],
        ]);

        $invitation->setRelation('theme', $theme);
        $invitation->setRelation('wishes', collect([]));
        $invitation->setRelation('guests', collect([]));
        $invitation->setRelation('photos', collect([]));

        return $invitation;
    }

    public function buildDemoWishes(): Collection
    {
        return collect([
            (object) [
                'id' => 'demo-1',
                'name' => 'Rizky Pratama',
                'attendance_status' => 'confirmed',
                'pax' => 2,
                'message' => 'Selamat menempuh hidup baru! Semoga menjadi keluarga sakinah, mawaddah, warahmah.',
                'created_at' => Carbon::now()->subMinutes(15),
            ],
            (object) [
                'id' => 'demo-2',
                'name' => 'Nadia Putri',
                'attendance_status' => 'confirmed',
                'pax' => 1,
                'message' => 'Barakallahu lakuma wa baraka alaikuma. Bahagia selalu dunia akhirat!',
                'created_at' => Carbon::now()->subHours(3),
            ],
            (object) [
                'id' => 'demo-3',
                'name' => 'Hendra Wijaya',
                'attendance_status' => 'tentative',
                'pax' => 1,
                'message' => 'Semoga acara akad dan resepsi berjalan lancar penuh keberkahan.',
                'created_at' => Carbon::now()->subDays(1),
            ],
        ]);
    }
}
