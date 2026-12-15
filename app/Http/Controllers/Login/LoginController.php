<?php

namespace App\Http\Controllers\Login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Menampilkan halaman form login
    public function index()
    {
        return view('login.login');
    }

    // Memproses data login
    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => ['required'], // bisa email, username, atau no_hp
            'password' => ['required'],
        ]);

        $loginInput = $request->input('login');
        $password = $request->input('password');

        // Cari user berdasarkan email, username, atau no_hp
        $user = User::where('email', $loginInput)
            ->orWhere('username', $loginInput)
            ->orWhere('no_hp', $loginInput)
            ->first();

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user); // login user
            $request->session()->regenerate();

            return redirect()->intended('dashboard')->with('success', 'Anda berhasil login.');
        }

        return back()->withErrors([
            'login' => 'Email, username, no HP, atau password salah.',
        ])->onlyInput('login');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda berhasil logout.');
    }
}
