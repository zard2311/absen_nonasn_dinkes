<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Rules\StrongPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function doLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $hashedPassword = hash('sha256', $request->password);
        
        $user = Pegawai::where('username', $request->username)
                       ->where('passwd', $hashedPassword)
                       ->first();

        if ($user) {
            $hasRemember = Schema::hasColumn('pegawai', 'remember_token');
            Auth::login($user, $hasRemember);
            $request->session()->regenerate();
            $user->lastlogin = now();
            $user->save();

            if (!StrongPassword::isStrong((string) $request->password)) {
                session(['must_change_password' => true]);
                session()->flash(
                    'warning_password',
                    'Kata sandi Anda belum memenuhi kebijakan keamanan terbaru (minimal 12 karakter yang mengandung huruf kapital, huruf nonkapital, angka, dan karakter spesial). Segera perbarui kata sandi Anda.'
                );
                return redirect()->route('profile.index', ['tab' => 'keamanan']);
            }

            session()->forget('must_change_password');
            Log::info('Login OK. Redirecting to dashboard.');
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'username' => 'Kombinasi username & password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}