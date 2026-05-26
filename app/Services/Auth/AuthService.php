<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use function Symfony\Component\Clock\now;

class AuthService
{
    public function cekLogin(array $credentials, bool $remember = false): bool
    {
        $email = $credentials['email'] ?? '';
        $password = $credentials['password'] ?? '';

        // 1. Cari user berdasarkan email terlebih dahulu
        $user = User::where('email', $email)->first();

        if (!$user) {
            activity()
                ->withProperties(['email' => $email, 'ip' => request()->ip()])
                ->log('Login failed: User not found');

            throw ValidationException::withMessages([
                'email' => 'Incorrect credentials',
            ]);
        }

        // 2. Jika is_active == false
        if (!$user->is_active) {
            activity()->performedOn($user)->causedBy($user)->log('Login denied: Account is disabled');

            throw ValidationException::withMessages([
                'email' => 'Your account is not active, please contact your administrator',
            ]);
        }

        // 3. Jika is_locked == true
        if ($user->is_locked) {
            activity()->performedOn($user)->causedBy($user)->log('Login denied: Account locked');

            throw ValidationException::withMessages([
                'email' => 'Your account is locked.',
            ]);
        }

        // 4 & 5. Gunakan Auth::attempt untuk memverifikasi password & mengamankan session sekaligus
        if (!Auth::attempt(['email' => $email, 'password' => $password], $remember)) {

            // Menggunakan forceFill() agar bebas dari cek $fillable di model User
            $user->forceFill([
                'login_attempt' => $user->login_attempt + 1
            ])->save();

            if ($user->login_attempt > 5) {
                $user->forceFill(['is_locked' => true])->save();

                activity()->performedOn($user)->causedBy($user)->log('Your account has been locked because you entered the incorrect credentials more than 5 times');

                throw ValidationException::withMessages([
                    'email' => 'Your account is locked.',
                ]);
            }

            activity()->performedOn($user)->causedBy($user)->withProperties(['attempt' => $user->login_attempt])->log('Login failed: Invalid password');

            throw ValidationException::withMessages([
                'email' => 'Invalid credential',
            ]);
        }

        // --- JIKA BERHASIL LOGIN ---

        // Amankan data tracking dengan forceFill()
        $user->forceFill([
            'login_attempt' => 0,
            'last_login'    => now(),
            'login_from'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
        ])->save();

        activity()
            ->performedOn($user)
            ->causedBy($user)
            ->withProperties(['ip' => request()->ip()])
            ->log('Authentication successful');

        // Regenerasi session agar aman dari session fixation
        request()->session()->regenerate();

        return true;
    }
}
