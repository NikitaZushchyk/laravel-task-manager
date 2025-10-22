@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <h1 class="h2 mb-4">Мій Профіль</h1>

                {{-- ГОЛОВНИЙ БЛОК: АВАТАР ТА ІНФО --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-start">

                            {{-- Місце для Аватара (Заглушка) --}}
                            <div class="flex-shrink-0 me-3">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                         alt="{{ auth()->user()->name }}"
                                         class="rounded-circle"
                                         style="width: 100px; height: 100px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center text-white"
                                         style="width: 100px; height: 100px; font-size: 32px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            {{-- Інформація про користувача --}}
                            <div class="flex-grow-1">
                                <h3 class="h4 card-title mb-1">{{ Auth::user()->name }}</h3>
                                <p class="card-text text-muted">{{ Auth::user()->email }}</p>

                                <hr>

                                <p class="card-text small text-muted mb-0">
                                    Аккаунт створено: {{ Auth::user()->created_at->format('d.m.Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- БЛОК "РЕДАГУВАТИ ПРОФІЛЬ" --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Налаштування профілю</h5>
                        <p class="card-text text-muted">Оновіть дані свого профілю та змініть пароль.</p>
                        <a href="{{ route('profile.edit') }}" {{-- Переконайся, що роут існує --}}
                        class="btn btn-primary">
                            Редагувати профіль
                        </a>
                    </div>
                </div>

                {{-- ====================================================== --}}
                {{-- БЛОК "ВЕРИФІКАЦІЯ ПОШТИ" (НОВИЙ) --}}
                {{-- ====================================================== --}}
                @if (auth()->user() && ! auth()->user()->hasVerifiedEmail())
                    <div class="card mb-4 border-warning">
                        <h5 class="card-header bg-warning-subtle text-warning-emphasis border-warning">
                            Підтвердження Email
                        </h5>
                        <div class="card-body">
                            <p class="card-text text-warning-emphasis">
                                Ваша email адреса <strong class="text-dark">{{ auth()->user()->email }}</strong> не підтверджена.
                            </p>
                            <p class="card-text text-muted small">
                                Будь ласка, натисніть кнопку нижче, щоб ми відправили вам лист із посиланням для верифікації.
                            </p>

                            {{-- Форма для повторної відправки --}}
                            <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    Відправити лист
                                </button>
                            </form>

                            {{-- Повідомлення про успішну відправку --}}
                            @if (session('message'))
                                <div class="alert alert-success mt-3 mb-0" role="alert">
                                    {{ session('message') }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                {{-- ====================================================== --}}
                {{-- КІНЕЦЬ НОВОГО БЛОКУ --}}
                {{-- ====================================================== --}}


                {{-- БЛОК "ВИХІД" --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Вихід з аккаунту</h5>
                        {{-- Вихід має бути POST-запитом для безпеки (CSRF) --}}
                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                Вийти
                            </button>
                        </form>
                    </div>
                </div>

                {{-- БЛОК "ВИДАЛИТИ АККАУНТ" (НЕБЕЗПЕЧНА ЗОНА) --}}
                <div class="card border-danger">
                    <h5 class="card-header bg-danger-subtle text-danger-emphasis border-danger">
                        Небезпечна зона
                    </h5>
                    <div class="card-body">
                        <p class="card-text text-danger-emphasis">
                            Після видалення вашого облікового запису всі його ресурси та дані будуть остаточно видалені. Цю дію неможливо скасувати.
                        </p>

                        {{-- Форма для видалення (метод DELETE) --}}
                        <form method="POST" action="{{ route('profile.destroy') }}" {{-- Переконайся, що роут існує --}}
                        onsubmit="return confirm('Ви впевнені, що хочете видалити свій аккаунт?');">
                            @csrf
                            @method('DELETE')
                            <div class="mb-3">
                                <label for="password" class="form-label text-danger-emphasis">
                                    Для підтвердження введіть свій пароль:
                                </label>
                                <input type="password"
                                       class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       required>
                                {{--
                                    Примітка: Я додав 'userDeletion' до @error.
                                    Це назва Error Bag. Корисно, якщо на сторінці
                                    є кілька форм з полем 'password', щоб помилки
                                    не плуталися. У твоєму контролері видалення
                                    треба буде так само обробляти помилку.
                                --}}
                                @error('password', 'userDeletion')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-danger">
                                Видалити аккаунт
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
