{{-- Розширюємо твій головний шаблон --}}
@extends('layouts.app')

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
                        {{-- === ПОЧАТОК ВСТАВКИ GOOGLE === --}}

                        {{-- Розділювач "АБО" --}}
                        <div class="row my-4">
                            <div class="col"><hr></div>
                            <div class="col-auto text-muted">АБО</div>
                            <div class="col"><hr></div>
                        </div>

                        {{-- Кнопка входу Google --}}
                        <div class="d-grid">
                            {{-- Переконайся, що твій роут має ім'я 'google.redirect' --}}
                            <a href="{{ route('google.redirect') }}" class="btn btn-outline-dark d-flex align-items-center justify-content-center" style="gap: 10px;">
                                {{-- Іконка Google SVG --}}
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" width="18px" height="18px" viewBox="0 0 48 48">
                                    <g>
                                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"></path>
                                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"></path>
                                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"></path>
                                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"></path>
                                        <path fill="none" d="M0 0h48v48H0z"></path>
                                    </g>
                                </svg>
                                <span>Увійти через Google</span>
                            </a>
                        </div>
                        {{-- === КІНЕЦЬ ВСТАВКИ GOOGLE === --}}
                    </div>
                    <div class="card-footer text-center py-3">
                        <small>Вже маєте акаунт? <a href="/login">Увійти</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
