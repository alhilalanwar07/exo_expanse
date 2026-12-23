<?php

namespace Tests\Feature\Themes;

use App\Models\Invitation;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;

/**
 * 3D Adat Bugis keeps its own page, so what it takes from the Builder is checked apart from the kit.
 */
class AdatBugisThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_families_follow_the_name_order(): void
    {
        $this->open(['name_order' => 'groom_first'])
            ->assertSeeInOrder(['Keluarga Besar Mempelai Pria', 'Keluarga Besar Mempelai Wanita']);

        $this->open(['name_order' => 'bride_first'])
            ->assertSeeInOrder(['Keluarga Besar Mempelai Wanita', 'Keluarga Besar Mempelai Pria']);
    }

    public function test_families_without_names_are_left_out(): void
    {
        $noParents = ['groom_father' => null, 'groom_mother' => null, 'bride_father' => null, 'bride_mother' => null];

        $this->open([], ['groom_father' => null, 'groom_mother' => null])
            ->assertSee('Keluarga Besar Mempelai Wanita')
            ->assertDontSee('Keluarga Besar Mempelai Pria');

        $this->open([], $noParents)->assertDontSee('Turut Mengundang</p>', false);
        $this->open(['turut_mengundang' => 'Keluarga besar Makassar'], $noParents)
            ->assertSee('Turut Mengundang</p>', false)
            ->assertSee('Keluarga besar Makassar');
    }

    public function test_photobooth_follows_the_builder_switch(): void
    {
        $this->open()->assertSee('Buka photobooth')->assertSee('class="wt-booth"', false);

        $this->open(['photobooth_enabled' => false])
            ->assertDontSee('Buka photobooth')
            ->assertDontSee('class="wt-booth"', false);
    }

    public function test_chosen_color_and_background_photo_reach_the_page(): void
    {
        Storage::fake('public')->put('bg/kain.jpg', 'foto');

        $this->open(['text_color' => '#1F4E3D', 'background_image' => 'bg/kain.jpg'])
            ->assertSee('bugis-custom-text', false)
            ->assertSee('bugis-custom-bg', false)
            ->assertSee('--theme-heading:#1F4E3D', false)
            ->assertSee(e('--theme-bg-photo:url("'.img_url('bg/kain.jpg').'")'), false);

        $this->open()
            ->assertDontSee('bugis-custom-text', false)
            ->assertDontSee('bugis-custom-bg', false);
    }

    /**
     * @param  array<string, mixed>  $styles
     * @param  array<string, mixed>  $attributes
     */
    private function open(array $styles = [], array $attributes = []): TestResponse
    {
        $theme = Theme::firstWhere('slug', '3d-adat-bugis-02')
            ?? Theme::factory()->create(['slug' => '3d-adat-bugis-02', 'view_file' => 'themes.3d-adat-bugis-02']);

        $invitation = Invitation::factory()->for($theme)->create([
            'groom_father' => 'Hasan', 'groom_mother' => 'Siti',
            'bride_father' => 'Ahmad', 'bride_mother' => 'Dewi',
            'custom_styles' => $styles,
            ...$attributes,
        ]);

        return $this->get('/i/'.$invitation->slug)->assertOk();
    }
}
