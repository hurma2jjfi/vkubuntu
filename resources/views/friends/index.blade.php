@extends('layouts.app')

@section('content')
<div class="friends__page">
    <div class="wrapper">
    <h2>Пользователи</h2>

    <form class="fom_wrap" method="GET" action="{{ route('friends.index') }}" class="search-form">
        <input
            type="text"
            name="search"
            placeholder="Поиск пользователей..."
            value="{{ request('search') }}"
            class="search-input"
            autocomplete="off"
        />
        <button class="search" type="submit" class="search-button" aria-label="Поиск">
            Поиск
        </button>
    </form>

    @if($users->isEmpty())
    <div class="empty">
      <p>Пользователей не найдено.</p>
    </div>   
    @else
        <ul class="user-list">
            @foreach($users as $user)
                <li class="user-list-item">
                    <div class="row-data">
                          @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Аватар {{ $user->name }}" class="user-avatar">
                    @else
                        <img src="{{ asset('images/prof.png') }}" alt="Аватар по умолчанию" class="user-avatar">
                    @endif
                    <div class="user-info">
                        <span class="user-name">{{ $user->name }} {{ $user->surname }}</span>
                        <span class="user-username">{{ '@' . $user->username }}</span>
                    </div>
                    </div>
                    
                </li>
            @endforeach
        </ul>
    @endif
@endsection
    </div>
</div>
   


