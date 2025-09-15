@extends('layouts.app')

@section('content')
<h2>Регистрация</h2>

<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    @csrf

    <label>Имя</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required autofocus>
    @error('name') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Фамилия</label><br>
    <input type="text" name="surname" value="{{ old('surname') }}" required>
    @error('surname') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Username</label><br>
    <input type="text" name="username" value="{{ old('username') }}" required>
    @error('username') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Email</label><br>
    <input type="email" name="email" value="{{ old('email') }}" required>
    @error('email') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Пароль</label><br>
    <input type="password" name="password" required>
    @error('password') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Подтверждение пароля</label><br>
    <input type="password" name="password_confirmation" required>
    <br>

    <label>День рождения</label><br>
    <input type="date" name="birthday" value="{{ old('birthday') }}">
    @error('birthday') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Город</label><br>
    <input type="text" name="city" value="{{ old('city') }}">
    @error('city') <div style="color: red;">{{ $message }}</div> @enderror
    <br>

    <label>Статус отношений</label><br>
    <select name="relationship_status" required>
        @php
            $statuses = ['не указан', 'женат', 'влюблен', 'не женат', 'помолвлен'];
        @endphp
        @foreach($statuses as $status)
            <option value="{{ $status }}" @if(old('relationship_status') === $status) selected @endif>{{ $status }}</option>
        @endforeach
    </select>
    @error('relationship_status') <div style="color: red;">{{ $message }}</div> @enderror
    <br><br>

     <label>Аватар</label><br>
    <input type="file" name="avatar" accept="image/*">
    @error('avatar') <div style="color: red;">{{ $message }}</div> @enderror
    <br><br>

    <button type="submit">Зарегистрироваться</button>
</form>

@endsection
