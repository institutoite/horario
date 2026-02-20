<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        $credentials = $request->validate([
            'telefono' => ['required', 'regex:/^[0-9]{8,15}$/'],
            'password' => ['required', 'string'],
        ]);

        // Transformar el teléfono a correo
        $email = $credentials['telefono'] . '@ite.com.bo';
        $loginCredentials = [
            'email' => $email,
            'password' => $credentials['password'],
        ];

        if (! Auth::attempt($loginCredentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'telefono' => 'Las credenciales no coinciden con nuestros registros.',
            ])->onlyInput('telefono');
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'telefono' => ['required', 'regex:/^[0-9]{8,15}$/', 'unique:users,email'],
            'role' => ['required', 'in:parent,teacher'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Transformar el teléfono a correo
        $email = $data['telefono'] . '@ite.com.bo';

        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
