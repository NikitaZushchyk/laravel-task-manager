{{-- Розширюємо твій головний шаблон --}}
@extends('layouts.main')

{{-- Початок секції контенту --}}
@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Створення нового акаунту</h4>
                    </div>
                    <div class="card-body p-4">
                        {{-- Важливо: переконайся, що твій POST-маршрут має ім'я 'register' --}}
                        {{-- <form method="POST" action="{{ route('register') }}"> --}}
                        <form method="POST" action="/register">
                            {{-- @csrf - обов'язковий токен безпеки Laravel для POST-запитів --}}
                            @csrf

                            <!-- Поле для імені -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Ваше ім'я</label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       autofocus>
                                {{-- Якщо є помилка валідації для поля 'name', показуємо її --}}
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Поле для Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email адреса</label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Поле для пароля -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Пароль</label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       required>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Поле для підтвердження пароля -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Підтвердіть пароль</label>
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Зареєструватися</button>
                            </div>

                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <small>Вже маєте акаунт? <a href="/login">Увійти</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
