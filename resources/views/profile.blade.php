@extends('layouts.app')

@section('sidebar')
    @include('partials.sidebar')
@endsection

@section('content')
<main class="profile-main">
    <section class="profile-header">
        <div class="profile-info">
            <div class="row-status">
                <div class="profile-title">{{ $user->name }} {{ $user->surname }}</div>
                <span class="status"></span>
            </div>
            <div class="profile-subtext">{{ '@' . $user->username }}</div>
            <div class="profile-details">
                <div class="profile-details-label">День рождения:</div>
                <span>{{ optional($user->birthday)->format('d F Y') ?? 'Не указан' }}</span>

                <div class="profile-details-label">Город:</div>
                <span>
                    @if($user->city)
                        <a class="profile-detail-link" href="#">{{ $user->city }}</a>
                    @else
                        Не указан
                    @endif
                </span>

                <div class="profile-details-label">Статус отношений:</div>
                <span>{{ $user->relationship_status ?? 'Не указан' }}</span>
            </div>

            <div class="profile-actions">
                <a class="profile-detail-link" href="#">Показать подробную информацию</a>
            </div>

            <div class="profile-stats">
                <div class="profile-stats-block">
                    <div class="profile-stats-num">{{ $user->friends_count ?? 999 }}</div>
                    <div class="profile-stats-label">друзей</div>
                </div>
                <div class="profile-stats-block">
                    <div class="profile-stats-num">{{ $user->followers_count ?? 999 }}</div>
                    <div class="profile-stats-label">подписчиков</div>
                </div>
                <div class="profile-stats-block">
                    <div class="profile-stats-num">{{ $user->photos_count ?? 999 }}</div>
                    <div class="profile-stats-label">фотографий</div>
                </div>
                <div class="profile-stats-block">
                    <div class="profile-stats-num">{{ $user->tags_count ?? 32 }}</div>
                    <div class="profile-stats-label">отметки</div>
                </div>
                <div class="profile-stats-block">
                    <div class="profile-stats-num">{{ $user->videos_count ?? 9 }}</div>
                    <div class="profile-stats-label">видеозаписей</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Галерея фотографий пользователя -->
   <section class="profile-photos">
    <div class="profile-photos-header">
        <span>
            <span class="profile-photos-title">Мои фотографии</span>
            <span class="profile-photos-count">
                {{-- Считаем количество --}}
                {{ ($user->avatar ? 1 : 0) + $news->filter(fn($item) => $item->media_path)->count() }}
            </span>
        </span>
        <a class="profile-photos-showall" href="#">показать все</a>
    </div>
    <div class="photos-gallery">
        {{-- Аватар --}}
        @if ($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Аватар пользователя" class="photo-item">
        @endif

        {{-- Фото из новостей --}}
        @foreach ($news as $item)
            @if ($item->media_path)
                <img src="{{ asset('storage/' . $item->media_path) }}" alt="Фото новости" class="photo-item">
            @endif
        @endforeach
    </div>
</section>


    <section class="profile-feed">
    @if($news->isEmpty())
        <p class="empty">Упс, новостей пока нет.</p>
    @else
        @foreach ($news as $item)
            <div class="feed-entry">
                <div class="feed-header">
                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/prof.png') }}" alt="аватар" class="feed-avatar">
                    <div>
                        <span class="feed-author">{{ $user->name }} {{ $user->surname }}</span>
                        <span class="feed-date">{{ $item->created_at->format('d M в H:i') }}</span>
                    </div>
                </div>

                <div class="can_flex">
                    <div class="feed-text">
                        {{ $item->content }}
                    </div>
                    @can('delete', $item)
                        <form action="{{ route('news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Вы уверены?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                        </form>
                    @endcan
                </div>

                {{-- Вывод фото новости, если есть --}}
                @if ($item->media_path)
                    <div class="feed-photos">
                        <img src="{{ asset('storage/' . $item->media_path) }}" alt="news photo">
                    </div>
                @endif
            </div>
        @endforeach
    @endif
</section>


    <div class="add__news" title="Добавить новость">
        <div class="img">
            <img src="{{ asset('images/Group 36.svg') }}" alt="Добавить новость">
        </div>
    </div>

    <div class="popup-blur-wrapper" id="popupBlur" style="display: none;">
        <div class="modal-window">
            <div class="window">
                <button class="modal-close" id="closeModal">
                    <img src="{{ asset('images/Arrow 1.svg') }}" alt="">
                </button>

                <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <textarea name="content" required placeholder="Содержание новости..."></textarea>
                    <input type="file" name="media_path" accept="image/*">
                    <button type="submit">Добавить</button>
                </form>
            </div>
        </div>
    </div>

</main>
@endsection


