@extends('layouts.app')

@section('content')
<div class="profile-edit__page">
    <h2>Редактировать</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <form class="form__wrap" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="name">Имя:</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="surname">Фамилия:</label>
        <input type="text" id="surname" name="surname" value="{{ old('surname', $user->surname) }}">
        @error('surname')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="username">Логин:</label>
        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}">
        @error('username')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="birthday">Дата рождения:</label>
        <input type="date" id="birthday" name="birthday" value="{{ old('birthday', $user->birthday ? $user->birthday->format('Y-m-d') : '') }}">
        @error('birthday')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="city">Город:</label>
        <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}">
        @error('city')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="relationship_status">Семейное положение:</label>
<select id="relationship_status" name="relationship_status">
    <option value="">-- Выберите статус --</option>
    @foreach($enumValues as $value)
        <option value="{{ $value }}" 
            {{ old('relationship_status', $user->relationship_status) === $value ? 'selected' : '' }}>
            {{ ucfirst($value) }}
        </option>
    @endforeach
</select>
@error('relationship_status')
    <div class="error">{{ $message }}</div>
@enderror


        <label for="avatar">Аватар:</label>
        <input type="file" id="avatar" name="avatar" accept="image/*">
        @error('avatar')
            <div class="error">{{ $message }}</div>
        @enderror

        @if($user->avatar)
            <div class="avatar__wrap">
                <img class="avatar" src="{{ asset('storage/' . $user->avatar) }}" alt="Текущий аватар">
            </div>
        @endif

        <button class="save__btn" type="submit">Сохранить</button>
    </form>
</div>
@endsection
