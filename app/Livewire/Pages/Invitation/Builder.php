<?php

namespace App\Livewire\Pages\Invitation;

use App\Domain\Invitations\Contracts\InvitationTypeDefinition;
use App\Domain\Invitations\Definitions\WeddingTypeDefinition;
use App\Domain\Invitations\InvitationTypeRegistry;
use App\Enums\InvitationType;
use App\Models\BackgroundMusic;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationPhoto;
use App\Models\Theme;
use App\Services\GuestImportService;
use App\Services\GuestService;
use App\Services\ImageService;
use App\Services\InvitationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Buat Undangan')]
class Builder extends Component
{
    use WithFileUploads;

    public ?int $invitationId = null;

    // ==================
    // TAB 1: COVER
    // ==================

    #[Validate('required|string|max:255')]
    public string $title = 'Pernikahan Andi & Rina';

    #[Validate('required|string|max:255')]
    public string $slug = 'pernikahan-andi-rina';

    public string $cover_title = 'Andi & Rina';

    public string $cover_subtitle = 'The Wedding of';

    public ?string $cover_photo = null;

    // ==================
    // TAB 2: MEMPELAI / PROFIL ACARA
    // ==================

    public string $type = 'wedding';

    /** @var array<string, mixed> */
    public array $event_data = [];

    public string $name_order = 'groom_first';

    // Mempelai Pria
    #[Validate('required|string|max:255', as: 'Nama mempelai pria')]
    public string $groom_name = 'Andi Prasetyo, S.Kom';

    public string $groom_nickname = 'Andi';

    public string $groom_father = 'Bpk. Budiman';

    public string $groom_mother = 'Ibu Siti';

    public string $groom_instagram = 'andi.prasetyo';

    public string $groom_child_order = 'Putra Pertama Dari';

    public ?string $groom_photo = null;

    // Mempelai Wanita
    #[Validate('required|string|max:255', as: 'Nama mempelai wanita')]
    public string $bride_name = 'Rina Wulandari, S.Pd';

    public string $bride_nickname = 'Rina';

    public string $bride_father = 'Bpk. Ahmad';

    public string $bride_mother = 'Ibu Dewi';

    public string $bride_instagram = 'rina.wulandari';

    public string $bride_child_order = 'Putri Pertama Dari';

    public ?string $bride_photo = null;

    // ==================
    // TAB 3: ACARA
    // ==================

    public string $event_type = 'both'; // both, akad_only, resepsi_only

    #[Validate('required|in:WIB,WITA,WIT', as: 'Zona waktu')]
    public string $timezone = 'WIB';

    #[Validate('required|date', as: 'Tanggal acara')]
    public string $event_date = '2026-06-15';

    // Akad
    public string $akad_date = '2026-06-15';

    public string $akad_time = '08:00';

    public string $akad_venue = 'Masjid Al-Ikhlas';

    public string $akad_address = 'Jl. Merdeka No. 123, Jakarta Selatan';

    // Resepsi
    public string $resepsi_date = '2026-06-15';

    public string $resepsi_time = '11:00';

    public string $resepsi_venue = 'Gedung Serbaguna Mawar';

    public string $resepsi_address = 'Jl. Mawar No. 456, Jakarta Selatan';

    // Maps
    public string $akad_maps_link = 'https://maps.google.com/?q=-6.2088,106.8456';

    public string $resepsi_maps_link = 'https://maps.google.com/?q=-6.2088,106.8456';

    public string $maps_embed = '';

    // ==================
    // TAB 5: SETTINGS
    // ==================

    #[Validate('required|exists:themes,id', as: 'Tema')]
    public ?int $theme_id = 1;

    // Music
    public bool $music_enabled = false;

    public ?int $music_id = null;

    // Kept $music_url for legacy backward compatibility logic
    public ?string $music_url = null;

    // Gift/Angpao
    public bool $gift_enabled = false;

    public array $bank_accounts = [];

    // Feature Toggles
    public bool $countdown_enabled = true;

    public bool $rsvp_enabled = true;

    public bool $wishes_enabled = true;

    public bool $gallery_enabled = true;

    // Combined toggle for RSVP & Wishes (syncs both)
    public bool $rsvp_wishes_enabled = true;

    // When rsvp_wishes_enabled is updated, sync both underlying properties
    public function updatedRsvpWishesEnabled(bool $value): void
    {
        $this->rsvp_enabled = $value;
        $this->wishes_enabled = $value;
    }

    // Optional Wedding Sections: Hashtag & Turut Mengundang
    public bool $hashtag_enabled = true;

    public string $hashtag = '#AndiRina';

    public bool $turut_mengundang_enabled = true;

    public string $turut_mengundang = '';

    // Optional Wedding Appearance: custom text color & background photo
    public string $text_color = '';

    public ?string $background_photo = null;

    public $backgroundPhotoUpload = null;

    // Guest photobooth (camera + invitation frame) on supporting themes
    public bool $photobooth_enabled = true;

    // Optional custom photobooth frame: transparent PNG/WebP drawn over the guest photo (set only by the upload handler)
    #[Locked]
    public ?string $photobooth_frame = null;

    public $photoboothFrameUpload = null;

    // Physical gift card (wedding): recipient & address, prefilled with defaults
    public bool $gift_address_enabled = true;

    public string $gift_recipient = '';

    public string $gift_address = '';

    // Uncropped original behind a cropped photo (gallery photo or original upload)
    public ?string $groom_photo_source = null;

    public ?string $bride_photo_source = null;

    public ?string $quote_photo_source = null;

    public ?string $cover_photo_source = null;

    /**
     * Single-photo targets that can be picked from the gallery and cropped:
     * photo property, original-source property, storage directory, error key.
     */
    protected const CROP_TARGETS = [
        'groom' => ['photo' => 'groom_photo', 'source' => 'groom_photo_source', 'dir' => 'invitations/mempelai', 'error' => 'groom_photo'],
        'bride' => ['photo' => 'bride_photo', 'source' => 'bride_photo_source', 'dir' => 'invitations/mempelai', 'error' => 'bride_photo'],
        'quote' => ['photo' => 'quote_photo', 'source' => 'quote_photo_source', 'dir' => 'invitations/quotes', 'error' => 'quotePhotoUpload'],
        'cover' => ['photo' => 'cover_photo', 'source' => 'cover_photo_source', 'dir' => 'invitations/covers', 'error' => 'coverPhotoUpload'],
    ];

    public function resetGiftRecipientDefault(): void
    {
        $this->gift_recipient = WeddingTypeDefinition::defaultGiftRecipient(
            $this->groom_nickname,
            $this->bride_nickname,
            $this->name_order
        );
    }

    public function resetGiftAddressDefault(): void
    {
        $this->gift_address = WeddingTypeDefinition::defaultGiftAddress(
            $this->event_type,
            $this->akad_address,
            $this->akad_venue,
            $this->resepsi_address,
            $this->resepsi_venue
        );
    }

    public function applyTextColorPreset(string $hex): void
    {
        $this->text_color = WeddingTypeDefinition::normalizeHexColor($hex);
    }

    public function updatedHashtagEnabled(bool $value): void
    {
        if ($value && trim($this->hashtag) === '') {
            $this->resetHashtagDefault();
        }
    }

    public function resetHashtagDefault(): void
    {
        $this->hashtag = WeddingTypeDefinition::defaultHashtag(
            $this->groom_nickname,
            $this->bride_nickname,
            $this->name_order
        );
    }

    public function updatedTurutMengundangEnabled(bool $value): void
    {
        if ($value && trim($this->turut_mengundang) === '') {
            $this->resetTurutMengundangDefault();
        }
    }

    public function resetTurutMengundangDefault(): void
    {
        $this->turut_mengundang = WeddingTypeDefinition::defaultTurutMengundang(
            $this->groom_father,
            $this->groom_mother,
            $this->bride_father,
            $this->bride_mother,
            $this->name_order
        );
    }

    // JSON Settings (New Flexible Config)
    public array $settings = [
        'primary_color' => '#d97706', // Default Gold
        'font_heading' => 'Great Vibes',
        'font_body' => 'Serif',
    ];

    // Messages & Quote
    public string $welcome_message = 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.';

    public string $quote_title = 'WE FOUND LOVE';

    public string $quran_verse = 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.';

    public string $quran_ref = 'Q.S Ar-Rum : 21';

    public ?string $quote_photo = null;

    // Love Story
    public array $love_story = [];

    // Component Specific Properties
    #[Url]
    public string $tab = 'cover';

    public array $photos = [];

    public array $existingPhotos = [];

    public $coverPhotoUpload = null;

    public $quotePhotoUpload = null;

    /** @var array<int, mixed> Pending photo uploads per love story item, keyed by story index. */
    public array $loveStoryPhotoUploads = [];

    public $groomPhotoUpload = null;

    public $bridePhotoUpload = null;

    public $childPhotoUpload = null;

    public $celebrantPhotoUpload = null;

    public $musicUpload = null;

    public string $guestInput = '';

    public $guestFile = null;

    public array $guests = [];

    public array $tabs = [
        'cover' => ['label' => 'Cover', 'icon' => '🎨'],
        'mempelai' => ['label' => 'Mempelai', 'icon' => '💑'],
        'acara' => ['label' => 'Acara', 'icon' => '📅'],
        'gallery' => ['label' => 'Gallery', 'icon' => '📸'],
        'tamu' => ['label' => 'Tamu', 'icon' => '👥'],
        'settings' => ['label' => 'Settings', 'icon' => '⚙️'],
    ];

    public function mount(?int $id = null): void
    {
        if ($id) {
            $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
            $this->invitationId = $id;
            $this->type = $invitation->invitationType()->value;
            $this->tabs = $this->typeDefinition()->tabs();

            // Hydrate properties
            $this->mountInvitation($invitation);
            $this->loadExistingPhotos($invitation);
            $this->loadGuests($invitation);
        } else {
            $requestedType = InvitationType::resolve(request('type'));
            if (! $requestedType->isAvailable()) {
                $requestedType = InvitationType::WEDDING;
            }
            $this->type = $requestedType->value;

            $definition = $this->typeDefinition();
            $this->tabs = $definition->tabs();

            $defaultDate = date('Y-m-d', strtotime('+1 month'));
            $defaults = $definition->defaultBuilderState($defaultDate);

            foreach ($defaults as $key => $value) {
                if (property_exists($this, $key)) {
                    $this->{$key} = $value;
                }
            }

            $requestedThemeSlug = is_string(request('theme')) ? trim(request('theme')) : '';
            $defaultTheme = null;

            if ($requestedThemeSlug !== '') {
                $defaultTheme = Theme::where('is_active', true)
                    ->forType($this->type)
                    ->where('slug', $requestedThemeSlug)
                    ->first();
            }

            if (! $defaultTheme) {
                $defaultTheme = Theme::where('is_active', true)
                    ->forType($this->type)
                    ->orderBy('name')
                    ->first();
            }

            $this->theme_id = $defaultTheme?->id;
        }
    }

    protected function mountInvitation(Invitation $invitation): void
    {
        // Basic
        $this->title = $invitation->title ?? 'Untitled Invitation';
        $this->slug = $invitation->slug ?? Str::slug($this->title);
        $this->cover_photo = $invitation->cover_image;
        $styles = $invitation->custom_styles ?? [];
        $this->name_order = $styles['name_order'] ?? 'groom_first';
        $this->event_type = $styles['event_type'] ?? 'both';
        $this->timezone = $invitation->timezone;
        $this->event_date = $styles['event_date']
            ?? ($this->event_type === 'resepsi_only'
                ? $invitation->resepsi_date?->format('Y-m-d')
                : ($invitation->akad_date?->format('Y-m-d') ?? $invitation->resepsi_date?->format('Y-m-d') ?? date('Y-m-d')));

        $this->theme_id = $invitation->theme_id;

        // Settings (Columns & Derived)
        $this->music_enabled = ! empty($invitation->background_music) || ! empty($invitation->music_id);
        $this->music_url = $invitation->getRawOriginal('background_music');
        $this->music_id = $invitation->music_id;

        $this->bank_accounts = $invitation->bank_accounts ?? [];
        $this->gift_enabled = ! empty($this->bank_accounts);

        $this->rsvp_enabled = $invitation->enable_rsvp ?? true;
        $this->wishes_enabled = $invitation->enable_wishes ?? true;
        $this->rsvp_wishes_enabled = $this->rsvp_enabled && $this->wishes_enabled;
        $this->gallery_enabled = $invitation->enable_gallery ?? true;
        $this->gift_enabled = $invitation->enable_gift ?? false;

        // JSON Settings (handled below)
        $this->countdown_enabled = $invitation->custom_styles['countdown_enabled'] ?? true;

        // Settings (JSON)
        $this->cover_title = $styles['cover_title'] ?? '';
        $this->cover_subtitle = $styles['cover_subtitle'] ?? '';
        $this->akad_maps_link = $invitation->akad_maps_link ?? '';
        $this->resepsi_maps_link = $invitation->resepsi_maps_link ?? '';
        $this->maps_embed = $styles['maps_embed'] ?? '';
        $this->welcome_message = (isset($styles['welcome_message']) && trim((string) $styles['welcome_message']) !== '')
            ? $styles['welcome_message']
            : $this->welcome_message;
        $this->quote_title = (isset($styles['quote_title']) && trim((string) $styles['quote_title']) !== '')
            ? $styles['quote_title']
            : 'WE FOUND LOVE';
        $this->quran_verse = (isset($styles['quran_verse']) && trim((string) $styles['quran_verse']) !== '')
            ? $styles['quran_verse']
            : $this->quran_verse;
        $this->quran_ref = array_key_exists('quran_ref', $styles)
            ? (string) ($styles['quran_ref'] ?? '')
            : 'Q.S Ar-Rum : 21';
        $this->quote_photo = $styles['quote_image'] ?? null;

        // Colors/Fonts
        $this->settings['primary_color'] = $invitation->custom_colors['primary'] ?? '#d97706';

        // Groom
        $this->groom_name = $invitation->groom_name ?? '';
        $this->groom_nickname = $invitation->groom_nickname ?? '';
        $this->groom_father = $invitation->groom_father ?? '';
        $this->groom_mother = $invitation->groom_mother ?? '';
        $this->groom_instagram = $invitation->instagram_groom ?? '';
        $this->groom_child_order = (isset($styles['groom_child_order']) && trim((string) $styles['groom_child_order']) !== '')
            ? $styles['groom_child_order']
            : 'Putra Pertama Dari';
        $this->groom_photo = $invitation->groom_photo;

        // Bride
        $this->bride_name = $invitation->bride_name ?? '';
        $this->bride_nickname = $invitation->bride_nickname ?? '';
        $this->bride_father = $invitation->bride_father ?? '';
        $this->bride_mother = $invitation->bride_mother ?? '';
        $this->bride_instagram = $invitation->instagram_bride ?? '';
        $this->bride_child_order = (isset($styles['bride_child_order']) && trim((string) $styles['bride_child_order']) !== '')
            ? $styles['bride_child_order']
            : 'Putri Pertama Dari';
        $this->bride_photo = $invitation->bride_photo;

        // Akad
        $this->akad_date = $invitation->akad_date?->format('Y-m-d') ?? '';
        $this->akad_time = $invitation->akad_time ?: ($invitation->akad_date && $invitation->akad_date->format('H:i') !== '00:00' ? $invitation->akad_date->format('H:i') : '');
        $this->akad_venue = $invitation->akad_venue ?? '';
        $this->akad_address = $invitation->akad_address ?? '';

        // Resepsi
        $this->resepsi_date = $invitation->resepsi_date?->format('Y-m-d') ?? '';
        $this->resepsi_time = $invitation->resepsi_time ?: ($invitation->resepsi_date && $invitation->resepsi_date->format('H:i') !== '00:00' ? $invitation->resepsi_date->format('H:i') : '');
        $this->resepsi_venue = $invitation->resepsi_venue ?? '';
        $this->resepsi_address = $invitation->resepsi_address ?? '';

        // Love Story
        $this->love_story = $invitation->love_story ?? [];

        // Hydrate type-specific state (e.g. Aqiqah / Khitan event_data & defaults)
        foreach ($this->typeDefinition()->hydrateBuilderState($invitation) as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }
    }

    public function invitationType(): InvitationType
    {
        return InvitationType::resolve($this->type);
    }

    public function typeDefinition(): InvitationTypeDefinition
    {
        return app(InvitationTypeRegistry::class)->forType($this->type);
    }

    protected function collectBuilderState(): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'theme_id' => $this->theme_id,
            'cover_title' => $this->cover_title,
            'cover_subtitle' => $this->cover_subtitle,
            'cover_photo' => $this->cover_photo,
            'name_order' => $this->name_order,
            'groom_name' => $this->groom_name,
            'groom_nickname' => $this->groom_nickname,
            'groom_father' => $this->groom_father,
            'groom_mother' => $this->groom_mother,
            'groom_instagram' => $this->groom_instagram,
            'groom_child_order' => $this->groom_child_order,
            'groom_photo' => $this->groom_photo,
            'bride_name' => $this->bride_name,
            'bride_nickname' => $this->bride_nickname,
            'bride_father' => $this->bride_father,
            'bride_mother' => $this->bride_mother,
            'bride_instagram' => $this->bride_instagram,
            'bride_child_order' => $this->bride_child_order,
            'bride_photo' => $this->bride_photo,
            'event_type' => $this->event_type,
            'timezone' => $this->timezone,
            'event_date' => $this->event_date,
            'akad_date' => $this->akad_date,
            'akad_time' => $this->akad_time,
            'akad_venue' => $this->akad_venue,
            'akad_address' => $this->akad_address,
            'akad_maps_link' => $this->akad_maps_link,
            'resepsi_date' => $this->resepsi_date,
            'resepsi_time' => $this->resepsi_time,
            'resepsi_venue' => $this->resepsi_venue,
            'resepsi_address' => $this->resepsi_address,
            'resepsi_maps_link' => $this->resepsi_maps_link,
            'maps_embed' => $this->maps_embed,
            'music_enabled' => $this->music_enabled,
            'music_id' => $this->music_id,
            'music_url' => $this->music_url,
            'gift_enabled' => $this->gift_enabled,
            'bank_accounts' => $this->bank_accounts,
            'countdown_enabled' => $this->countdown_enabled,
            'hashtag_enabled' => $this->hashtag_enabled,
            'hashtag' => $this->hashtag,
            'text_color' => $this->text_color,
            'background_photo' => $this->background_photo,
            'photobooth_enabled' => $this->photobooth_enabled,
            'photobooth_frame' => $this->photobooth_frame,
            'gift_address_enabled' => $this->gift_address_enabled,
            'gift_recipient' => $this->gift_recipient,
            'gift_address' => $this->gift_address,
            'groom_photo_source' => $this->groom_photo_source,
            'bride_photo_source' => $this->bride_photo_source,
            'quote_photo_source' => $this->quote_photo_source,
            'cover_photo_source' => $this->cover_photo_source,
            'turut_mengundang_enabled' => $this->turut_mengundang_enabled,
            'turut_mengundang' => $this->turut_mengundang,
            'rsvp_enabled' => $this->rsvp_enabled,
            'wishes_enabled' => $this->wishes_enabled,
            'gallery_enabled' => $this->gallery_enabled,
            'settings' => $this->settings,
            'welcome_message' => $this->welcome_message,
            'quote_title' => $this->quote_title,
            'quran_verse' => $this->quran_verse,
            'quran_ref' => $this->quran_ref,
            'quote_photo' => $this->quote_photo,
            'love_story' => $this->love_story,
            'event_data' => $this->event_data,
        ];
    }

    protected function prepareInvitationData(): array
    {
        return $this->typeDefinition()->buildPersistencePayload(
            $this->collectBuilderState(),
            $this->invitation
        );
    }

    #[Computed]
    public function themes(): Collection
    {
        return Theme::query()
            ->forType($this->type)
            ->where(function ($query): void {
                $query->where('is_active', true);
                if ($this->theme_id) {
                    $query->orWhere('id', $this->theme_id);
                }
            })
            ->orderBy('name')
            ->get();
    }

    #[Computed]
    public function backgroundMusics(): Collection
    {
        return BackgroundMusic::where('is_active', true)->orderBy('title')->get();
    }

    #[Computed]
    public function invitation(): ?Invitation
    {
        if ($this->invitationId) {
            return Invitation::find($this->invitationId);
        }

        return null;
    }

    public function setTab(string $tab): void
    {
        if (array_key_exists($tab, $this->tabs)) {
            $this->tab = $tab;
        }
    }

    public function setTimezone(string $timezone): void
    {
        $normalized = strtoupper(trim($timezone));
        if (array_key_exists($normalized, Invitation::TIMEZONES)) {
            $this->timezone = $normalized;
        }
    }

    public function updatedTitle(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function updatedSlug(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function updatedEventDate($value): void
    {
        if ($this->event_type === 'resepsi_only') {
            $this->resepsi_date = $value;
        } elseif ($this->event_type === 'akad_only') {
            $this->akad_date = $value;
        } else {
            if (empty($this->akad_date)) {
                $this->akad_date = $value;
            }
        }
    }

    public function updatedEventType($value): void
    {
        if ($value === 'resepsi_only') {
            if (! empty($this->event_date) && empty($this->resepsi_date)) {
                $this->resepsi_date = $this->event_date;
            }
        } elseif ($value === 'akad_only') {
            if (! empty($this->event_date) && empty($this->akad_date)) {
                $this->akad_date = $this->event_date;
            }
        }
    }

    public function loadExistingPhotos(Invitation $invitation): void
    {
        $this->existingPhotos = $invitation->photos->map(fn (InvitationPhoto $photo) => [
            'id' => $photo->id,
            'url' => $photo->url,
            'path' => $photo->path,
            'caption' => $photo->caption,
        ])->toArray();
    }

    // ==================
    // MEDIA ACTIONS
    // ==================

    public function updatedMusicUpload(): void
    {
        $this->validate([
            'musicUpload' => BackgroundMusic::audioValidationRules(true),
        ], [
            'musicUpload.extensions' => 'Format file harus berupa MP3, WAV, OGG, M4A, AAC, atau WEBM.',
            'musicUpload.max' => 'Ukuran file musik maksimal 10MB.',
        ]);

        if ($this->musicUpload) {
            if ($this->music_url && ! str_starts_with($this->music_url, 'http')) {
                $oldPath = preg_replace('#^/?storage/#', '', ltrim($this->music_url, '/'));
                Storage::disk('public')->delete($oldPath);
            }

            $path = $this->musicUpload->store('invitations/music', 'public');
            $this->music_url = $path;
            $this->music_id = null;
            $this->music_enabled = true;
            $this->musicUpload = null;
        }
    }

    public function removeMusic(): void
    {
        if ($this->music_url) {
            if (! str_starts_with($this->music_url, 'http')) {
                $oldPath = preg_replace('#^/?storage/#', '', ltrim($this->music_url, '/'));
                Storage::disk('public')->delete($oldPath);
            }
            $this->music_url = null;
        }

        $this->dispatch('toast', message: 'Musik dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function updatedCoverPhotoUpload(): void
    {
        $this->validate([
            'coverPhotoUpload' => 'image|max:10240', // 10MB (HD originals)
        ]);

        if ($this->coverPhotoUpload) {
            $this->discardTargetPhotoFiles('cover');

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->coverPhotoUpload, 'invitations/covers');
            $this->cover_photo = $path;
            $this->cover_photo_source = null;
            $this->coverPhotoUpload = null;
        }
    }

    public function removeCoverPhoto(): void
    {
        $this->discardTargetPhotoFiles('cover');
        $this->cover_photo = null;
        $this->cover_photo_source = null;

        $this->dispatch('toast', message: 'Foto cover dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function updatedGroomPhotoUpload(): void
    {
        $this->validate([
            'groomPhotoUpload' => 'image|max:10240', // 10MB (HD originals)
        ]);

        if ($this->groomPhotoUpload) {
            $this->discardTargetPhotoFiles('groom');

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->groomPhotoUpload, 'invitations/mempelai');
            $this->groom_photo = $path;
            $this->groom_photo_source = null;
            $this->groomPhotoUpload = null;
        }
    }

    public function removeGroomPhoto(): void
    {
        $this->discardTargetPhotoFiles('groom');
        $this->groom_photo = null;
        $this->groom_photo_source = null;

        $this->dispatch('toast', message: 'Foto mempelai pria dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function updatedBridePhotoUpload(): void
    {
        $this->validate([
            'bridePhotoUpload' => 'image|max:10240', // 10MB (HD originals)
        ]);

        if ($this->bridePhotoUpload) {
            $this->discardTargetPhotoFiles('bride');

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->bridePhotoUpload, 'invitations/mempelai');
            $this->bride_photo = $path;
            $this->bride_photo_source = null;
            $this->bridePhotoUpload = null;
        }
    }

    public function removeBridePhoto(): void
    {
        $this->discardTargetPhotoFiles('bride');
        $this->bride_photo = null;
        $this->bride_photo_source = null;

        $this->dispatch('toast', message: 'Foto mempelai wanita dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    /**
     * Photos that may be offered as crop sources for a target ('groom', 'bride'
     * or 'story:{index}'): the current photo's uncropped original plus the
     * saved gallery photos.
     */
    public function photoCropSources(string $target): array
    {
        $current = $this->cropTargetCurrentSource($target);
        if ($current === false) {
            return [];
        }

        $sources = [];
        if ($this->isUsablePhotoSource($current)) {
            $sources[] = ['key' => 'current', 'label' => 'Foto saat ini', 'url' => img_url($current)] + $this->storedImageSize($current);
        }

        foreach ($this->existingPhotos as $photo) {
            $sources[] = ['key' => 'gallery:'.$photo['id'], 'label' => 'Galeri', 'url' => $photo['url']] + $this->storedImageSize($photo['path']);
        }

        return $sources;
    }

    /**
     * Pixel size of a stored image (['w' => .., 'h' => ..]), so the cropper can
     * show the real output resolution. Memoized per request.
     */
    protected function storedImageSize(?string $path): array
    {
        static $sizes = [];
        if (! $path) {
            return ['w' => 0, 'h' => 0];
        }

        return $sizes[$path] ??= (function () use ($path) {
            $size = @getimagesize(Storage::disk('public')->path($path));

            return ['w' => (int) ($size[0] ?? 0), 'h' => (int) ($size[1] ?? 0)];
        })();
    }

    /**
     * Crop a photo for a target ('groom', 'bride' or 'story:{index}') from a
     * gallery photo or from the current photo's original. $crop holds
     * fractions (0..1) of the source image: x, y, w, h.
     */
    public function applyPhotoCrop(string $target, string $source, array $crop): void
    {
        $current = $this->cropTargetCurrentSource($target);
        if ($current === false) {
            return;
        }
        $errorKey = $this->cropTargetErrorKey($target);

        $sourcePath = null;
        if ($source === 'current') {
            $sourcePath = $current;
        } elseif (str_starts_with($source, 'gallery:') && $this->invitationId) {
            $photo = InvitationPhoto::where('invitation_id', $this->invitationId)
                ->find((int) substr($source, 8));
            $sourcePath = $photo?->path;
        }

        if (! $this->isUsablePhotoSource($sourcePath)) {
            $this->addError($errorKey, 'Foto sumber tidak ditemukan.');

            return;
        }

        $x = (float) ($crop['x'] ?? 0);
        $y = (float) ($crop['y'] ?? 0);
        $w = (float) ($crop['w'] ?? 1);
        $h = (float) ($crop['h'] ?? 1);
        if ($w < 0.02 || $h < 0.02 || $x < -0.01 || $y < -0.01 || $x + $w > 1.01 || $y + $h > 1.01) {
            $this->addError($errorKey, 'Area crop tidak valid.');

            return;
        }

        $isStory = str_starts_with($target, 'story:');
        $directory = $isStory ? 'invitations/love-story' : self::CROP_TARGETS[$target]['dir'];
        $path = app(ImageService::class)->cropToWebp($sourcePath, $x, $y, $w, $h, $directory);
        if (! $path) {
            $this->addError($errorKey, 'Foto gagal di-crop. Coba foto lain.');

            return;
        }

        // Old files are kept until the next upload/remove: the change is only
        // stored when the invitation is saved, so deleting now could break it.
        if ($isStory) {
            $index = (int) substr($target, 6);
            $this->love_story[$index]['image'] = $path;
            $this->love_story[$index]['image_source'] = $sourcePath;
        } else {
            $this->{self::CROP_TARGETS[$target]['photo']} = $path;
            $this->{self::CROP_TARGETS[$target]['source']} = $sourcePath;
        }
        $this->resetErrorBag($errorKey);
    }

    /**
     * Uncropped original of the target's current photo (null when it has none),
     * or false when the target is unknown.
     */
    protected function cropTargetCurrentSource(string $target): string|false|null
    {
        if (isset(self::CROP_TARGETS[$target])) {
            $config = self::CROP_TARGETS[$target];

            return $this->{$config['source']} ?: $this->{$config['photo']};
        }

        if (preg_match('/^story:(\d+)$/', $target, $matches) && isset($this->love_story[(int) $matches[1]])) {
            $story = $this->love_story[(int) $matches[1]];

            return ($story['image_source'] ?? null) ?: ($story['image'] ?? null);
        }

        return false;
    }

    protected function cropTargetErrorKey(string $target): string
    {
        return str_starts_with($target, 'story:')
            ? 'loveStoryPhotoUploads.'.substr($target, 6)
            : (self::CROP_TARGETS[$target]['error'] ?? $target);
    }

    /**
     * Delete a single-photo target's own files (cropped result and uploaded
     * original) inside its directory, never a gallery photo used as a source.
     */
    protected function discardTargetPhotoFiles(string $target): void
    {
        $config = self::CROP_TARGETS[$target];
        $prefix = $config['dir'].'/';
        foreach (array_unique(array_filter([$this->{$config['photo']}, $this->{$config['source']}])) as $path) {
            if (is_string($path) && str_starts_with($path, $prefix) && ! str_contains($path, '..')) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    protected function isOwnLoveStoryFile(?string $path): bool
    {
        return is_string($path) && str_starts_with($path, 'invitations/love-story/') && ! str_contains($path, '..');
    }

    /**
     * Delete a love story's own photo files (cropped result and uploaded
     * original), but never a gallery photo used as a crop source.
     */
    protected function discardLoveStoryPhotoFiles(int $index): void
    {
        $story = $this->love_story[$index] ?? [];
        foreach (array_unique(array_filter([$story['image'] ?? null, $story['image_source'] ?? null])) as $path) {
            if ($this->isOwnLoveStoryFile($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    protected function isUsablePhotoSource(?string $path): bool
    {
        return is_string($path)
            && str_starts_with($path, 'invitations/')
            && ! str_contains($path, '..')
            && Storage::disk('public')->exists($path);
    }

    public function updatedQuotePhotoUpload(): void
    {
        $this->validate([
            'quotePhotoUpload' => 'image|max:10240', // 10MB (HD originals)
        ]);

        if ($this->quotePhotoUpload) {
            $this->discardTargetPhotoFiles('quote');

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->quotePhotoUpload, 'invitations/quotes');
            $this->quote_photo = $path;
            $this->quote_photo_source = null;
            $this->quotePhotoUpload = null;
        }
    }

    public function removeQuotePhoto(): void
    {
        $this->discardTargetPhotoFiles('quote');
        $this->quote_photo = null;
        $this->quote_photo_source = null;

        $this->dispatch('toast', message: 'Foto kutipan dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function updatedBackgroundPhotoUpload(): void
    {
        $this->validate([
            'backgroundPhotoUpload' => 'image|max:10240', // 10MB (HD originals)
        ]);

        if ($this->backgroundPhotoUpload) {
            if ($this->background_photo) {
                Storage::disk('public')->delete($this->background_photo);
            }

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->backgroundPhotoUpload, 'invitations/backgrounds');
            $this->background_photo = $path;
            $this->backgroundPhotoUpload = null;
        }
    }

    public function removeBackgroundPhoto(): void
    {
        if ($this->background_photo) {
            Storage::disk('public')->delete($this->background_photo);
            $this->background_photo = null;
        }

        $this->dispatch('toast', message: 'Foto background dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function updatedPhotoboothFrameUpload(): void
    {
        $this->validate([
            'photoboothFrameUpload' => 'image|mimes:png,webp|max:8192',
        ], [
            'photoboothFrameUpload.mimes' => 'Bingkai harus berupa file PNG (atau WebP) dengan latar transparan.',
            'photoboothFrameUpload.max' => 'Ukuran bingkai maksimal 8MB.',
        ]);

        if (! $this->photoboothFrameUpload) {
            return;
        }

        $imageService = app(ImageService::class);
        $check = $imageService->inspectFrameImage($this->photoboothFrameUpload->getRealPath());

        if ($check === null) {
            $this->photoboothFrameUpload = null;
            $this->addError('photoboothFrameUpload', 'File bingkai tidak bisa dibaca. Coba simpan ulang sebagai PNG.');

            return;
        }

        if (! $check['transparent']) {
            $this->photoboothFrameUpload = null;
            $this->addError('photoboothFrameUpload', 'Bingkai belum punya bagian transparan, jadi foto tamu akan tertutup. Hapus latar bingkai (bagian tengah harus bening) lalu simpan sebagai PNG.');

            return;
        }

        $path = $imageService->storeAsWebp($this->photoboothFrameUpload, ImageService::FRAME_DIRECTORY, 92, 1920);
        $this->photoboothFrameUpload = null;

        if (! $path) {
            $this->addError('photoboothFrameUpload', 'Bingkai gagal diupload. Coba lagi.');

            return;
        }

        if ($this->photobooth_frame && ImageService::isUnwatermarked($this->photobooth_frame)) {
            Storage::disk('public')->delete($this->photobooth_frame);
        }
        $this->photobooth_frame = $path;

        $ratio = $check['width'] / max(1, $check['height']);
        if (abs($ratio - 9 / 16) > 0.03) {
            $this->dispatch('toast', message: 'Bingkai terpasang, tapi ukurannya bukan 9:16 (misal 1080x1920) sehingga tepinya akan terpotong. Klik Simpan agar tersimpan.', type: 'info');
        } else {
            $this->dispatch('toast', message: 'Bingkai photobooth terpasang. Klik Simpan agar tersimpan.', type: 'success');
        }
    }

    public function removePhotoboothFrame(): void
    {
        if ($this->photobooth_frame && ImageService::isUnwatermarked($this->photobooth_frame)) {
            Storage::disk('public')->delete($this->photobooth_frame);
        }
        $this->photobooth_frame = null;

        $this->dispatch('toast', message: 'Bingkai photobooth dihapus, tamu akan memakai bingkai bawaan tema. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function updatedChildPhotoUpload(): void
    {
        $this->validate([
            'childPhotoUpload' => 'image|max:10240', // 10MB (HD originals)
        ]);

        if ($this->childPhotoUpload) {
            $oldPhoto = Arr::get($this->event_data, 'child.photo');
            if (! empty($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->childPhotoUpload, 'invitations/children');
            Arr::set($this->event_data, 'child.photo', $path);
            $this->childPhotoUpload = null;
        }
    }

    public function removeChildPhoto(): void
    {
        $oldPhoto = Arr::get($this->event_data, 'child.photo');
        if (! empty($oldPhoto)) {
            Storage::disk('public')->delete($oldPhoto);
            Arr::set($this->event_data, 'child.photo', null);
        }

        $this->dispatch('toast', message: 'Foto dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function updatedCelebrantPhotoUpload(): void
    {
        $this->validate([
            'celebrantPhotoUpload' => 'image|max:10240', // 10MB (HD originals)
        ]);

        if ($this->celebrantPhotoUpload) {
            $oldPhoto = Arr::get($this->event_data, 'celebrant.photo');
            if (! empty($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->celebrantPhotoUpload, 'invitations/celebrants');
            Arr::set($this->event_data, 'celebrant.photo', $path);
            $this->celebrantPhotoUpload = null;
        }
    }

    public function removeCelebrantPhoto(): void
    {
        $oldPhoto = Arr::get($this->event_data, 'celebrant.photo');
        if (! empty($oldPhoto)) {
            Storage::disk('public')->delete($oldPhoto);
            Arr::set($this->event_data, 'celebrant.photo', null);
        }

        $this->dispatch('toast', message: 'Foto dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function resetQuoteDefaults(): void
    {
        $defaults = $this->typeDefinition()->defaultQuoteState();
        $this->quote_title = $defaults['quote_title'];
        $this->quran_verse = $defaults['quran_verse'];
        $this->quran_ref = $defaults['quran_ref'];
    }

    // ==================
    // GALLERY PHOTOS
    // ==================

    public function updatedPhotos(): void
    {
        $this->validate([
            'photos.*' => 'image|max:10240', // 10MB per photo (HD originals)
        ]);
    }

    public function removePhoto(int $index): void
    {
        if (isset($this->photos[$index])) {
            unset($this->photos[$index]);
            $this->photos = array_values($this->photos);
        }

        $this->dispatch('toast', message: 'Foto baru dibatalkan.', type: 'info');
    }

    public function removeExistingPhoto(int $photoId): void
    {
        if (! $this->invitationId) {
            return;
        }

        $photo = InvitationPhoto::where('invitation_id', $this->invitationId)
            ->find($photoId);

        if ($photo) {
            Storage::disk('public')->delete($photo->path);
            $photo->delete();

            $invitation = Invitation::find($this->invitationId);
            $this->loadExistingPhotos($invitation);

            $this->dispatch('toast', message: 'Foto galeri dihapus.', type: 'deleted');
        }
    }

    /**
     * Move a saved gallery photo one step earlier ('up') or later ('down').
     */
    public function moveExistingPhoto(int $photoId, string $direction): void
    {
        if (! $this->invitationId || ! in_array($direction, ['up', 'down'], true)) {
            return;
        }

        $photos = InvitationPhoto::where('invitation_id', $this->invitationId)
            ->orderBy('order')
            ->orderBy('id')
            ->get()
            ->values();

        $index = $photos->search(fn (InvitationPhoto $photo) => $photo->id === $photoId);
        if ($index === false) {
            return;
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($target < 0 || $target >= $photos->count()) {
            return;
        }

        $ordered = $photos->all();
        [$ordered[$index], $ordered[$target]] = [$ordered[$target], $ordered[$index]];

        foreach ($ordered as $position => $photo) {
            if ($photo->order !== $position) {
                $photo->update(['order' => $position]);
            }
        }

        $invitation = Invitation::find($this->invitationId);
        if ($invitation) {
            $this->loadExistingPhotos($invitation);
        }
    }

    /**
     * Save a new gallery order (photo ids, first to last) after drag & drop.
     * Ids that are not this invitation's photos are ignored; photos missing
     * from the list keep their relative order at the end.
     */
    public function reorderExistingPhotos(array $orderedIds): void
    {
        if (! $this->invitationId) {
            return;
        }

        $photos = InvitationPhoto::where('invitation_id', $this->invitationId)
            ->orderBy('order')
            ->orderBy('id')
            ->get()
            ->keyBy('id');

        $ordered = collect($orderedIds)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->filter(fn (int $id) => $photos->has($id))
            ->map(fn (int $id) => $photos->get($id))
            ->values();
        $ordered = $ordered->concat($photos->reject(fn (InvitationPhoto $photo) => $ordered->contains('id', $photo->id))->values());

        foreach ($ordered->values() as $position => $photo) {
            if ($photo->order !== $position) {
                $photo->update(['order' => $position]);
            }
        }

        $invitation = Invitation::find($this->invitationId);
        if ($invitation) {
            $this->loadExistingPhotos($invitation);
        }
    }

    // ==================
    // GIFT ACCOUNTS
    // ==================

    public function addGiftAccount(): void
    {
        $this->bank_accounts[] = [
            'bank' => '',
            'account_number' => '',
            'account_name' => '',
        ];
    }

    public function removeGiftAccount(int $index): void
    {
        if (isset($this->bank_accounts[$index])) {
            unset($this->bank_accounts[$index]);
            $this->bank_accounts = array_values($this->bank_accounts);
        }

        $this->dispatch('toast', message: 'Rekening dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    // ==================
    // GUEST MANAGEMENT
    // ==================

    public function addLoveStory(): void
    {
        $this->love_story[] = [
            'date' => date('Y'),
            'title' => '',
            'description' => '',
        ];
    }

    public function updatedLoveStoryPhotoUploads($value, $key): void
    {
        $index = (int) $key;
        if (! isset($this->love_story[$index])) {
            unset($this->loveStoryPhotoUploads[$key]);

            return;
        }

        $this->validate([
            'loveStoryPhotoUploads.'.$key => 'image|max:10240', // 10MB (HD originals)
        ], [], [
            'loveStoryPhotoUploads.'.$key => 'Foto cerita',
        ]);

        $upload = $this->loveStoryPhotoUploads[$key] ?? null;
        if (! $upload) {
            return;
        }

        $this->discardLoveStoryPhotoFiles($index);

        $imageService = app(ImageService::class);
        $this->love_story[$index]['image'] = $imageService->storeAsWebp($upload, 'invitations/love-story');
        $this->love_story[$index]['image_source'] = null;
        unset($this->loveStoryPhotoUploads[$key]);
    }

    public function removeLoveStoryPhoto(int $index): void
    {
        if (! isset($this->love_story[$index])) {
            return;
        }

        $this->discardLoveStoryPhotoFiles($index);
        $this->love_story[$index]['image'] = null;
        $this->love_story[$index]['image_source'] = null;

        $this->dispatch('toast', message: 'Foto momen dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function removeLoveStory(int $index): void
    {
        if (isset($this->love_story[$index])) {
            unset($this->love_story[$index]);
            $this->love_story = array_values($this->love_story);
            $this->loveStoryPhotoUploads = [];
        }

        $this->dispatch('toast', message: 'Momen kisah cinta dihapus. Klik Simpan agar perubahan tersimpan.', type: 'deleted');
    }

    public function loadGuests(Invitation $invitation): void
    {
        $this->guests = $invitation->guests->map(fn ($g) => [
            'id' => $g->id,
            'name' => $g->name,
            'slug' => $g->slug,
            'phone_number' => $g->phone_number,
            'status' => $g->status?->value ?? 'pending',
        ])->toArray();
    }

    public function addGuestsFromText(): void
    {
        if (! $this->invitationId) {
            $this->dispatch('toast', message: 'Simpan undangan terlebih dahulu sebelum menambahkan tamu.', type: 'error');

            return;
        }

        $invitation = Invitation::find($this->invitationId);
        $importService = app(GuestImportService::class);
        $guestService = app(GuestService::class);

        $guestData = $importService->parseCommaSeparated($this->guestInput);
        $guestData = $importService->validateGuests($guestData);

        if (empty($guestData)) {
            $this->dispatch('toast', message: 'Tidak ada tamu yang valid untuk ditambahkan.', type: 'error');

            return;
        }

        $count = $guestService->bulkImport($invitation, $guestData);

        $this->guestInput = '';
        $this->loadGuests($invitation);

        $this->dispatch('toast', message: "{$count} tamu berhasil ditambahkan!", type: 'success');
    }

    public function updatedGuestFile(): void
    {
        $this->validate([
            'guestFile' => 'required|file|mimes:csv,txt,xlsx,xls|max:2048',
        ]);
    }

    public function importGuestsFromFile(): void
    {
        if (! $this->invitationId) {
            $this->dispatch('toast', message: 'Simpan undangan terlebih dahulu sebelum import tamu.', type: 'error');

            return;
        }

        if (! $this->guestFile) {
            $this->dispatch('toast', message: 'Pilih file terlebih dahulu.', type: 'error');

            return;
        }

        $invitation = Invitation::find($this->invitationId);
        $importService = app(GuestImportService::class);
        $guestService = app(GuestService::class);

        $guestData = $importService->parseCsvFile($this->guestFile);
        $guestData = $importService->validateGuests($guestData);

        if (empty($guestData)) {
            $this->dispatch('toast', message: 'Tidak ada tamu yang valid dalam file.', type: 'error');

            return;
        }

        $count = $guestService->bulkImport($invitation, $guestData);

        $this->guestFile = null;
        $this->loadGuests($invitation);

        $this->dispatch('toast', message: "{$count} tamu berhasil diimport dari file!", type: 'success');
    }

    public function deleteGuest(int $guestId): void
    {
        $guest = Guest::find($guestId);

        if ($guest && $guest->invitation_id === $this->invitationId) {
            $guest->delete();
            $this->guests = array_filter($this->guests, fn ($g) => $g['id'] !== $guestId);
            $this->guests = array_values($this->guests);
        }
    }

    public function getGuestShareUrl(string $guestName): string
    {
        if (! $this->invitationId) {
            return '#';
        }

        $invitation = Invitation::find($this->invitationId);
        $baseUrl = route('invitation.show', $invitation->slug);

        return $baseUrl.'?kpd='.urlencode($guestName);
    }

    public function getGuestWhatsAppUrl(string $guestName, ?string $phone = null): string
    {
        if (! $this->invitationId) {
            return '#';
        }

        $importService = app(GuestImportService::class);
        $invitation = Invitation::find($this->invitationId);
        $baseUrl = route('invitation.show', $invitation->slug);

        return $importService->generateWhatsAppUrl($invitation, $baseUrl, $guestName, $phone);
    }

    // ==================
    // SAVE
    // ==================

    protected function validateBuilder(): void
    {
        $definition = $this->typeDefinition();
        $rules = array_merge($definition->validationRules($this->invitationId), [
            'theme_id' => 'required|exists:themes,id',
        ]);
        $attributes = array_merge($definition->validationAttributes(), [
            'theme_id' => 'Tema',
        ]);

        $this->validate($rules, [], $attributes);

        $theme = Theme::find($this->theme_id);
        if (! $theme || $theme->invitationType() !== $this->invitationType()) {
            $this->addError('theme_id', 'Tema yang dipilih tidak sesuai dengan jenis undangan '.$this->invitationType()->label().'.');

            throw ValidationException::withMessages([
                'theme_id' => 'Tema yang dipilih tidak sesuai dengan jenis undangan '.$this->invitationType()->label().'.',
            ]);
        }
    }

    public function save(): void
    {
        $this->validateBuilder();

        $service = app(InvitationService::class);
        $data = $this->prepareInvitationData();

        if ($this->invitationId) {
            $invitation = Invitation::find($this->invitationId);
            $service->update($invitation, $data);
            $invitation->refresh();
        } else {
            $invitation = $service->create(Auth::user(), $data);
        }

        // Save new photos
        $this->savePhotos($invitation);

        $this->dispatch('toast', message: 'Undangan berhasil disimpan!', type: 'success');

        // Update ID jika ini adalah create baru
        if (! $this->invitationId) {
            $this->invitationId = $invitation->id;

            return;
        }
    }

    public function savePhotos(Invitation $invitation): void
    {
        // Debug: Log how many photos we have
        \Log::info('savePhotos called', [
            'invitation_id' => $invitation->id,
            'photos_count' => count($this->photos),
        ]);

        if (empty($this->photos)) {
            \Log::info('No photos to save');

            return;
        }

        // Get the current max order for this invitation
        $maxOrder = InvitationPhoto::where('invitation_id', $invitation->id)->max('order') ?? 0;

        foreach ($this->photos as $index => $photo) {
            if ($photo) {
                \Log::info('Saving photo', ['index' => $index]);

                // Store file as WebP
                $imageService = app(ImageService::class);
                $path = $imageService->storeAsWebp($photo, 'invitations/gallery/'.$invitation->id);

                // Create InvitationPhoto record
                $savedPhoto = InvitationPhoto::create([
                    'invitation_id' => $invitation->id,
                    'path' => $path,
                    'order' => ++$maxOrder,
                ]);

                \Log::info('Photo saved', ['photo_id' => $savedPhoto->id, 'path' => $path]);
            }
        }

        $this->photos = [];
        $this->loadExistingPhotos($invitation);
    }

    public function publish(): void
    {
        $this->validateBuilder();

        $service = app(InvitationService::class);
        $data = $this->prepareInvitationData();

        if ($this->invitationId) {
            $invitation = Invitation::find($this->invitationId);
            $service->update($invitation, $data);
            $invitation->refresh();
        } else {
            $invitation = $service->create(Auth::user(), $data);
        }

        // Save new photos before publishing
        $this->savePhotos($invitation);

        $service->publish($invitation);

        $this->dispatch('toast', message: 'Undangan berhasil dipublikasikan!', type: 'success');

        $this->redirect(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.pages.invitation.builder', [
            'invitationType' => $this->invitationType(),
            'typeDefinition' => $this->typeDefinition(),
        ]);
    }
}
