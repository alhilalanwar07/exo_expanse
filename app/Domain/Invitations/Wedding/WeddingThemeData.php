<?php

namespace App\Domain\Invitations\Wedding;

use App\Domain\Invitations\Wedding\Data\AppearanceData;
use App\Domain\Invitations\Wedding\Data\CountdownData;
use App\Domain\Invitations\Wedding\Data\CoupleData;
use App\Domain\Invitations\Wedding\Data\CoverData;
use App\Domain\Invitations\Wedding\Data\EventsData;
use App\Domain\Invitations\Wedding\Data\GalleryData;
use App\Domain\Invitations\Wedding\Data\GiftData;
use App\Domain\Invitations\Wedding\Data\MusicData;
use App\Domain\Invitations\Wedding\Data\PhotoboothData;
use App\Domain\Invitations\Wedding\Data\QuoteData;
use App\Domain\Invitations\Wedding\Data\StoryData;
use App\Domain\Invitations\Wedding\Support\ThemeTokens;
use Carbon\CarbonInterface;

/**
 * Everything a wedding theme may show, resolved once from the invitation.
 * Theme views only decide how it looks.
 */
final readonly class WeddingThemeData
{
    /**
     * @param  string|null  $hashtag  Null when switched off
     * @param  string|null  $turutMengundang  Text from the Builder; null means "use the parents"
     * @param  list<StoryData>  $stories
     */
    public function __construct(
        public ThemeManifest $theme,
        public CoupleData $couple,
        public CoverData $cover,
        public ?CarbonInterface $date,
        public CountdownData $countdown,
        public EventsData $events,
        public string $welcomeMessage,
        public QuoteData $quote,
        public GalleryData $gallery,
        public array $stories,
        public GiftData $gift,
        public bool $showRsvp,
        public ?string $hashtag,
        public bool $showTurutMengundang,
        public ?string $turutMengundang,
        public ?string $closingPhotoUrl,
        public ?MusicData $music,
        public AppearanceData $appearance,
        public PhotoboothData $photobooth,
    ) {}

    public function cssVariables(): string
    {
        return ThemeTokens::css($this->theme, $this->appearance);
    }
}
