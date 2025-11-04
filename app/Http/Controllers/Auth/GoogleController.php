<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    // Redirect ke halaman login Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Callback dari Google setelah login
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login')->withErrors('Gagal login dengan Google.');
        }

        $user = User::where('google_id', $googleUser->id)
            ->orWhere('email', $googleUser->email)
            ->first();

        if (!$user) {
            session(['google_register' => [
                'email' => $googleUser->email,
                'fullname' => $googleUser->name,
                'google_id' => $googleUser->id,
            ]]);
            return redirect()->route('register.google.complete');
        } else {
            if (!$user->google_id) {
                $user->update(['google_id' => $googleUser->id]);
            }
        }
        Auth::login($user);
        if ($user->role === 'petugas' || $user->role === 'admin') {
            return redirect()->intended(route('petugas.index'));
        } else {
            return redirect()->intended(route('pasien.index'));
        }
    }

    public function showGoogleProfileComplete()
    {
        $googleRegister = session('google_register');
        if (!$googleRegister) {
            return redirect()->route('register');
        }
        return view('auth.register-google-complete', [
            'email' => $googleRegister['email'],
            'fullname' => $googleRegister['fullname'] ?? '',
        ]);
    }
    public function completeGoogleProfile(Request $request)
    {
        $googleRegister = session('google_register');
        if (!$googleRegister) {
            return redirect()->route('register');
        }
        
        $request->validate([
            'fullname' => 'required|string|max:100|regex:/^[a-zA-Z\s\'\-\.]+$/u',
            'nomor_hp' => 'required|regex:/^[0-9]{10,15}$/|unique:users,nomor_hp',
            'role' => 'required|in:pasien,petugas',
        ], [
            'nomor_hp.regex' => 'Nomor HP harus 10-15 digit angka.',
            'fullname.regex' => 'Nama hanya boleh mengandung huruf, spasi, tanda hubung, dan apostrof.',
        ]);
        
        // Generate username dari fullname
        $baseUsername = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $request->fullname));
        $username = $baseUsername;
        $counter = 1;
        
        // Pastikan username unik
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }
        
        $user = User::create([
            'name' => strip_tags(trim($request->fullname)), // Tambahkan ini
            'username' => $username,
            'fullname' => strip_tags(trim($request->fullname)),
            'email' => $googleRegister['email'],
            'google_id' => $googleRegister['google_id'],
            'role' => $request->role,
            'nomor_hp' => preg_replace('/[^0-9]/', '', $request->nomor_hp),
            'whatsapp' => preg_replace('/[^0-9]/', '', $request->nomor_hp),
            'password' => bcrypt(str()->random(60)),
        ]);
        session()->forget('google_register');
        Auth::login($user);
        if ($user->role === 'petugas') {
            return redirect()->route('petugas.index');
        } else {
            return redirect()->route('pasien.index');
        }
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
