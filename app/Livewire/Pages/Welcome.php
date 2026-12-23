<?php

namespace App\Livewire\Pages;

use App\Enums\InvitationType;
use App\Models\Theme;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('ExoInvite — Undangan Digital Pernikahan, Ulang Tahun, Aqiqah, Khitanan & Wisuda')]
class Welcome extends Component
{
    #[Url(as: 'kategori', except: 'all')]
    public string $themeTypeFilter = 'all';

    public function setThemeTypeFilter(string $type): void
    {
        if ($type === 'all' || InvitationType::tryFrom($type)?->isAvailable()) {
            $this->themeTypeFilter = $type;
        }
    }

    /**
     * @return array<int, InvitationType>
     */
    #[Computed]
    public function availableTypeTabs(): array
    {
        return InvitationType::available();
    }

    /**
     * @return array<int, InvitationType>
     */
    #[Computed]
    public function comingSoonTypes(): array
    {
        return InvitationType::grouped()['coming_soon'];
    }

    /**
     * Active theme counts grouped by resolved invitation type value.
     *
     * @return array<string, int>
     */
    #[Computed]
    public function typeThemeCounts(): array
    {
        $counts = [];
        foreach (InvitationType::available() as $type) {
            $counts[$type->value] = 0;
        }

        if (! class_exists(Theme::class)) {
            return $counts;
        }

        $rows = Theme::where('is_active', true)
            ->selectRaw("COALESCE(NULLIF(invitation_type, ''), 'wedding') as resolved_type, COUNT(*) as total")
            ->groupBy('resolved_type')
            ->pluck('total', 'resolved_type');

        foreach ($rows as $typeKey => $total) {
            $resolved = InvitationType::resolve((string) $typeKey);
            $counts[$resolved->value] = ($counts[$resolved->value] ?? 0) + (int) $total;
        }

        return $counts;
    }

    #[Computed]
    public function totalActiveThemes(): int
    {
        return array_sum($this->typeThemeCounts);
    }

    #[Computed]
    public function demoUrlForCurrentFilter(): string
    {
        if ($this->themeTypeFilter !== 'all' && InvitationType::tryFrom($this->themeTypeFilter)?->isAvailable()) {
            return route('invitation.demo', ['type' => $this->themeTypeFilter]);
        }

        return route('invitation.demo');
    }

    #[Computed]
    public function demoCtaLabelForCurrentFilter(): string
    {
        if ($this->themeTypeFilter !== 'all') {
            $type = InvitationType::tryFrom($this->themeTypeFilter);
            if ($type?->isAvailable()) {
                return $type->demoCtaLabel();
            }
        }

        return 'Jelajahi Live Demo Tema';
    }

    #[Computed]
    public function themes(): Collection
    {
        if (! class_exists(Theme::class)) {
            return collect([]);
        }

        if ($this->themeTypeFilter !== 'all') {
            return Theme::where('is_active', true)
                ->forType($this->themeTypeFilter)
                ->orderBy('name')
                ->limit(8)
                ->get();
        }

        // For "all", ensure every available invitation type is represented in the first 8 cards
        $allActive = Theme::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selected = collect();
        $selectedIds = [];

        // Phase 1: Pick 1 theme per available type so all active event types appear in the first 8 cards
        foreach (InvitationType::available() as $type) {
            if ($selected->count() >= 8) {
                break;
            }

            $firstMatch = $allActive->first(
                fn (Theme $t) => $t->invitationType() === $type && ! in_array($t->id, $selectedIds, true)
            );

            if ($firstMatch !== null) {
                $selected->push($firstMatch);
                $selectedIds[] = $firstMatch->id;
            }
        }

        // Phase 2: Round-robin one additional theme per available type up to 8 cards
        if ($selected->count() < 8) {
            foreach (InvitationType::available() as $type) {
                if ($selected->count() >= 8) {
                    break;
                }

                $nextMatch = $allActive->first(
                    fn (Theme $t) => $t->invitationType() === $type && ! in_array($t->id, $selectedIds, true)
                );

                if ($nextMatch !== null) {
                    $selected->push($nextMatch);
                    $selectedIds[] = $nextMatch->id;
                }
            }
        }

        // Phase 3: Fill any remaining slots up to 8 from the remaining active themes
        if ($selected->count() < 8) {
            foreach ($allActive as $theme) {
                if ($selected->count() >= 8) {
                    break;
                }
                if (! in_array($theme->id, $selectedIds, true)) {
                    $selected->push($theme);
                    $selectedIds[] = $theme->id;
                }
            }
        }

        return $selected;
    }

    /**
     * Interactive Hero showcase cards for all currently available invitation types.
     *
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function heroPreviewCards(): array
    {
        $samples = [
            'wedding' => [
                'eyebrow' => 'The Wedding of',
                'headline' => 'Andi & Rina',
                'meta' => 'Akad Nikah & Resepsi · RSVP + Amplop Digital',
                'accent' => '#BE5A6A',
                'badge' => 'Akad & Resepsi',
            ],
            'birthday' => [
                'eyebrow' => 'Sweet 17th Celebration',
                'headline' => 'Aurelia Putri Nabila',
                'meta' => 'Preset Elegant & Playful · Info Dress Code',
                'accent' => '#C89B54',
                'badge' => 'Elegant & Playful',
            ],
            'aqiqah' => [
                'eyebrow' => 'Tasyakuran Aqiqah',
                'headline' => 'Muhammad Rayyan',
                'meta' => 'Profil Kelahiran · Doa Aqiqah & 1–2 Sesi',
                'accent' => '#5C7C6B',
                'badge' => 'Putra & Putri',
            ],
            'khitan' => [
                'eyebrow' => 'Walimatul Khitan',
                'headline' => 'Arkanza Pratama',
                'meta' => 'Profil Jagoan Khitan · Doa Anak Sholeh',
                'accent' => '#0F5132',
                'badge' => '1–2 Sesi Acara',
            ],
            'graduation' => [
                'eyebrow' => 'Graduation · Cum Laude',
                'headline' => 'Nadia Azzahra, S.Kom',
                'meta' => 'Gelar, Kampus, Fakultas & Prosesi Wisuda',
                'accent' => '#C59B43',
                'badge' => 'Oxford Navy & Gold',
            ],
        ];

        $allActive = class_exists(Theme::class)
            ? Theme::where('is_active', true)->orderBy('name')->get()
            : collect();

        $cards = [];
        foreach ($this->availableTypeTabs as $type) {
            $sampleTheme = $allActive->first(fn (Theme $t) => $t->invitationType() === $type);
            $meta = $samples[$type->value] ?? [
                'eyebrow' => $type->label(),
                'headline' => 'Undangan '.$type->label(),
                'meta' => $type->tagline(),
                'accent' => '#D97706',
                'badge' => 'Siap Pakai',
            ];

            $createParams = array_filter([
                'type' => $type->value,
                'theme' => $sampleTheme?->slug,
            ]);

            $cards[] = [
                'value' => $type->value,
                'label' => $type->label(),
                'emoji' => $type->emoji(),
                'is_new' => $type->isNewFeature(),
                'eyebrow' => $meta['eyebrow'],
                'headline' => $meta['headline'],
                'meta' => $meta['meta'],
                'accent' => $meta['accent'],
                'badge' => $meta['badge'],
                'thumbnail_url' => $sampleTheme?->protected_thumbnail,
                'demo_url' => route('invitation.demo', ['type' => $type->value]),
                'create_url' => auth()->check()
                    ? route('invitations.create', $createParams)
                    : route('register', $createParams),
            ];
        }

        return $cards;
    }

    public function render()
    {
        return view('livewire.pages.welcome')->layoutData([
            'canonicalUrl' => site_url(),
        ]);
    }
}
