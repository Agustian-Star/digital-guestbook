<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('user.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ], [
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format alamat email tidak valid.',
        'password.required' => 'Kata sandi wajib diisi.',
    ]);

    $credentials = $request->only('email', 'password');
    Log::info('Login attempt:', $credentials);

    // Cek sebagai admin
    if (Auth::guard('admin')->attempt($credentials)) {
        Log::info('Admin logged in:', ['email' => $request->email]);
        return redirect()->route('admin.dashboard');
    }

    // Cek sebagai user
    if (Auth::guard('web')->attempt($credentials)) {
        Log::info('User logged in:', ['email' => $request->email]);
        return redirect()->route('user.dashboard');
    }

    Log::warning('Login failed:', $credentials);

    return back()->withErrors([
        'email' => 'Email atau kata sandi yang Anda masukkan tidak valid. Silakan coba lagi.',
    ]);
}

    public function logout(Request $request)
    {
        $guard = $request->session()->get('guard', 'web');

        Auth::guard($guard)->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
