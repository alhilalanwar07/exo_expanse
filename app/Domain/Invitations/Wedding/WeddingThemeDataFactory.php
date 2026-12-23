<?php

namespace App\Domain\Invitations\Wedding;

use App\Domain\Invitations\Definitions\WeddingTypeDefinition;
use App\Domain\Invitations\Wedding\Data\AppearanceData;
use App\Domain\Invitations\Wedding\Data\BankAccountData;
use App\Domain\Invitations\Wedding\Data\CountdownData;
use App\Domain\Invitations\Wedding\Data\CoupleData;
use App\Domain\Invitations\Wedding\Data\CoverData;
use App\Domain\Invitations\Wedding\Data\EventData;
use App\Domain\Invitations\Wedding\Data\EventsData;
use App\Domain\Invitations\Wedding\Data\GalleryData;
use App\Domain\Invitations\Wedding\Data\GalleryPhotoData;
use App\Domain\Invitations\Wedding\Data\GiftData;
use App\Domain\Invitations\Wedding\Data\MusicData;
use App\Domain\Invitations\Wedding\Data\PersonData;
use App\Domain\Invitations\Wedding\Data\PhotoboothData;
use App\Domain\Invitations\Wedding\Data\QuoteData;
use App\Domain\Invitations\Wedding\Data\StoryData;
use App\Domain\Invitations\Wedding\Support\ImageRatio;
use App\Domain\Invitations\Wedding\Support\YoutubeEmbed;
use App\Models\Invitation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The single place that turns an invitation into what a wedding theme shows:
 * defaults, switches from the Builder, name order, and demo content.
 */
class WeddingThemeDataFactory
{
    private const DEFAULT_WELCOME = 'Dengan memohon rahmat dan ridho Allah Swt. kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan putra-putri kami:';

    private const DEFAULT_VERSE = '“Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.”';

    public function make(Invitation $invitation, ThemeManifest $theme): WeddingThemeData
    {
        $couple = $this->couple($invitation, $theme);
        $cover = $this->cover($invitation, $theme, $couple);
        $gallery = $this->gallery($invitation, $theme);
        $music = $invitation->musicUrl() ?? $theme->musicUrl();

        return new WeddingThemeData(
            theme: $theme,
            couple: $couple,
            cover: $cover,
            date: $invitation->event_date,
            countdown: $this->countdown($invitation, $couple, $cover),
            events: $this->events($invitation),
            welcomeMessage: $this->text($invitation, 'welcome_message', $theme->words('welcome')) ?: self::DEFAULT_WELCOME,
            quote: $this->quote($invitation, $theme),
            gallery: $gallery,
            stories: $this->stories($invitation, $theme, $gallery),
            gift: $this->gift($invitation, $theme, $couple, $cover),
            showRsvp: ($invitation->enable_rsvp ?? true) || ($invitation->enable_wishes ?? true),
            hashtag: $this->hashtag($invitation, $couple),
            showTurutMengundang: $this->isOn($invitation, 'turut_mengundang_enabled'),
            turutMengundang: trim($this->style($invitation, 'turut_mengundang')) ?: null,
            closingPhotoUrl: $this->photo($invitation, $theme, $this->style($invitation, 'closing_image'), 'closing'),
            music: $music === null ? null : new MusicData($music),
            appearance: $this->appearance($invitation, $theme),
            photobooth: $this->photobooth($invitation, $cover),
        );
    }

    private function couple(Invitation $invitation, ThemeManifest $theme): CoupleData
    {
        return new CoupleData(
            groom: new PersonData(
                isBride: false,
                nickname: $invitation->groom_nickname ?: 'Diky',
                fullName: $invitation->groom_name ?: 'M. Diky Alhafizh',
                parents: $this->parents($invitation->groom_father, $invitation->groom_mother),
                childOrder: trim($this->style($invitation, 'groom_child_order')),
                photoUrl: $this->photo($invitation, $theme, $invitation->groom_photo, 'groom'),
                instagram: $this->instagram($invitation->instagram_groom),
            ),
            bride: new PersonData(
                isBride: true,
                nickname: $invitation->bride_nickname ?: 'Yuni',
                fullName: $invitation->bride_name ?: 'Tri Wahyuni',
                parents: $this->parents($invitation->bride_father, $invitation->bride_mother),
                childOrder: trim($this->style($invitation, 'bride_child_order')),
                photoUrl: $this->photo($invitation, $theme, $invitation->bride_photo, 'bride'),
                instagram: $this->instagram($invitation->instagram_bride),
            ),
            brideFirst: $this->nameOrder($invitation) === 'bride_first',
        );
    }

    private function cover(Invitation $invitation, ThemeManifest $theme, CoupleData $couple): CoverData
    {
        return new CoverData(
            title: $this->style($invitation, 'cover_title') ?: $couple->nicknames(),
            subtitle: $this->text($invitation, 'cover_subtitle', $theme->words('cover')) ?: 'The Wedding Of',
            photoUrl: $this->photo($invitation, $theme, $invitation->cover_image, 'cover'),
        );
    }

    private function countdown(Invitation $invitation, CoupleData $couple, CoverData $cover): CountdownData
    {
        return new CountdownData(
            enabled: $this->isOn($invitation, 'countdown_enabled'),
            timestamp: $invitation->countdownTimestamp(),
            calendarUrl: 'https://www.google.com/calendar/render?'.http_build_query([
                'action' => 'TEMPLATE',
                'text' => 'Pernikahan '.$cover->title,
                'dates' => $invitation->googleCalendarDates('primary', 4),
                'details' => 'Undangan Pernikahan '.$couple->groom->fullName.' & '.$couple->bride->fullName,
                'location' => $this->mainAddress($invitation),
            ]),
            hasDate: $this->isDemo($invitation)
                || $invitation->akad_date
                || $invitation->resepsi_date
                || $this->style($invitation, 'event_date') !== '',
        );
    }

    private function events(Invitation $invitation): EventsData
    {
        $type = $invitation->event_type;

        return new EventsData(
            akad: $type === 'resepsi_only' ? null : $this->mainEvent($invitation, 'akad'),
            resepsi: $type === 'akad_only' ? null : $this->mainEvent($invitation, 'resepsi'),
            unduhMantu: $this->unduhMantu($invitation),
            streamingUrl: $this->style($invitation, 'streaming_link') ?: null,
        );
    }

    private function mainEvent(Invitation $invitation, string $event): ?EventData
    {
        $date = $invitation->{$event.'_date'};
        $venue = $invitation->{$event.'_venue'};
        $mapsUrl = $invitation->{$event.'_maps_link'};

        // Invitations from before the event type existed always show both cards.
        $isLegacy = ! isset($invitation->custom_styles['event_type']);

        if (! $date && ! $venue && ! $mapsUrl && ! $isLegacy) {
            return null;
        }

        return new EventData(
            date: $date,
            time: $invitation->formatEventTime($event),
            venue: $venue,
            address: $invitation->{$event.'_address'},
            mapsUrl: $mapsUrl ?: null,
        );
    }

    private function unduhMantu(Invitation $invitation): ?EventData
    {
        $date = $this->style($invitation, 'unduh_mantu_date');
        $venue = $this->style($invitation, 'unduh_mantu_venue');

        if ($date === '' && $venue === '') {
            return null;
        }

        return new EventData(
            date: $date === '' ? null : Carbon::parse($date),
            time: $invitation->formatCustomTime($this->style($invitation, 'unduh_mantu_time'), '11:00'),
            venue: $venue,
            address: $invitation->custom_styles['unduh_mantu_address'] ?? $invitation->resepsi_address,
            mapsUrl: $this->style($invitation, 'unduh_mantu_maps_link') ?: null,
        );
    }

    private function quote(Invitation $invitation, ThemeManifest $theme): QuoteData
    {
        $verse = $this->text($invitation, 'quran_verse', $theme->words('verse'));
        $title = $this->style($invitation, 'quote_title');

        // An empty reference is a choice: only invitations that never stored one get the default.
        $hasReference = array_key_exists('quran_ref', $invitation->custom_styles ?? []);
        $reference = $hasReference ? trim($this->style($invitation, 'quran_ref')) : 'Q.S Ar-Rum : 21';

        if ($verse !== '' && $verse === $theme->words('verse')) {
            $reference = $theme->words('verse_reference') ?? '';
        }

        return new QuoteData(
            title: trim($title) !== '' ? $title : 'WE FOUND LOVE',
            verse: trim($verse) !== '' ? $verse : self::DEFAULT_VERSE,
            reference: $reference,
            photoUrl: $this->photo($invitation, $theme, $this->style($invitation, 'quote_image'), 'quote'),
            // The couple may have picked another verse, which the Arabic would then not match
            arabic: preg_match('/\bar-?\s?r[uū]+m\W*21\b/iu', $reference) ? $theme->arabicVerse() : null,
        );
    }

    private function gallery(Invitation $invitation, ThemeManifest $theme): GalleryData
    {
        $photos = $invitation->photos
            ->filter(fn ($photo) => $this->uploadUrl($photo->path) !== null)
            ->map(fn ($photo) => new GalleryPhotoData(
                $photo->url,
                ImageRatio::of(Storage::disk('public')->path($photo->path)),
            ))
            ->values()
            ->all();

        if ($photos === [] && $this->isDemo($invitation)) {
            $photos = array_map(
                fn (string $path) => new GalleryPhotoData($theme->asset($path), ImageRatio::of($theme->assetFile($path))),
                $theme->demoGallery(),
            );
        }

        return new GalleryData(
            enabled: $invitation->enable_gallery ?? true,
            photos: $photos,
            youtubeUrl: YoutubeEmbed::url($this->style($invitation, 'youtube_url')),
        );
    }

    /** @return list<StoryData> */
    private function stories(Invitation $invitation, ThemeManifest $theme, GalleryData $gallery): array
    {
        $demoPhotos = $invitation->photos->isEmpty() && $this->isDemo($invitation) ? $theme->demoStoryPhotos() : [];
        $fallbackPhotos = $demoPhotos ?: array_column($gallery->photos, 'url');

        return collect($invitation->love_story)
            ->filter(fn ($story) => is_array($story) && $this->hasStoryContent($story))
            ->values()
            ->map(fn (array $story, int $index) => new StoryData(
                date: (string) ($story['date'] ?? date('Y')),
                title: (string) ($story['title'] ?? 'Momen Spesial'),
                description: $this->storyText($story),
                photoUrl: $this->imageUrl($story['image'] ?? null)
                    ?? ($fallbackPhotos === [] ? null : $fallbackPhotos[$index % count($fallbackPhotos)]),
            ))
            ->all();
    }

    /** @param  array<string, mixed>  $story */
    private function hasStoryContent(array $story): bool
    {
        return trim(($story['title'] ?? '').$this->storyText($story).($story['date'] ?? '')) !== '';
    }

    /**
     * Older invitations keep the text under "story".
     *
     * @param  array<string, mixed>  $story
     */
    private function storyText(array $story): string
    {
        return (string) ($story['description'] ?? $story['story'] ?? '');
    }

    private function gift(Invitation $invitation, ThemeManifest $theme, CoupleData $couple, CoverData $cover): GiftData
    {
        $accounts = collect($invitation->bank_accounts)
            ->filter(fn ($account) => ! empty($account['account_number']) || ! empty($account['bank']))
            ->map(fn (array $account) => new BankAccountData(
                bank: $account['bank'] ?? null,
                number: (string) ($account['account_number'] ?? ''),
                holder: (string) ($account['account_name'] ?? $cover->title),
                logoUrl: $theme->bankLogo((string) ($account['bank'] ?? '')),
            ))
            ->values()
            ->all();

        $address = trim($this->style($invitation, 'gift_address')) ?: $this->mainAddress($invitation);

        return new GiftData(
            enabled: $invitation->enable_gift ?? ! empty($invitation->bank_accounts),
            recipient: trim($this->style($invitation, 'gift_recipient')) ?: WeddingTypeDefinition::defaultGiftRecipient(
                $couple->groom->nickname,
                $couple->bride->nickname,
                $this->nameOrder($invitation),
            ),
            address: $this->isOn($invitation, 'gift_address_enabled') ? $address : '',
            accounts: $accounts,
        );
    }

    private function hashtag(Invitation $invitation, CoupleData $couple): ?string
    {
        if (! $this->isOn($invitation, 'hashtag_enabled')) {
            return null;
        }

        return WeddingTypeDefinition::normalizeHashtag(
            $this->style($invitation, 'hashtag'),
            WeddingTypeDefinition::defaultHashtag($couple->groom->nickname, $couple->bride->nickname, $this->nameOrder($invitation)),
        );
    }

    private function appearance(Invitation $invitation, ThemeManifest $theme): AppearanceData
    {
        return new AppearanceData(
            textColor: WeddingTypeDefinition::normalizeHexColor($this->style($invitation, 'text_color')) ?: null,
            backgroundUrl: $this->imageUrl($this->style($invitation, 'background_image')),
            primaryColor: $theme->usesChosenPrimary() ? $this->chosenPrimary($invitation) : null,
        );
    }

    private function chosenPrimary(Invitation $invitation): ?string
    {
        return WeddingTypeDefinition::normalizeHexColor((string) ($invitation->chosenColors()['primary'] ?? '')) ?: null;
    }

    private function photobooth(Invitation $invitation, CoverData $cover): PhotoboothData
    {
        $frame = $this->uploadUrl($this->style($invitation, 'photobooth_frame'));

        return new PhotoboothData(
            enabled: $this->isOn($invitation, 'photobooth_enabled'),
            filename: 'photobooth-'.(Str::slug($cover->title) ?: 'undangan').'.jpg',
            framePath: $frame === null ? null : (string) parse_url($frame, PHP_URL_PATH),
        );
    }

    private function isDemo(Invitation $invitation): bool
    {
        return ! $invitation->exists;
    }

    private function nameOrder(Invitation $invitation): string
    {
        return $this->style($invitation, 'name_order') ?: 'groom_first';
    }

    /**
     * What the couple wrote. Text that the Builder filled in by itself gives way to the words of a
     * theme with a tradition of its own.
     */
    private function text(Invitation $invitation, string $style, ?string $ofTheme): string
    {
        $text = $this->style($invitation, $style);
        $isTheirs = trim($text) !== '' && ! in_array(trim($text), WeddingTypeDefinition::PREFILLED_TEXT[$style], true);

        return $isTheirs ? $text : $ofTheme ?? $text;
    }

    private function style(Invitation $invitation, string $key): string
    {
        return (string) ($invitation->custom_styles[$key] ?? '');
    }

    /**
     * Builder switches are on until the couple turns them off.
     */
    private function isOn(Invitation $invitation, string $switch): bool
    {
        return (bool) ($invitation->custom_styles[$switch] ?? true);
    }

    private function parents(?string $father, ?string $mother): string
    {
        return WeddingTypeDefinition::formatParentNames($father, $mother, '');
    }

    private function instagram(?string $handle): string
    {
        return ltrim(trim((string) $handle), '@');
    }

    private function mainAddress(Invitation $invitation): string
    {
        return WeddingTypeDefinition::defaultGiftAddress(
            $invitation->event_type,
            $invitation->akad_address,
            $invitation->akad_venue,
            $invitation->resepsi_address,
            $invitation->resepsi_venue,
        );
    }

    /**
     * The uploaded photo, or the theme's sample photo when this is a demo.
     */
    private function photo(Invitation $invitation, ThemeManifest $theme, ?string $path, string $demoSlot): ?string
    {
        if (filled($path)) {
            return $this->uploadUrl($path);
        }

        return $this->isDemo($invitation) ? $theme->demoPhoto($demoSlot) : null;
    }

    /**
     * For fields that hold either an uploaded file or a complete URL.
     */
    private function imageUrl(?string $path): ?string
    {
        $path = trim((string) $path);

        return Str::startsWith($path, ['http', '/']) ? $path : $this->uploadUrl($path);
    }

    /**
     * Null when the file is gone, so the page is laid out without the photo instead of around a broken one.
     */
    private function uploadUrl(?string $path): ?string
    {
        return filled($path) && Storage::disk('public')->exists($path) ? img_url($path) : null;
    }
}
