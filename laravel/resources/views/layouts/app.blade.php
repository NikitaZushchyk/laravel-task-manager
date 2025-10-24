<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project Manager</title>

    <!-- Підключаємо Bootstrap CSS через CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div id="app">

    <!-- ======================= ХЕДЕР ПОЧИНАЄТЬСЯ ТУТ ======================= -->
    <header class="p-3 mb-3 border-bottom">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">

                {{-- Логотип. Клас me-lg-auto звідси ВИДАЛЕНО --}}
                <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-dark text-decoration-none">
                    <strong>ProjectManager</strong>
                </a>

                @auth
                    {{-- Навігація. Клас me-lg-auto ДОДАНО сюди. --}}
                    {{-- Також додано me-2 для невеликого відступу від лого --}}
                    <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0 ms-4">
                        <li><a href="/main" class="nav-link px-2 link-secondary">Головна</a></li>
                        <li><a href="{{ route('projects') }}" class="nav-link px-2 link-dark">Проєкти</a></li>
                        <li><a href="{{ route('users') }}" class="nav-link px-2 link-dark">Користувачі</a></li>
                    </ul>

                    {{-- Випадаюче меню профілю залишається без змін --}}
                    @if (!in_array(Route::currentRouteName(), ['profile', 'profile.edit']))
                        <div class="dropdown text-end">
                            <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">

                                {{-- === ОСЬ ТВОЯ ЗМІНА === --}}
                                @if(auth()->user()->avatar)
                                    {{-- Якщо є аватар - показуємо його --}}
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                         alt="{{ auth()->user()->name }}"
                                         class="rounded-circle"
                                         style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    {{-- Якщо аватара немає - показуємо ім'я --}}
                                    <strong>{{ Auth::user()->name }}</strong>
                                @endif
                                {{-- ======================= --}}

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
                    {{-- Для гостя кнопки відразу відштовхуємо вправо --}}
                    <div class="text-end ms-auto">
                        <a href="/login" role="button" class="btn btn-outline-dark me-2">Увійти</a>
                        <a href="/register" role="button" class="btn btn-primary">Реєстрація</a>
                    </div>
                @endguest

            </div>
        </div>
    </header>
    <!-- ======================= ХЕДЕР ЗАКІНЧУЄТЬСЯ ТУТ ======================= -->

    <main class="py-4">
        {{-- Сюди буде вставлятися унікальний контент кожної сторінки --}}
        @yield('content')
    </main>

    {{-- Тут в майбутньому можна буде додати футер --}}

</div>

<!-- Підключаємо Bootstrap JS через CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
