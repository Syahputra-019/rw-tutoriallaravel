<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;


class LoginController extends Controller
{
    public function view()
    {
        return view('formlogin');
    }

    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // cek kredensial
        $credentials = $request->only('email', 'password');

        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            
            Auth::login($user);

            if ($user->role === 'superadmin') {
                return redirect('/superadmin');
            } else if ($user->role === 'penulis') {
                return redirect('/penulis');
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    // function untuk logout
    public function logout(Request $request)
    {
        // logout user
        Auth::logout();

        // hapus sesi
        $request->session()->invalidate();
        // regenerasi scrf token
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleProviderCallback()
    {
        try {
        $user = Socialite::driver('google')->user();
        $finduser = User::where('gauth_id', $user->id)->first();
        if ($finduser) {
            Auth::login($finduser);
            return redirect('/setelahlogin');
        } else {
            $newUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'gauth_id' => $user->id,
                'gauth_type' => 'google',
                'password' => Hash::make(Str::random(24)),
            ]);
            Auth::login($newUser);
            return redirect('/setelahlogin');
        }
    } catch (Exception $e) {
        dd($e->getMessage());
    }
    }

    public function create()
{
    return view('/setelahlogin'); // pastikan file view ada di resources/views/auth/login.blade.php
}
}
