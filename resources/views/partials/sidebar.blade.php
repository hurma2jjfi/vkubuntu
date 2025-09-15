<aside class="sidebar">
    <nav class="sidebar-menu">
        @if ($user && $user->avatar)
        <div class="edit__wrap">
            <img class="profile__img" src="{{ asset('storage/' . $user->avatar) }}" alt="Profile">
            <form action="{{ route('profile.edit') }}" method="GET">
            <button type="submit">Редактировать</button>
            </form>
        </div>
           
        @else
            <img class="profile__img" src="{{ asset('images/prof.png') }}" alt="Profile">
        @endif
    </nav>
    <div class="sidebar-card-empty">Мои друзья: <span>0</span></div>
    <div class="sidebar-card-empty">Мои подарки: <span>0</span></div>
</aside>
