<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $this->auth->iniciarSesion(
            $request->validated('correo'),
            $request->validated('password'),
            $request->boolean('recordarme'),
        );

        $request->session()->regenerate(); // evita fijación de sesión

        return redirect()->intended(route('inicio'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken(); // token CSRF nuevo

        return redirect()->route('login')->with('exito', 'Sesión cerrada.');
    }
}
