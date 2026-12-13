<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class UserManagement extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    #[Url(history: true)]
    public string $roleFilter = '';

    #[Url(history: true)]
    public string $statusFilter = '';

    public bool $isUserModalOpen = false;

    public bool $isDeleteModalOpen = false;

    public ?int $editingUserId = null;

    public ?int $deletingUserId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $role = 'user';

    public bool $is_active = true;

    protected function rules(): array
    {
        return [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.$this->editingUserId,
            'password' => $this->editingUserId ? 'nullable|min:8' : 'required|min:8',
            'role' => 'required|in:admin,user',
            'is_active' => 'boolean',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function createUser(): void
    {
        $this->resetFields();
        $this->is_active = true;
        $this->isUserModalOpen = true;
    }

    public function editUser(int $id): void
    {
        $this->resetFields();
        $user = User::findOrFail($id);

        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->is_active = $user->isActive();

        $this->isUserModalOpen = true;
    }

    public function saveUser(): void
    {
        $this->validate();

        $isEditing = (bool) $this->editingUserId;

        if ($isEditing) {
            $user = User::findOrFail($this->editingUserId);

            if (auth()->id() === $user->id && ! $this->is_active) {
                $this->dispatch('toast', message: 'Anda tidak bisa menonaktifkan akun sendiri.', type: 'error');

                return;
            }

            $user->name = $this->name;
            $user->email = $this->email;
            $user->role = $this->role;
            $user->is_active = $this->is_active;

            if ($this->password !== '') {
                $user->password = Hash::make($this->password);
            }

            if ($this->is_active && ! $user->hasVerifiedEmail()) {
                $user->email_verified_at = now();
            }

            $user->save();

            if (! $user->is_active) {
                $user->revokeAllSessions();
            }

            $toastMessage = 'User berhasil diperbarui.';
        } else {
            $user = new User;
            $user->name = $this->name;
            $user->email = $this->email;
            $user->role = $this->role;
            $user->password = Hash::make($this->password);
            $user->is_active = $this->is_active;
            $user->email_verified_at = now();
            $user->save();

            $toastMessage = $user->is_active
                ? 'User berhasil ditambahkan dan langsung aktif digunakan.'
                : 'User berhasil ditambahkan dengan status nonaktif.';
        }

        $this->isUserModalOpen = false;
        $this->resetFields();

        $this->dispatch('toast', message: $toastMessage, type: 'success');
    }

    public function toggleUserStatus(int $id): void
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            $this->dispatch('toast', message: 'Anda tidak bisa menonaktifkan akun sendiri.', type: 'error');

            return;
        }

        $nextActive = ! $user->isActive();
        $user->is_active = $nextActive;

        if ($nextActive && ! $user->hasVerifiedEmail()) {
            $user->email_verified_at = now();
        }

        $user->save();

        if (! $nextActive) {
            $user->revokeAllSessions();
        }

        $this->dispatch(
            'toast',
            message: $nextActive
                ? "Akun {$user->name} berhasil diaktifkan."
                : "Akun {$user->name} berhasil dinonaktifkan.",
            type: 'success'
        );
    }

    public function activateUnverifiedUser(int $id): void
    {
        $user = User::findOrFail($id);
        $user->is_active = true;

        if (! $user->hasVerifiedEmail()) {
            $user->email_verified_at = now();
        }

        $user->save();

        $this->dispatch('toast', message: "Akun {$user->name} berhasil diverifikasi dan siap digunakan.", type: 'success');
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingUserId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function deleteUser(): void
    {
        if ($this->deletingUserId) {
            if (auth()->id() === $this->deletingUserId) {
                $this->isDeleteModalOpen = false;
                $this->dispatch('toast', message: 'Anda tidak bisa menghapus akun sendiri.', type: 'error');

                return;
            }

            $user = User::findOrFail($this->deletingUserId);
            $user->revokeAllSessions();
            $user->delete();

            $this->dispatch('toast', message: 'User berhasil dihapus.', type: 'success');
        }

        $this->isDeleteModalOpen = false;
        $this->deletingUserId = null;
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'email', 'password', 'role', 'editingUserId']);
        $this->is_active = true;
        $this->resetValidation();
    }

    public function render()
    {
        $users = User::query()
            ->when(trim((string) $this->search) !== '', function ($query): void {
                $term = '%'.trim((string) $this->search).'%';
                $query->where(function ($subQuery) use ($term): void {
                    $subQuery->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term);
                });
            })
            ->when(in_array($this->roleFilter, ['admin', 'user'], true), function ($query): void {
                $query->where('role', $this->roleFilter);
            })
            ->when($this->statusFilter === 'active', fn ($query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
        ]);
    }
}
