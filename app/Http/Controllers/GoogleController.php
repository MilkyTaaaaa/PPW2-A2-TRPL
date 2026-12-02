<?php

namespace App\Http\Controllers;
use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use App\Mail\LoginBaruMail;
use Illuminate\Support\Facades\Mail;

class GoogleController extends Controller
{

    public function redirect()
    {
        /** @var \Laravel\Socialite\Two\AbstractProvider $google */
        $google = Socialite::driver('google');

        return $google
            ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            if (!str_ends_with($googleUser->getEmail(), '@mail.ugm.ac.id')) {
            return redirect()->route('login')
                ->with('error', 'Login hanya diperbolehkan menggunakan email UGM.');
        }

        } catch (\Throwable $e) {
            Log::error('Google OAuth Callback Error', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            return redirect()->route('login')
                ->with('error', 'Login Google gagal: ' . $e->getMessage());
        }

        try {
            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            $userBaru = false;

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => now(),
                    'level' => 'user',
                ]);

                $userBaru = true;

            } else {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);
            }

            Auth::login($user, true);

            $request->session()->regenerate();

            Mail::to($user->email)->queue(
                new LoginBaruMail(
                    $user->name,
                    now()->format('d-m-Y H:i:s'),
                    $request->ip()
                )
            );

            if ($userBaru) {
                KirimEmailSelamatDatang::dispatch($user);

                $admin = User::where('level', 'admin')->first();

                if ($admin) {
                    $admin->notify(
                        new UserBaruNotification($user))
                            ->delay(now()->addSeconds(15)
                    );
                }
            }

            return redirect()->intended(route('buku.index'))
                ->with('success', 'Selamat datang, ' . $user->name . '!');

        } catch (\Throwable $e) {
            Log::error('Google User Processing Error', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            return redirect()->route('login')
                ->with('error', 'Gagal memproses akun Google: ' . $e->getMessage());
        }
    }
}
