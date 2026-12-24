<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\UserCreatedMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'lowercase', 'max:255', 'unique:users,email'],
            'password' => security_password_rules(),
            'role' => ['required', Rule::in(['admin', 'editor'])],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;
        $user = User::create($data);

        if ((string) setting('notify_new_user', '0') === '1') {
            $recipient = (string) setting('notify_admin_email', auth()->user()->email);
            if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                try {
                    Mail::to($recipient)->send(new UserCreatedMail($user, auth()->user()));
                } catch (\Throwable $exception) {
                    report($exception);
                }
            }
        }

        return back()->with('success', 'Kullanıcı başarıyla oluşturuldu.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'lowercase', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => security_password_rules(false),
            'role' => ['required', Rule::in(['admin', 'editor'])],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($user->is(auth()->user()) && (!$data['is_active'] || $data['role'] !== 'admin')) {
            return back()->withErrors(['user' => 'Kendi yönetici hesabınızı pasif yapamaz veya editör rolüne düşüremezsiniz.']);
        }

        if (blank($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return back()->with('success', 'Kullanıcı bilgileri güncellendi.');
    }

    public function toggle(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'Kendi hesabınızı pasif yapamazsınız.']);
        }

        if ($user->is_active && $user->isAdmin() && User::where('role', 'admin')->where('is_active', true)->count() === 1) {
            return back()->withErrors(['user' => 'Sistemde en az bir aktif yönetici bulunmalıdır.']);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'Kullanıcı aktifleştirildi.' : 'Kullanıcı pasifleştirildi.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'Kendi hesabınızı silemezsiniz.']);
        }

        if ($user->isAdmin() && $user->is_active && User::where('role', 'admin')->where('is_active', true)->count() === 1) {
            return back()->withErrors(['user' => 'Sistemde en az bir aktif yönetici bulunmalıdır.']);
        }

        $user->delete();

        return back()->with('success', 'Kullanıcı silindi.');
    }
}
