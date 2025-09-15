@extends('layouts.app')

@section('content')
<h2>Вход</h2>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <label>Email</label><br>
    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Пароль</label><br>
    <input type="password" name="password" required>
    @error('password') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>
        <input type="checkbox" name="remember"> Запомнить меня
    </label><br><br>

    <button type="submit">Войти</button>
</form>

@endsection
