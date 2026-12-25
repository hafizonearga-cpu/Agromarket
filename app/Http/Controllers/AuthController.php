<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (! Auth::attempt($data + ['is_active' => true], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah, atau akun dinonaktifkan.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route(Auth::user()->dashboardRoute());
    }

    public function register(Request $request)
    {
        // Admin tidak bisa didaftarkan dari halaman ini
        $data = $request->validate([
            'role' => 'required|in:petani,pembeli',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'farm_name' => 'required_if:role,petani|nullable|string|max:100',
            'farm_location' => 'required_if:role,petani|nullable|string|max:150',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::login($user = User::create($data));
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute())->with('success', 'Selamat datang di AGROMARKET!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
