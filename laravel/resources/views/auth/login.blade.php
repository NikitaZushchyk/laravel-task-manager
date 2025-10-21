{{-- Розширюємо твій головний шаблон --}}
@extends('layouts.main')

{{-- Початок секції контенту --}}
@section('content')
    @if(session('fail'))
        <div class="alert alert-danger">
            {{ session('fail') }}
        </div>
    @endif
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Вхід в аккаунт</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="/login">
                            {{-- @csrf - обов'язковий токен безпеки Laravel для POST-запитів --}}
                            @csrf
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
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Увійти</button>
                            </div>

                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <small>Не маєте аккаунту? <a href="/register">Зареєструватися</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
