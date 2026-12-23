<?php

namespace App\Livewire\Admin;

use App\Domain\Invitations\ThemeTemplates;
use App\Domain\Invitations\Wedding\CustomTheme;
use App\Domain\Invitations\Wedding\ThemeSections;
use App\Enums\InvitationType;
use App\Models\Theme;
use App\Services\ImageService;
use App\Services\ThemeBuilderService;
use Closure;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class ThemeBuilder extends Component
{
    use WithFileUploads;

    private const METADATA = [
        'name', 'slug', 'description', 'category', 'invitation_type', 'view_file', 'is_active', 'is_premium',
    ];

    #[Locked]
    public ?int $themeId = null;

    // Metadata
    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public string $category = '';

    public string $invitation_type = 'wedding';

    public string $view_file = ThemeTemplates::CUSTOM;

    public bool $is_active = true;

    public bool $is_premium = false;

    // Design of a theme made here; one that ships with the app brings its own
    public string $primary_color = CustomTheme::DEFAULTS['primary_color'];

    public string $secondary_color = CustomTheme::DEFAULTS['secondary_color'];

    public string $accent_color = CustomTheme::DEFAULTS['accent_color'];

    public string $text_color = CustomTheme::DEFAULTS['text_color'];

    public string $heading_color = CustomTheme::DEFAULTS['heading_color'];

    public string $background_color = CustomTheme::DEFAULTS['background_color'];

    public string $heading_font = CustomTheme::DEFAULTS['heading_font'];

    public string $body_font = CustomTheme::DEFAULTS['body_font'];

    public string $accent_font = CustomTheme::DEFAULTS['accent_font'];

    public int $container_max_width = CustomTheme::DEFAULTS['container_max_width'];

    public int $heading_size = CustomTheme::DEFAULTS['heading_size'];

    public string $border_radius = CustomTheme::DEFAULTS['border_radius'];

    public int $overlay_opacity = CustomTheme::DEFAULTS['overlay_opacity'];

    public string $button_style = CustomTheme::DEFAULTS['button_style'];

    public string $custom_css = CustomTheme::DEFAULTS['custom_css'];

    // File uploads
    public $thumbnail;

    /** @var array<string, TemporaryUploadedFile> Position => picture for the frame */
    public array $frameUploads = [];

    // UI state
    #[Url(history: true)]
    public string $activeTab = 'metadata';

    // Import JSON
    public string $importJson = '';

    public bool $showImportModal = false;

    /** @var array<string, array{id: string, enabled: bool, config: array<string, string>}> */
    public array $sectionsConfig = [];

    /** @var array<string, string> Position => path of the picture */
    public array $frameConfig = [];

    /**
     * Mount component: create mode or edit mode.
     */
    public function mount(?int $id = null): void
    {
        if ($id) {
            $this->fillFromTheme(Theme::findOrFail($id));
            // The other tabs belong to the settings of a theme made here
            $this->activeTab = $this->isCustom ? $this->activeTab : 'metadata';
        } else {
            $this->sectionsConfig = ThemeSections::merge([]);
        }
    }

    protected function fillFromTheme(Theme $theme): void
    {
        $this->themeId = $theme->id;
        $this->name = $theme->name;
        $this->slug = $theme->slug;
        $this->description = $theme->description ?? '';
        $this->category = $theme->category ?? '';
        $this->invitation_type = $theme->invitationType()->value;
        $this->view_file = $theme->component();
        $this->is_active = $theme->is_active;
        $this->is_premium = $theme->is_premium;

        foreach (CustomTheme::DEFAULTS as $setting => $default) {
            $this->{$setting} = $theme->{$setting} ?? $default;
        }

        $this->sectionsConfig = ThemeSections::merge($theme->sections_config['sections'] ?? []);
        $this->frameConfig = array_filter($theme->sections_config['frame'] ?? []);
    }

    /**
     * Auto-generate slug from name.
     */
    public function updatedName(): void
    {
        if (! $this->themeId) {
            $this->slug = Str::slug($this->name);
        }
    }

    /**
     * A design made for another type of event cannot show this one.
     */
    public function updatedInvitationType(): void
    {
        $this->view_file = ThemeTemplates::resolve($this->view_file, InvitationType::resolve($this->invitation_type));
    }

    /**
     * Designs that can show the chosen type of event, named as in the catalog.
     *
     * @return array<string, string>
     */
    #[Computed]
    public function templates(): array
    {
        $names = Theme::pluck('name', 'slug');

        return collect(ThemeTemplates::for(InvitationType::resolve($this->invitation_type)))
            ->mapWithKeys(function (string $component) use ($names): array {
                $slug = Str::after($component, 'themes.');

                return [$component => $component === ThemeTemplates::CUSTOM
                    ? 'Desain sendiri (atur warna, huruf, dan bagian di halaman ini)'
                    : $names[$slug] ?? Str::headline($slug)];
            })
            ->all();
    }

    #[Computed]
    public function isCustom(): bool
    {
        return $this->view_file === ThemeTemplates::CUSTOM;
    }

    /**
     * Get available Google Fonts.
     */
    #[Computed]
    public function availableFonts(): array
    {
        return ThemeBuilderService::getAvailableFonts();
    }

    /**
     * Get theme categories.
     */
    #[Computed]
    public function categories(): array
    {
        return Theme::CATEGORIES;
    }

    /**
     * Get predefined color palettes.
     */
    #[Computed]
    public function colorPresets(): array
    {
        return [
            'Royal Gold' => [
                'primary' => '#C9A227', 'secondary' => '#1A1A1A', 'accent' => '#E8D5A3',
                'text' => '#4A4A4A', 'heading' => '#1A1A1A', 'background' => '#FDF8F0',
            ],
            'Rose Garden' => [
                'primary' => '#D4A5A5', 'secondary' => '#3D3D3D', 'accent' => '#9CAF88',
                'text' => '#5A5A5A', 'heading' => '#3D3D3D', 'background' => '#FFFBFC',
            ],
            'Sage Nature' => [
                'primary' => '#6B8E6B', 'secondary' => '#2D3B2D', 'accent' => '#C4A35A',
                'text' => '#4A5548', 'heading' => '#2D3B2D', 'background' => '#F5F7F2',
            ],
            'Midnight Dark' => [
                'primary' => '#f59e0b', 'secondary' => '#0f172a', 'accent' => '#fbbf24',
                'text' => '#e2e8f0', 'heading' => '#f8fafc', 'background' => '#1e293b',
            ],
            'Islamic Noir' => [
                'primary' => '#D4AF37', 'secondary' => '#1a1a1a', 'accent' => '#FFD700',
                'text' => '#f0f0f0', 'heading' => '#D4AF37', 'background' => '#050505',
            ],
            'Mystic Forest' => [
                'primary' => '#134640', 'secondary' => '#071A18', 'accent' => '#D4AF37',
                'text' => '#E8E3D1', 'heading' => '#D4AF37', 'background' => '#071A18',
            ],
            'Clean Minimal' => [
                'primary' => '#1f2937', 'secondary' => '#f8fafc', 'accent' => '#f59e0b',
                'text' => '#374151', 'heading' => '#111827', 'background' => '#f8fafc',
            ],
            'Burgundy Adat' => [
                'primary' => '#5d071f', 'secondary' => '#3d0d19', 'accent' => '#d4b051',
                'text' => '#ffffff', 'heading' => '#d4b051', 'background' => '#5d071f',
            ],
        ];
    }

    /**
     * Apply a color preset.
     */
    public function applyPreset(string $presetName): void
    {
        $presets = $this->colorPresets;

        if (isset($presets[$presetName])) {
            $preset = $presets[$presetName];
            $this->primary_color = $preset['primary'];
            $this->secondary_color = $preset['secondary'];
            $this->accent_color = $preset['accent'];
            $this->text_color = $preset['text'];
            $this->heading_color = $preset['heading'];
            $this->background_color = $preset['background'];
        }
    }

    /**
     * Handle thumbnail upload.
     */
    public function updatedThumbnail(): void
    {
        $this->validate([
            'thumbnail' => 'image|max:2048',
        ]);
    }

    /**
     * Store a picture for the frame as soon as it is chosen, so the preview can show it.
     */
    public function updatedFrameUploads(TemporaryUploadedFile $upload, string $position): void
    {
        abort_unless(array_key_exists($position, CustomTheme::FRAME_POSITIONS), 404);

        $this->validate(["frameUploads.{$position}" => 'image|max:2048']);

        $path = app(ImageService::class)->storeAsWebp($upload, ImageService::THEME_FRAME_DIRECTORY);

        if ($path) {
            $this->frameConfig[$position] = '/storage/'.$path;
            $this->dispatch('toast', message: 'Gambar '.Str::lower(CustomTheme::FRAME_POSITIONS[$position]).' berhasil diunggah.', type: 'success');
        }

        unset($this->frameUploads[$position]);
    }

    /**
     * Take a picture out of the frame. Its file goes once the theme is saved, because
     * invitations keep showing it until then.
     */
    public function removeFrame(string $position): void
    {
        unset($this->frameConfig[$position]);
    }

    /**
     * Available invitation types for the metadata dropdown.
     *
     * @return array<string, string>
     */
    #[Computed]
    public function invitationTypeOptions(): array
    {
        return InvitationType::availableOptions();
    }

    /**
     * Save theme (create or update).
     */
    public function save(bool $redirect = false): void
    {
        $allowedTypes = implode(',', array_keys(InvitationType::availableOptions()));

        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:themes,slug,'.$this->themeId,
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:100',
            'invitation_type' => 'required|string|in:'.$allowedTypes,
            'view_file' => ['required', Rule::in(ThemeTemplates::for(InvitationType::resolve($this->invitation_type)))],
            'is_active' => 'boolean',
            'is_premium' => 'boolean',
            ...($this->isCustom ? $this->designRules() : []),
        ], attributes: ['view_file' => 'desain']);

        // Handle thumbnail upload
        $thumbnailUrl = null;
        if ($this->thumbnail) {
            // Delete old thumbnail if editing
            if ($this->themeId) {
                $theme = Theme::find($this->themeId);
                if ($theme && $theme->thumbnail_url && str_starts_with($theme->thumbnail_url, '/storage/')) {
                    $oldPath = str_replace('/storage/', '', $theme->thumbnail_url);
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $imageService = app(ImageService::class);
            $path = $imageService->storeAsWebp($this->thumbnail, 'themes');
            $thumbnailUrl = '/storage/'.$path;
        }

        $data = $this->themeAttributes();

        if ($thumbnailUrl) {
            $data['thumbnail_url'] = $thumbnailUrl;
        }

        if ($this->themeId) {
            $theme = Theme::findOrFail($this->themeId);
            $previousFrame = $theme->sections_config['frame'] ?? [];
            $theme->update($data);
            $this->deleteUnusedFrames($previousFrame);
            $message = 'Tema berhasil diperbarui.';
        } else {
            $theme = Theme::create($data);
            $message = 'Tema baru berhasil dibuat.';
        }

        $this->fillFromTheme($theme);
        $this->thumbnail = null;
        $this->dispatch('toast', message: $message, type: 'success');

        if ($redirect) {
            $this->redirect(route('admin.themes'), navigate: true);
        }
    }

    /**
     * Save and redirect back to list.
     */
    public function saveAndClose(): void
    {
        $this->save(redirect: true);
    }

    /** @return array<string, mixed> */
    private function designRules(): array
    {
        return [
            ...array_fill_keys(
                ['primary_color', 'secondary_color', 'accent_color', 'text_color', 'heading_color', 'background_color'],
                ['required', 'regex:/^#([0-9a-f]{3}){1,2}$/i'],
            ),
            'heading_font' => 'required|string|max:100',
            'body_font' => 'required|string|max:100',
            'accent_font' => 'required|string|max:100',
            'container_max_width' => 'required|integer|min:300|max:800',
            'heading_size' => 'required|integer|min:16|max:72',
            'border_radius' => 'required|string|max:20',
            'overlay_opacity' => 'required|integer|min:0|max:100',
            'button_style' => 'required|string|in:rounded,pill,square,boxy',
            'custom_css' => ['nullable', 'string', 'max:10000', function (string $attribute, string $css, Closure $fail): void {
                if (! ThemeBuilderService::validateCustomCss($css)) {
                    $fail('Custom CSS mengandung kode berbahaya. Hapus javascript:, <script>, expression(), atau behavior:.');
                }
            }],
            'sectionsConfig.*.config.*' => 'nullable|string|max:1000',
        ];
    }

    /**
     * The row this form stands for. The settings of a theme that ships with the app are left
     * alone, because its design does not follow them.
     *
     * @return array<string, mixed>
     */
    private function themeAttributes(): array
    {
        $attributes = $this->only(self::METADATA);

        if (! $this->isCustom) {
            return $attributes;
        }

        $saved = $this->themeId ? Theme::find($this->themeId)?->sections_config : null;

        return [
            ...$attributes,
            ...$this->only(array_keys(CustomTheme::DEFAULTS)),
            'sections_config' => [
                ...$saved ?? [],
                'sections' => array_values(ThemeSections::merge($this->sectionsConfig)),
                'frame' => $this->frameConfig,
            ],
        ];
    }

    /**
     * Copies of a theme share its pictures, so only one that no theme shows anymore is deleted.
     *
     * @param  array<string, string|null>  $previousFrame
     */
    private function deleteUnusedFrames(array $previousFrame): void
    {
        foreach (array_diff(array_filter($previousFrame), $this->frameConfig) as $path) {
            $file = ImageService::THEME_FRAME_DIRECTORY.'/'.basename($path);

            if ($path === '/storage/'.$file && Theme::where('sections_config', 'like', '%'.basename($path).'%')->doesntExist()) {
                Storage::disk('public')->delete($file);
            }
        }
    }

    public function resetColors(): void
    {
        $this->reset('primary_color', 'secondary_color', 'accent_color', 'text_color', 'heading_color', 'background_color');
    }

    public function resetFonts(): void
    {
        $this->reset('heading_font', 'body_font', 'accent_font', 'heading_size');
    }

    public function resetLayout(): void
    {
        $this->reset('container_max_width', 'border_radius', 'overlay_opacity', 'button_style');
    }

    /**
     * Export current form state as JSON string.
     */
    #[Computed]
    public function exportJson(): string
    {
        return json_encode([
            ...$this->only([...self::METADATA, ...array_keys(CustomTheme::DEFAULTS)]),
            // Pictures of the frame stay behind: another site does not have the files
            'sections_config' => ['sections' => array_values($this->sectionsConfig)],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Import theme from JSON string.
     */
    public function importFromJson(): void
    {
        $this->validate([
            'importJson' => 'required|string',
        ]);

        try {
            $data = json_decode($this->importJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $this->addError('importJson', 'Format JSON tidak valid: '.$e->getMessage());

            return;
        }

        if (! is_array($data)) {
            $this->addError('importJson', 'Isi JSON harus berupa pengaturan tema.');

            return;
        }

        foreach ([...self::METADATA, ...array_keys(CustomTheme::DEFAULTS)] as $property) {
            if (is_scalar($value = $data[$property] ?? null)) {
                settype($value, gettype($this->{$property}));
                $this->{$property} = $value;
            }
        }

        $type = InvitationType::resolve($this->invitation_type);
        $this->invitation_type = $type->value;
        $this->view_file = ThemeTemplates::resolve($this->view_file, $type);
        $this->sectionsConfig = ThemeSections::merge($data['sections_config']['sections'] ?? $this->sectionsConfig);

        $this->showImportModal = false;
        $this->importJson = '';
        $this->dispatch('toast', message: 'Data JSON berhasil diimpor ke form. Klik Simpan untuk menyimpan.', type: 'success');
    }

    /**
     * Hand the form as it is now to the page in the preview frame, then let it reload.
     */
    public function refreshPreview(): void
    {
        session()->put(ThemePreview::SESSION_KEY, $this->themeAttributes());

        $this->dispatch('preview-updated');
    }

    public function render()
    {
        return view('livewire.admin.theme-builder');
    }
}
