<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            "name"=> ["required","string", "max:255"],
            "email"=> ['required', 'string', 'max:255', 'unique:users,email'],
            'password'=> ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create([
            'name'=> $validated['name'],
            'email'=> $validated['email'],
            'password'=> Hash::make($validated['password']),
        ]);

        Auth::login($user);
        return redirect()->route('account.index')->with('success','Cuenta creada e iniciada sesión.');
    }

    public function login(Request $request)
    {
        // $credentials = $request->only("email","password");

        $credentials = $request->validate([
            'email'=> ['required', 'email'],
            'password'=> ['required', 'string', 'min:8'],
        ]);

        if(!Auth::attempt($credentials)) {
            return redirect()
                ->route("auth.login")
                ->withInput()
                ->with('feedback.message', 'Las credenciales ingresadas no coinciden.');
        }

        $request->session()->regenerate();

        return redirect()
            ->route('account.index')
            ->with('feedback.message','Sesión iniciada con éxito.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('auth.login')
            ->with('feedback.message','Sesión cerrada con éxito.');
    }
}
