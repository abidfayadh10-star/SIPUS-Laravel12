<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PerpusAuthController extends Controller
{
    public function register() { return view('perpus.register'); }
    public function login() { return view('perpus.login'); }

    public function simpanRegister(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'email' => ['required','email','max:150','unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required','in:pustakawan,anggota'],
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('perpus.login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function cekLogin(Request $request)
    {
        $credentials = $request->validate(['email'=>['required','email'], 'password'=>['required','string']]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('perpus.dashboard'));
        }
        return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');
    }

    public function dashboard()
    {
        return view('perpus.dashboard', ['user'=>Auth::user()]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('perpus.login')->with('success','Anda berhasil logout.');
    }
}
