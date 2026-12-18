<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        $user = User::query()
            ->where('email', $validated['email'])
            ->where('is_active', true)
            ->first();

        if ($user) {
            $token = Str::random(64);
            Cache::put($this->cacheKey($user), Hash::make($token), now()->addMinutes(30));
            $url = URL::temporarySignedRoute(
                'password.reset',
                now()->addMinutes(30),
                ['user' => $user->getKey(), 'token' => $token],
            );

            Mail::raw(
                "Gunakan tautan berikut untuk mengatur ulang kata sandi Anda. Tautan berlaku 30 menit:\n\n".$url,
                fn (Message $message) => $message->to($user->email)->subject('Atur ulang kata sandi LaporWarga'),
            );
        }

        return back()->with('status', 'Jika akun dengan email tersebut tersedia, tautan reset akan dikirim.');
    }

    public function edit(Request $request, User $user, string $token): View
    {
        abort_unless($this->tokenIsValid($user, $token), 403);

        return view('auth.reset-password', [
            'user' => $user,
            'token' => $token,
            'signedQuery' => $request->query(),
        ]);
    }

    public function update(Request $request, User $user, string $token): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! $this->tokenIsValid($user, $token)) {
            abort(403, 'Tautan reset kata sandi sudah tidak berlaku.');
        }

        $user->forceFill([
            'password' => $validated['password'],
            'remember_token' => Str::random(60),
        ])->save();

        Cache::forget($this->cacheKey($user));

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }

    private function tokenIsValid(User $user, string $token): bool
    {
        $hashedToken = Cache::get($this->cacheKey($user));

        return is_string($hashedToken) && Hash::check($token, $hashedToken);
    }

    private function cacheKey(User $user): string
    {
        return 'password-reset:'.$user->getKey();
    }
}
