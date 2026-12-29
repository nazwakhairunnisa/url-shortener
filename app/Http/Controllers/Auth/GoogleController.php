<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return $this->fail('Login Google gagal. Silakan coba lagi.');
        }

        // Email yang belum terverifikasi tidak boleh dipakai untuk menautkan akun.
        if (! $google->getEmail() || ! ($google->user['email_verified'] ?? false)) {
            return $this->fail('Email akun Google kamu belum terverifikasi.');
        }

        $email = strtolower($google->getEmail());

        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $email)->first();

        if ($user?->role === 'admin') {
            return redirect('/panel-minul/login');
        }

        // Email sama, tapi sudah tertaut ke akun Google lain.
        if ($user?->google_id && $user->google_id !== $google->getId()) {
            return $this->fail('Email ini sudah tertaut ke akun Google lain.');
        }

        if (! $user) {
            $user = User::create([
                'name' => $google->getName() ?: $email,
                'email' => $email,
                'google_id' => $google->getId(),
            ]);
        } elseif (! $user->google_id) {
            $user->update(['google_id' => $google->getId()]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->with('error', $message);
    }
}