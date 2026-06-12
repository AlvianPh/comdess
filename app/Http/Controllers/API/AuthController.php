<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kontak;

class AuthController extends Controller
{
    // Login: set session & cookie
    public function login(Request $req)
    {
        $credentials = $req->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (! Auth::attempt($credentials)) {
            return response()->json(['message'=>'Invalid credentials'], 401);
        }

        $req->session()->regenerate();
        return response()->json(['user' => Auth::user()], 200);
    }

    // Ambil data user
    public function me(Request $req)
    {
        return response()->json(['user' => $req->user()]);
    }

    // Logout: hapus session
    public function logout(Request $req)
    {
        Auth::guard('web')->logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return response()->json(['message'=>'Logged out']);
    }
    public function showLoginForm()
{
    $kontak = Kontak::first(); // asumsi hanya ada 1 row
    return view('auth.login', compact('kontak'));
}
}
