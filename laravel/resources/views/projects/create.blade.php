@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- Кнопка "Назад" для зручної навігації --}}
                <a href="{{ route('projects') }}" class="btn btn-outline-secondary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg>
                    Назад до проєктів
                </a>

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h1 class="h4 mb-0">Створення нового проєкту</h1>
                    </div>

                    <div class="card-body">
                        {{--
                          - action: Маршрут, який буде обробляти POST-запит (тобто 'projects.store')
                          - method: "POST"
                          - enctype: "multipart/form-data"
                              ❗️ ЦЕ КРИТИЧНО ВАЖЛИВО для завантаження файлів!
                        --}}
                        <form action="{{ route('project.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf {{-- Захист від CSRF-атак, обов'язково --}}

                            {{-- 1. Назва проєкту (Обов'язкове) --}}
                            <div class="mb-3">
                                <label for="title" class="form-label">Назва проєкту*</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}" {{-- old() зберігає введене значення, якщо валідація не пройде --}}
                                    required>

                                {{-- Тут можна додати вивід помилки валідації --}}
                                @error('title')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 2. Опис проєкту (Обов'язкове) --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Опис*</label>
                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="5"
                                    required>{{ old('description') }}</textarea>

                                @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 3. Заставка (Необов'язкове) --}}
                            <div class="mb-3">
                                <label for="image" class="form-label">Заставка (обкладинка) проєкту</label>
                                <input
                                    class="form-control"
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept="image/png, image/jpeg, image/jpg, image/webp"> {{-- Обмеження типів файлів --}}

                                <div class="form-text">
                                    Необов'язкове поле. Ви можете додати зображення пізніше.
                                </div>

                                @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            {{-- Кнопка відправки --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Створити проєкт</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
