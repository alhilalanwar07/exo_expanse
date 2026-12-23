<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\Definitions\WeddingTypeDefinition;
use App\Domain\Invitations\Wedding\ThemeManifest;
use App\Domain\Invitations\Wedding\WeddingThemeData;
use App\Domain\Invitations\Wedding\WeddingThemeDataFactory;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;

class WeddingThemeDataFactoryTest extends TestCase
{
    use RefreshDatabase;

    private const THEME = '3d-silent-haven';

    public function test_name_order_drives_every_place_that_shows_both_names(): void
    {
        $wedding = $this->wedding(['name_order' => 'bride_first']);

        $this->assertSame('Rina', $wedding->couple->first()->nickname);
        $this->assertSame('Andi', $wedding->couple->second()->nickname);
        $this->assertSame('Rina & Andi', $wedding->cover->title);
        $this->assertSame('R&A', $wedding->couple->initials());
        $this->assertSame('#RinaAndi', $wedding->hashtag);
        $this->assertSame('Rina & Andi', $wedding->gift->recipient);
    }

    /** @return array<string, array{string, bool, bool}> */
    public static function eventTypes(): array
    {
        return [
            'both' => ['both', true, true],
            'akad only' => ['akad_only', true, false],
            'resepsi only' => ['resepsi_only', false, true],
        ];
    }

    #[DataProvider('eventTypes')]
    public function test_event_type_decides_which_events_are_shown(string $type, bool $akad, bool $resepsi): void
    {
        $events = $this->wedding(['event_type' => $type])->events;

        $this->assertSame($akad, $events->akad !== null);
        $this->assertSame($resepsi, $events->resepsi !== null);
    }

    public function test_an_event_without_any_detail_is_hidden(): void
    {
        $empty = ['resepsi_date' => null, 'resepsi_venue' => null, 'resepsi_maps_link' => null];

        $this->assertNull($this->wedding(['event_type' => 'both'], $empty)->events->resepsi);
        $this->assertNotNull($this->wedding([], $empty)->events->resepsi, 'Undangan lama tanpa event_type');
    }

    public function test_optional_events_appear_only_when_filled_in(): void
    {
        $this->assertNull($this->wedding()->events->unduhMantu);
        $this->assertNull($this->wedding()->events->streamingUrl);

        $events = $this->wedding([
            'unduh_mantu_date' => '2027-03-01',
            'unduh_mantu_time' => '10:00',
            'streaming_link' => 'https://stream.example/x',
        ])->events;

        $this->assertSame('Senin', $events->unduhMantu->dayName());
        $this->assertSame('1 Maret 2027', $events->unduhMantu->longDate());
        $this->assertSame('10:00 WIB - Selesai', $events->unduhMantu->time);
        $this->assertSame('https://stream.example/x', $events->streamingUrl);
    }

    public function test_builder_switches_are_on_by_default_and_can_be_turned_off(): void
    {
        $default = $this->wedding();
        $this->assertTrue($default->countdown->enabled);
        $this->assertTrue($default->showTurutMengundang);
        $this->assertTrue($default->photobooth->enabled);
        $this->assertNotNull($default->hashtag);
        $this->assertSame('Jl. Satu', $default->gift->address);

        $off = $this->wedding([
            'countdown_enabled' => false,
            'turut_mengundang_enabled' => false,
            'photobooth_enabled' => false,
            'hashtag_enabled' => false,
            'gift_address_enabled' => false,
        ]);
        $this->assertFalse($off->countdown->enabled);
        $this->assertFalse($off->showTurutMengundang);
        $this->assertFalse($off->photobooth->enabled);
        $this->assertNull($off->hashtag);
        $this->assertSame('', $off->gift->address);
    }

    public function test_a_cleared_quote_reference_stays_empty(): void
    {
        $this->assertSame('Q.S Ar-Rum : 21', $this->wedding()->quote->reference);
        $this->assertSame('', $this->wedding(['quran_ref' => ''])->quote->reference);
    }

    /** @return array<string, array{array<string, string>, bool}> */
    public static function verses(): array
    {
        return [
            'never filled in' => [[], true],
            'the same verse, written differently' => [['quran_ref' => 'QS. Ar-Rūm: 21'], true],
            'another verse' => [['quran_ref' => 'QS. An-Nisa: 1'], false],
            'another verse of the same chapter' => [['quran_ref' => 'QS. Ar-Rum: 211'], false],
            'no reference' => [['quran_ref' => ''], false],
        ];
    }

    /** @param  array<string, string>  $styles */
    #[DataProvider('verses')]
    public function test_the_arabic_verse_appears_only_above_its_own_translation(array $styles, bool $shown): void
    {
        $this->assertSame($shown, $this->wedding($styles, theme: 'wedding-walasuji')->quote->arabic !== null);
        $this->assertNull($this->wedding($styles, theme: 'royal-gold')->quote->arabic);
    }

    /** @return array<string, array{array<string, string>}> */
    public static function untouchedTexts(): array
    {
        $filledIn = ['cover_subtitle' => 'The Wedding of', 'welcome_message' => WeddingTypeDefinition::DEFAULT_WELCOME, 'quran_ref' => 'Q.S Ar-Rum : 21'];

        return [
            'never saved from the Builder' => [[]],
            'saved as the Builder filled it in' => [[...$filledIn, 'quran_verse' => WeddingTypeDefinition::DEFAULT_VERSE]],
            'saved with the older verse' => [[...$filledIn, 'quran_verse' => WeddingTypeDefinition::PREFILLED_TEXT['quran_verse'][1]]],
        ];
    }

    /** @param  array<string, string>  $styles */
    #[DataProvider('untouchedTexts')]
    public function test_a_theme_with_its_own_tradition_replaces_text_nobody_wrote(array $styles): void
    {
        $bali = $this->wedding($styles, theme: 'agung-bali');

        $this->assertSame('Pawiwahan', $bali->cover->subtitle);
        $this->assertStringContainsString('Ida Sang Hyang Widhi Wasa', $bali->welcomeMessage);
        $this->assertStringStartsWith('“Tetaplah kalian berdua', $bali->quote->verse);
        $this->assertSame('Rg Weda X.85.42', $bali->quote->reference);
        $this->assertStringNotContainsString('Widhi', $this->wedding($styles, theme: 'royal-gold')->welcomeMessage);
    }

    public function test_the_words_of_the_couple_win_over_those_of_the_theme(): void
    {
        $bali = $this->wedding([
            'cover_subtitle' => 'Undangan', 'welcome_message' => 'Kami mengundang Anda.',
            'quran_verse' => 'Cinta itu sabar.', 'quran_ref' => '',
        ], theme: 'agung-bali');

        $this->assertSame(
            ['Undangan', 'Kami mengundang Anda.', 'Cinta itu sabar.', ''],
            [$bali->cover->subtitle, $bali->welcomeMessage, $bali->quote->verse, $bali->quote->reference],
        );
    }

    public function test_stories_skip_empty_rows_and_understand_the_old_format(): void
    {
        Storage::fake('public')->put('story/a.jpg', 'foto');

        $stories = $this->wedding([], ['love_story' => [
            ['title' => 'Kenal', 'date' => '2020', 'story' => 'Teks lama', 'image' => 'story/a.jpg'],
            ['title' => '', 'description' => ' ', 'date' => ''],
        ]])->stories;

        $this->assertCount(1, $stories);
        $this->assertSame('Teks lama', $stories[0]->description);
        $this->assertSame(img_url('story/a.jpg'), $stories[0]->photoUrl);
    }

    public function test_a_photo_whose_file_is_gone_is_left_out(): void
    {
        $styles = ['quote_image' => 'quote.jpg', 'closing_image' => 'closing.jpg', 'background_image' => 'bg.jpg', 'photobooth_frame' => 'frame.png'];
        $invitation = $this->invitation($styles, [
            'cover_image' => 'cover.jpg', 'groom_photo' => 'groom.jpg', 'bride_photo' => 'bride.jpg',
            'love_story' => [['title' => 'Kenal', 'image' => 'story.jpg']],
        ]);
        $invitation->photos()->createMany([['path' => 'gone.jpg', 'order' => 0], ['path' => 'kept.jpg', 'order' => 1]]);

        $disk = Storage::fake('public');
        $disk->put('kept.jpg', 'foto');
        $wedding = $this->make($invitation->fresh());

        foreach ([
            $wedding->cover->photoUrl, $wedding->couple->groom->photoUrl, $wedding->couple->bride->photoUrl,
            $wedding->quote->photoUrl, $wedding->closingPhotoUrl, $wedding->appearance->backgroundUrl, $wedding->photobooth->framePath,
        ] as $photo) {
            $this->assertNull($photo);
        }

        $this->assertSame([img_url('kept.jpg')], array_column($wedding->gallery->photos, 'url'));
        $this->assertSame(img_url('kept.jpg'), $wedding->stories[0]->photoUrl, 'Kisah memakai foto galeri yang masih ada');

        $disk->put('cover.jpg', 'foto');
        $this->assertSame(img_url('cover.jpg'), $this->make($invitation)->cover->photoUrl);
    }

    public function test_gallery_keeps_wide_photos_wide(): void
    {
        Storage::fake('public');
        foreach (['wide.png' => [600, 200], 'tall.png' => [200, 300]] as $file => [$width, $height]) {
            ob_start();
            imagepng(imagecreatetruecolor($width, $height));
            Storage::disk('public')->put($file, ob_get_clean());
        }

        $invitation = $this->invitation();
        $invitation->photos()->createMany([['path' => 'wide.png', 'order' => 0], ['path' => 'tall.png', 'order' => 1]]);
        [$wide, $tall] = $this->make($invitation)->gallery->photos;

        $this->assertTrue($wide->isWide());
        $this->assertSame(2.4, $wide->displayRatio());
        $this->assertFalse($tall->isWide());
    }

    /** @return array<string, array{string, ?string}> */
    public static function youtubeLinks(): array
    {
        $embed = 'https://www.youtube.com/embed/abcdefghijk?rel=0';

        return [
            'watch' => ['https://www.youtube.com/watch?v=abcdefghijk', $embed],
            'short link' => ['https://youtu.be/abcdefghijk?si=x', $embed],
            'shorts' => ['https://youtube.com/shorts/abcdefghijk', $embed],
            'other site' => ['https://evil.example/embed/abcdefghijk', null],
            'script' => ['javascript:alert(1)', null],
        ];
    }

    #[DataProvider('youtubeLinks')]
    public function test_only_youtube_links_are_embedded(string $link, ?string $expected): void
    {
        $gallery = $this->wedding(['youtube_url' => $link])->gallery;

        $this->assertSame($expected, $gallery->youtubeUrl);
        $this->assertSame($expected !== null, $gallery->isVisible());
    }

    public function test_bank_accounts_get_a_logo_or_a_branded_badge(): void
    {
        [$bca, $syariah, $mandiri, $other] = $this->wedding([], ['bank_accounts' => [
            ['bank' => 'Bank BCA', 'account_number' => '1234567890', 'account_name' => 'Andi'],
            ['bank' => 'BCA Syariah', 'account_number' => '1'],
            ['bank' => 'Bank Mandiri', 'account_number' => '2'],
            ['bank' => 'Bank Antah', 'account_number' => '3'],
            ['bank' => '', 'account_number' => ''],
        ]])->gift->accounts;

        $this->assertStringContainsString('Bank_Central_Asia', $bca->logoUrl);
        $this->assertSame('1234 5678 90', $bca->groupedNumber());
        $this->assertStringContainsString('logo-bcas', $syariah->logoUrl);
        $this->assertNull($mandiri->logoUrl);
        $this->assertSame('mandiri', $mandiri->brand()->label);
        $this->assertSame('Bank Antah', $other->brand()->label);
    }

    public function test_demo_photos_never_reach_a_customer_invitation(): void
    {
        $customer = $this->wedding();
        $this->assertNull($customer->couple->groom->photoUrl);
        $this->assertNull($customer->cover->photoUrl);
        $this->assertSame([], $customer->gallery->photos);

        $demo = $this->make($customer = (new Invitation)->typeDefinition()->buildDemoInvitation());
        $this->assertNotNull($demo->couple->groom->photoUrl);
        $this->assertNotSame([], $demo->gallery->photos);
    }

    public function test_invalid_text_color_falls_back_to_the_theme(): void
    {
        $this->assertNull($this->wedding(['text_color' => 'merah'])->appearance->textColor);
        $this->assertSame('#AABBCC', $this->wedding(['text_color' => 'abc'])->appearance->textColor);
    }

    public function test_the_primary_color_counts_only_where_the_theme_offers_it(): void
    {
        $chosen = ['custom_colors' => ['primary' => '#123456']];

        $this->assertSame('#123456', $this->wedding([], $chosen, 'wedding-walasuji')->appearance->primaryColor);
        $this->assertNull($this->wedding([], $chosen, 'royal-gold')->appearance->primaryColor);
        $this->assertNull($this->wedding([], [], 'wedding-walasuji')->appearance->primaryColor);
    }

    public function test_each_theme_decides_which_sections_are_dark(): void
    {
        $this->assertTrue(ThemeManifest::for('royal-gold')->isDeep('countdown'));
        $this->assertFalse(ThemeManifest::for('royal-gold')->isDeep('couple'));
        $this->assertTrue(ThemeManifest::for('wedding-walasuji')->isDeep('couple'));
        $this->assertFalse(ThemeManifest::for('wedding-walasuji')->isDeep('countdown'));
        $this->assertFalse(ThemeManifest::for('crimson-botanical')->isDeep('gift'));
    }

    public function test_unknown_theme_is_reported(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ThemeManifest::for('tidak-ada');
    }

    public function test_every_file_in_the_manifests_exists(): void
    {
        foreach (config('wedding-themes') as $slug => $config) {
            $manifest = ThemeManifest::for($slug);
            $config = Arr::only($config, ['music', 'bank_logos', 'ornaments', 'demo']);

            array_walk_recursive($config, function (string $path) use ($manifest) {
                $this->assertFileExists($manifest->assetFile($path));
            });
        }
    }

    /**
     * @param  array<string, mixed>  $styles
     * @param  array<string, mixed>  $attributes
     */
    private function wedding(array $styles = [], array $attributes = [], string $theme = self::THEME): WeddingThemeData
    {
        return $this->make($this->invitation($styles, $attributes), $theme);
    }

    private function make(Invitation $invitation, string $theme = self::THEME): WeddingThemeData
    {
        return app(WeddingThemeDataFactory::class)->make($invitation, ThemeManifest::for($theme));
    }

    /**
     * @param  array<string, mixed>  $styles
     * @param  array<string, mixed>  $attributes
     */
    private function invitation(array $styles = [], array $attributes = []): Invitation
    {
        return Invitation::factory()->create([
            'groom_nickname' => 'Andi',
            'bride_nickname' => 'Rina',
            'akad_address' => 'Jl. Satu',
            'custom_styles' => $styles,
            ...$attributes,
        ]);
    }
}
