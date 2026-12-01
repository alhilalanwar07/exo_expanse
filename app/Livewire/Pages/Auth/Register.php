<?php

namespace App\Livewire\Pages\Auth;

use App\Enums\InvitationType;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $intendedType = '';

    public string $intendedTheme = '';

    public function mount(): void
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

    public function loginLinkUrl(): string
    {
        $params = array_filter([
            'type' => $this->intendedType !== '' ? $this->intendedType : null,
            'theme' => $this->intendedTheme !== '' ? $this->intendedTheme : null,
        ]);

        return route('login', $params);
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }

    public function register()
    {
        $validated = $this->validate();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return $this->redirect(route('verification.notice'));
    }

    public function render()
    {
        return view('livewire.pages.auth.register');
    }
}
