<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    private $adminPin = "1234"; // PIN administrador
    private $userPin = "0000";  // PIN usuario común

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'role' => 'required',
            'pin' => 'required'
        ]);

        if ($request->role === 'admin' && $request->pin === $this->adminPin) {
            session(['role' => 'admin']);
            return redirect()->route('peliculas.index');
        } elseif ($request->role === 'user' && $request->pin === $this->userPin) {
            session(['role' => 'user']);
            return redirect()->route('peliculas.index');
        }

        return back()->with('error', 'Credenciales incorrectas');
    }

    public function logout()
    {
        session()->forget('role');
        return redirect()->route('login');
    }
}
