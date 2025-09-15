<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Показать форму регистрации
    public function showRegister()
    {
        return view('auth.register');
    }

    // Обработать регистрацию пользователя
    public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'surname' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'birthday' => 'nullable|date',
        'city' => 'nullable|string|max:255',
        'relationship_status' => 'required|in:не указан,женат,влюблен,не женат,помолвлен',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // добавляем validation для аватара
    ]);

    $avatarPath = null;

    if ($request->hasFile('avatar')) {
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
    }

    $user = User::create([
        'name' => $request->name,
        'surname' => $request->surname,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'birthday' => $request->birthday,
        'city' => $request->city,
        'relationship_status' => $request->relationship_status,
        'avatar' => $avatarPath,
    ]);

    Auth::login($user);

    return redirect()->route('layouts.app');
}


    // Показать форму входа
    public function showLogin()
    {
        return view('auth.login');
    }

    // Обработать вход
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('layouts.app'));
        }

        return back()->withErrors([
            'email' => 'Некорректные данные для входа',
        ])->onlyInput('email');
    }

    // Выход из системы
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
