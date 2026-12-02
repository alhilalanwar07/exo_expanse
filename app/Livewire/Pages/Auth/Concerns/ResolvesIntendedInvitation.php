<?php

namespace App\Livewire\Pages\Auth\Concerns;

use App\Enums\InvitationType;
use App\Models\Theme;
use Livewire\Attributes\Computed;

trait ResolvesIntendedInvitation
{
    public string $intendedType = '';

    public string $intendedTheme = '';

    protected function captureIntendedInvitation(): void
    {
        $rawType = is_string(request('type')) ? strtolower(trim(request('type'))) : '';
        $resolvedType = InvitationType::tryFrom($rawType);

        if ($resolvedType && $resolvedType->isAvailable()) {
            $this->intendedType = $resolvedType->value;

            $rawTheme = is_string(request('theme')) ? trim(request('theme')) : '';
            if ($rawTheme !== '' && preg_match('/^[a-z0-9-]+$/i', $rawTheme)) {
                $this->intendedTheme = $rawTheme;
            }

            $params = array_filter([
                'type' => $this->intendedType,
                'theme' => $this->intendedTheme !== '' ? $this->intendedTheme : null,
            ]);

            session()->put('url.intended', route('invitations.create', $params));
        }
    }

    /**
     * @return array<string, string>
     */
    protected function intendedQueryParams(): array
    {
        return array_filter([
            'type' => $this->intendedType !== '' ? $this->intendedType : null,
            'theme' => $this->intendedTheme !== '' ? $this->intendedTheme : null,
        ]);
    }

    #[Computed]
    public function intendedTypeEnum(): ?InvitationType
    {
        if ($this->intendedType === '') {
            return null;
        }

        $resolved = InvitationType::tryFrom($this->intendedType);

        return ($resolved && $resolved->isAvailable()) ? $resolved : null;
    }

    #[Computed]
    public function intendedThemeName(): ?string
    {
        $type = $this->intendedTypeEnum;
        if (! $type || $this->intendedTheme === '') {
            return null;
        }

        return Theme::where('is_active', true)
            ->forType($type)
            ->where('slug', $this->intendedTheme)
            ->value('name');
    }

    /**
     * @return array<int, InvitationType>
     */
    #[Computed]
    public function availableEventTypes(): array
    {
        return InvitationType::available();
    }
}
