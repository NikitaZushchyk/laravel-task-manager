@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- ===== ВСТАВ ЦЕЙ БЛОК СЮДИ ===== --}}
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                {{-- =================================== --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h2 mb-0">Редагування профілю</h1>
                    <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                        &larr; Назад до профілю
                    </a>
                </div>

                {{-- БЛОК: ОНОВЛЕННЯ АВАТАРА --}}
                <div class="card mb-4">
                    <h5 class="card-header">Змінити аватар</h5>
                    <div class="card-body">

                        {{-- Форма для ЗАВАНТАЖЕННЯ / ОНОВЛЕННЯ аватара --}}
                        <form action="{{ route('avatar.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="d-flex align-items-center">

                                {{-- Поточний Аватар --}}
                                <div class="flex-shrink-0 me-3">
                                    @if(auth()->user()->avatar)
                                        {{-- 1. ПРАВИЛЬНО: Погазуємо <img>, якщо аватар є --}}
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                             alt="{{ auth()->user()->name }}"
                                             class="rounded-circle"
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        {{-- 2. ПРАВИЛЬНО: Погазуємо заглушку, якщо аватара НЕМАЄ --}}
                                        <div class="rounded-circle bg-secondary d-flex justify-content-center align-items-center text-white"
                                             style="width: 80px; height: 80px; font-size: 32px;">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Поле для завантаження файлу --}}
                                <div class="flex-grow-1">
                                    <label for="avatarFile" class="form-label">Обрати новий файл</label>
                                    {{-- Додав обробку помилок валідації --}}
                                    <input class="form-control @error('avatar') is-invalid @enderror"
                                           type="file" id="avatarFile" name="avatar">
                                    @error('avatar')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                    <div class="form-text">Дозволені формати: JPG, PNG. Макс. розмір: 2MB.</div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">Зберегти аватар</button>
                        </form>

                        {{-- 3. ДОДАНО: Форма для ВИДАЛЕННЯ аватара --}}
                        {{-- Вона з'явиться, тільки якщо аватар існує --}}
                        @if (auth()->user()->avatar)
                            <hr> {{-- Розділювач для краси --}}

                            <form action="{{ route('avatar.destroy') }}" {{-- ЗАГЛУШКА: Постав сюди route('avatar.destroy') --}}
                            method="POST"
                                  onsubmit="return confirm('Ви впевнені, що хочете видалити аватар?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Видалити аватар</button>
                            </form>
                        @endif

                    </div>
                </div>

                {{-- БЛОК: ОНОВЛЕННЯ ІНФОРМАЦІЇ (ІМ'Я) --}}
                <div class="card mb-4">
                    <h5 class="card-header">Оновити інформацію</h5>
                    <div class="card-body">
                        {{--
                            ЗАГЛУШКА ФОРМИ ІНФО
                            action="{{ route('profile.update') }}" method="POST"
                        --}}
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('Patch')
                            {{-- @method('PATCH') --}}

                            <div class="mb-3">
                                <label for="name" class="form-label">Ім'я</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="{{ old('name', Auth::user()->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email адреса</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="{{ old('email', Auth::user()->email) }}" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Зберегти зміни</button>
                        </form>
                    </div>
                </div>

                {{-- БЛОК: ОНОВЛЕННЯ ПАРОЛЯ --}}
                <div class="card mb-4">
                    <h5 class="card-header">Змінити пароль</h5>
                    <div class="card-body">
                        {{--
                            ЗАГЛУШКА ФОРМИ ПАРОЛЯ
                            action="{{ route('password.update') }}" method="POST"
                        --}}
                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            {{-- @method('PUT') --}}

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Поточний пароль</label>
                                <input type="password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       id="current_password" name="current_password" required>
                                @error('current_password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Новий пароль</label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required>

                                @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Підтвердьте новий пароль</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Змінити пароль</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
