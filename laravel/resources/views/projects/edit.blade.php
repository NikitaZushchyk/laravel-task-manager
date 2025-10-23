@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- Кнопка "Назад" до сторінки перегляду проєкту --}}
                <a href="{{ route('project.show', $project) }}" class="btn btn-outline-secondary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg>
                    Назад до проєкту
                </a>

                {{-- =================================== --}}
                {{-- КАРТКА РЕДАГУВАННЯ --}}
                {{-- =================================== --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h1 class="h4 mb-0">Редагування проєкту</h1>
                    </div>

                    <div class="card-body">
                        {{--
                          - action: Заглушка, тут буде 'route('projects.update', $project)'
                          - method: "POST" (завжди POST для форм)
                          - enctype: "multipart/form-data" (для завантаження файлів)
                        --}}
                        <form action="{{ route('project.update', $project) }}" method="POST" enctype="multipart/form-data">
                            @csrf {{-- Захист --}}
                            @method('PUT') {{-- ❗️ ВАЖЛИВО: Кажемо Laravel, що це насправді PUT/PATCH запит --}}

                            {{-- 1. Назва проєкту --}}
                            <div class="mb-3">
                                <label for="title" class="form-label">Назва проєкту*</label>
                                {{--
                                   old('title', $project->title)
                                   1. Спочатку бере 'title' зі старої сесії (якщо була помилка валідації)
                                   2. Якщо її немає, бере поточне значення з моделі '$project'
                                --}}
                                <input
                                    type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    value="{{ old('title', $project->title) }}"
                                    required>

                                @error('title')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 2. Опис проєкту --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Опис*</label>
                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="5"
                                    required>{{ old('description', $project->description) }}</textarea>

                                @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 3. Заставка (Обкладинка) --}}
                            <div class="mb-3">
                                <label for="image" class="form-label">Заставка (обкладинка) проєкту</label>

                                {{-- Показуємо поточну заставку, якщо вона є --}}
                                @if ($project->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $project->image) }}" alt="Поточна обкладинка" class="img-thumbnail" style="max-width: 200px;">
                                    </div>
                                @endif

                                <input
                                    class="form-control"
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept="image/png, image/jpeg, image/jpg, image/webp">

                                <div class="form-text">
                                    Виберіть новий файл, щоб змінити заставку. Якщо залишити поле порожнім, поточна заставка збережеться.
                                </div>

                                @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            {{-- Кнопка відправки --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Оновити проєкт</button>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- =================================== --}}
                {{-- НЕБЕЗПЕЧНА ЗОНА (ВИДАЛЕННЯ) --}}
                {{-- =================================== --}}
                <div class="card shadow-sm border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Небезпечна зона</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Ця дія є незворотною. Видалення проєкту призведе до видалення
                            всіх пов'язаних з ним даних, включно зі списками учасників.
                        </p>

                        {{-- Це ОКРЕМА форма для видалення --}}
                        <form action="{{ route('project.destroy', $project) }}" method="POST" onsubmit="return confirm('Ви абсолютно впевнені, що хочете видалити цей проєкт?');">
                            @csrf
                            @method('DELETE') {{-- ❗️ ВАЖЛИВО: Кажемо Laravel, що це DELETE запит --}}

                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                        <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m3 0l-.5 8.5a.5.5 0 1 0 .998.06l.5-8.5a.5.5 0 1 0-.998.06m3.5-.029l-.5 8.5a.5.5 0 1 0 .998.06l.5-8.5a.5.5 0 1 0-.998.06"/>
                                    </svg>
                                    Я розумію наслідки, видалити цей проєкт
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
