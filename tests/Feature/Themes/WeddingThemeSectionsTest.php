<?php

namespace Tests\Feature\Themes;

use App\Domain\Invitations\Wedding\Support\Palette;
use App\Domain\Invitations\Wedding\ThemeManifest;
use App\Livewire\Themes\WeddingTheme;
use App\Models\Invitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * What the couple fills in, or switches off, in the Builder decides what guests see.
 */
class WeddingThemeSectionsTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string}> Every theme that is live on <x-themes.wedding.invitation> */
    public static function themes(): array
    {
        $themes = [];

        foreach (require __DIR__.'/../../../config/wedding-themes.php' as $slug => $config) {
            if (isset($config['colors']) && is_subclass_of('App\\Livewire\\Themes\\'.Str::studly($slug), WeddingTheme::class)) {
                $themes[$slug] = ["themes.{$slug}"];
            }
        }

        return $themes;
    }

    #[DataProvider('themes')]
    public function test_everything_from_the_builder_is_shown(string $theme): void
    {
        $this->render($theme, [
            'cover_title' => 'Andi dan Rina',
            'cover_subtitle' => 'Undangan Pernikahan',
            'quote_title' => 'Ayat pilihan kami',
            'quran_verse' => "Baris satu\nbaris dua",
            'quran_ref' => 'QS. An-Nisa: 1',
            'welcome_message' => 'Dengan penuh syukur kami mengundang Anda.',
            'groom_child_order' => 'Putra Kedua Dari',
            'gift_recipient' => 'Ibu Rina',
            'gift_address' => 'Jl. Kado No. 7',
            'hashtag' => '#AndiRinaSelamanya',
            'turut_mengundang' => 'Keluarga besar Makassar',
            'streaming_link' => 'https://stream.example/x',
            'unduh_mantu_date' => '2027-03-01',
            'unduh_mantu_venue' => 'Gedung Serbaguna',
        ], [
            'groom_father' => 'Hasan',
            'instagram_groom' => '@andi',
            'love_story' => [['title' => 'Bertemu', 'date' => '2020', 'description' => 'Di kampus']],
            'bank_accounts' => [['bank' => 'BCA', 'account_number' => '1234567890', 'account_name' => 'Andi']],
            'enable_gift' => true,
        ])->assertSeeInOrder([
            'Undangan Pernikahan', 'Andi dan Rina', '#AndiRinaSelamanya',
            'Ayat pilihan kami', 'Baris satu<br />', 'QS. An-Nisa: 1',
            'Dengan penuh syukur kami mengundang Anda.', 'Putra Kedua Dari', 'Bpk. Hasan', 'instagram.com/andi',
            'id="countdown"', $this->akadTitle($theme), 'Resepsi', 'Unduh mantu', 'Gedung Serbaguna', 'https://stream.example/x',
            'Bertemu', 'Di kampus', '1234 5678 90', 'Ibu Rina', 'Jl. Kado No. 7',
            'id="rsvp"', 'Keluarga besar Makassar',
        ], false);
    }

    #[DataProvider('themes')]
    public function test_sections_without_content_are_left_out(string $theme): void
    {
        $page = $this->render($theme, [
            'event_type' => 'akad_only',
            'countdown_enabled' => false,
            'hashtag_enabled' => false,
            'photobooth_enabled' => false,
            'turut_mengundang_enabled' => false,
        ], ['love_story' => null, 'enable_gift' => false, 'enable_rsvp' => false, 'enable_wishes' => false]);

        $page->assertSee($this->akadTitle($theme));

        foreach (['id="countdown"', 'id="gallery"', 'id="story"', 'id="gift"', 'id="rsvp"', 'Resepsi', 'Photobooth', 'Turut mengundang'] as $absent) {
            $page->assertDontSee($absent, false);
        }
    }

    #[DataProvider('themes')]
    public function test_missing_details_never_become_sample_text(string $theme): void
    {
        $this->render($theme, [], [
            'groom_father' => null, 'groom_mother' => null, 'bride_father' => null, 'bride_mother' => null,
            'akad_date' => null, 'resepsi_date' => null,
            'groom_photo' => null, 'bride_photo' => null, 'cover_image' => null,
        ])
            ->assertDontSee('Lorem')
            ->assertDontSee('Putra dari')
            ->assertDontSee('id="countdown"', false)
            ->assertDontSee('assets/foto/', false);
    }

    #[DataProvider('themes')]
    public function test_chosen_color_and_background_photo_reach_the_page(string $theme): void
    {
        // Clear enough to need no adjustment, even with a photo behind textured paper
        $color = Palette::isReadable('#3B2A20', $this->manifest($theme)->colors()['bg']) ? '#3B2A20' : '#FFF6E8';

        Storage::fake('public')->put('bg/kain.jpg', 'foto');

        $this->render($theme, ['text_color' => $color, 'background_image' => 'bg/kain.jpg'])
            ->assertSee('--theme-text:'.$color, false)
            ->assertSee('wt--photo-bg', false)
            ->assertSee(e('--theme-bg-photo:url("'.img_url('bg/kain.jpg').'")'), false);
    }

    private function akadTitle(string $theme): string
    {
        return $this->manifest($theme)->words('akad') ?? 'Akad nikah';
    }

    private function manifest(string $theme): ThemeManifest
    {
        return ThemeManifest::for(Str::after($theme, 'themes.'));
    }

    /**
     * @param  array<string, mixed>  $styles
     * @param  array<string, mixed>  $attributes
     */
    private function render(string $theme, array $styles = [], array $attributes = []): Testable
    {
        return Livewire::test($theme, [
            'invitation' => Invitation::factory()->create(['custom_styles' => $styles, ...$attributes]),
        ]);
    }
}
