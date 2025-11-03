<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Додамо іконки Bootstrap для дзвіночка --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<div id="app">

    <header class="p-3 mb-3 border-bottom">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">

                {{-- Логотип --}}
                <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-dark text-decoration-none">
                    <strong>ProjectManager</strong>
                </a>

                @auth
                    {{-- Навігація --}}
                    <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0 ms-4">
                        <li><a href="/main" class="nav-link px-2 link-secondary">Головна</a></li>
                        <li><a href="{{ route('projects') }}" class="nav-link px-2 link-dark">Проєкти</a></li>
                        <li><a href="{{ route('users') }}" class="nav-link px-2 link-dark">Користувачі</a></li>

                        {{--
                        ==================================
                        ПОЧАТОК: ВАШ БЛОК СПОВІЩЕНЬ
                        ==================================
                        --}}
                        <li class="nav-item">
                            {{--
                                Посилання веде на роут, який ми назвали 'notifications.index'.
                                Якщо ви назвали його 'notification' (в однині),
                                не забудьте виправити тут на route('notification').
                            --}}
                            <a class="nav-link px-2 link-dark position-relative" href="{{ route('notification') }}">
                                {{-- Іконка дзвіночка --}}
                                <i class="bi bi-bell-fill"></i>

                                {{--
                                    Це і є лічильник.
                                    Він бере змінну $unreadNotifications з AppServiceProvider.
                                --}}
                                @if(isset($unreadNotifications) && $unreadNotifications->count() > 0)
                                    <span class="position-absolute top-1 start-75 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6em;">
                                        {{ $unreadNotifications->count() }}
                                        <span class="visually-hidden">непрочитаних сповіщень</span>
                                    </span>
                                @endif
                            </a>
                        </li>
                        {{--
                        ==================================
                        КІНЕЦЬ: ВАШ БЛОК СПОВІЩЕНЬ
                        ==================================
                        --}}
                    </ul>

                    {{-- Випадаюче меню профілю --}}
                    @if (!in_array(Route::currentRouteName(), ['profile', 'profile.edit']))
                        <div class="dropdown text-end">
                            <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">

                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                         alt="{{ auth()->user()->name }}"
                                         class="rounded-circle"
                                         style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    <strong>{{ Auth::user()->name }}</strong>
                                @endif

                            </a>
                            <ul class="dropdown-menu text-small">
                                <li><a class="dropdown-item" href="{{ route('profile') }}">Мій профіль</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Вийти</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endif
                @endauth

                @guest
                    <div class="text-end ms-auto">
                        <a href="{{ route('login') }}" role="button" class="btn btn-outline-dark me-2">Увійти</a>
                        <a href="{{ route('register') }}" role="button" class="btn btn-primary">Реєстрація</a>
                    </div>
                    @endGuest
            </div>
        </div>
    </header>
    <main class="py-4">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
