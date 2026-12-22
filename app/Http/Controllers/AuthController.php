<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['name' => 'required|string', 'password' => 'required|string']);

        if (! Auth::attempt($data)) {
            return back()->withErrors(['name' => 'Nama atau password salah.'])->onlyInput('name');
        }

        $request->session()->regenerate();

        return redirect()->route('permintaan.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
