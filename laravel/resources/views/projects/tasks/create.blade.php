@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- Кнопка "Назад" веде на сторінку проєкту, а не список проєктів --}}
                <a href="{{ route('project.show', $project) }}" class="btn btn-outline-secondary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg>
                    Назад до проєкту: {{ $project->title }}
                </a>

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h1 class="h4 mb-0">Створення нового завдання</h1>
                    </div>

                    <div class="card-body">
                        {{--
                          - action: Маршрут 'task.store', якому потрібен $project для побудови URL
                          - (наприклад, /projects/5/tasks)
                          - ❗️ enctype="multipart/form-data" НЕ ПОТРІБЕН, бо ми не вантажимо файли.
                        --}}
                        <form action="{{ route('task.store', $project) }}" method="POST">
                            @csrf {{-- Захист від CSRF-атак, обов'язково --}}

                            {{-- 1. Назва завдання (Обов'язкове) --}}
                            <div class="mb-3">
                                <label for="title" class="form-label">Назва завдання*</label>
                                <input
                                    type="text"
                                    class="form-control @error('title') is-invalid @enderror"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}"
                                    required>

                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 2. Опис завдання (Обов'язкове) --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Опис*</label>
                                <textarea
                                    class="form-control @error('description') is-invalid @enderror"
                                    id="description"
                                    name="description"
                                    rows="5"
                                    required>{{ old('description') }}</textarea>

                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                {{-- 3. Пріоритет (Обов'язкове) --}}
                                <div class="col-md-6 mb-3">
                                    <label for="priority" class="form-label">Пріоритет*</label>
                                    <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                                        {{--
                                            Ми робимо 'normal' обраним за замовчуванням,
                                            але якщо валідація не пройшла, old() матиме пріоритет
                                        --}}
                                        <option value="lite" @if(old('priority') == 'lite') selected @endif>Lite (Низький)</option>
                                        <option value="normal" @if(old('priority', 'normal') == 'normal') selected @endif>Normal (Середній)</option>
                                        <option value="hard" @if(old('priority') == 'hard') selected @endif>Hard (Високий)</option>
                                    </select>
                                    @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- 4. Статус (Обов'язкове) --}}
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Статус*</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        {{-- Нове завдання логічно завжди починається з 'pending' --}}
                                        <option value="pending" @if(old('status', 'pending') == 'pending') selected @endif>Pending (Очікує)</option>
                                        <option value="in_progress" @if(old('status') == 'in_progress') selected @endif>In Progress (В роботі)</option>
                                        <option value="done" @if(old('status') == 'done') selected @endif>Done (Виконано)</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr>

                            {{-- Кнопка відправки --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Створити завдання</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
