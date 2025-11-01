@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">

                {{-- Кнопка "Назад" до сторінки перегляду таску --}}
                <a href="{{ route('task.show', [$project, $task]) }}" class="btn btn-outline-secondary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg>
                    Назад до завдання
                </a>

                {{-- =================================== --}}
                {{-- КАРТКА РЕДАГУВАННЯ --}}
                {{-- =================================== --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h1 class="h4 mb-0">Редагування завдання</h1>
                    </div>

                    <div class="card-body">
                        {{--
                            - action: Маршрут 'task.update', якому потрібні $project і $task
                            - method: "POST" (завжди POST для форм)
                        --}}
                        <form action="{{ route('task.update', [$project, $task]) }}" method="POST">
                            @csrf {{-- Захист --}}
                            @method('PUT') {{-- ❗️ ВАЖЛИВО: Кажемо Laravel, що це насправді PUT/PATCH запит --}}

                            {{-- 1. Назва завдання --}}
                            <div class="mb-3">
                                <label for="title" class="form-label">Назва завдання*</label>
                                {{--
                                   old('title', $task->title)
                                   1. Бере 'title' зі старої сесії (якщо була помилка валідації)
                                   2. Якщо її немає, бере поточне значення з моделі '$task'
                                --}}
                                <input
                                    type="text"
                                    class="form-control @error('title') is-invalid @enderror"
                                    id="title"
                                    name="title"
                                    value="{{ old('title', $task->title) }}"
                                    required>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 2. Опис завдання --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">Опис*</label>
                                <textarea
                                    class="form-control @error('description') is-invalid @enderror"
                                    id="description"
                                    name="description"
                                    rows="5"
                                    required>{{ old('description', $task->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                {{-- 3. Пріоритет --}}
                                <div class="col-md-6 mb-3">
                                    <label for="priority" class="form-label">Пріоритет*</label>
                                    <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                                        {{--
                                            Припускаємо, що $task->priority - це Enum,
                                            тому беремо з нього ->value
                                        --}}
                                        <option value="lite" @if(old('priority', $task->priority->value) == 'lite') selected @endif>Lite (Низький)</option>
                                        <option value="normal" @if(old('priority', $task->priority->value) == 'normal') selected @endif>Normal (Середній)</option>
                                        <option value="hard" @if(old('priority', $task->priority->value) == 'hard') selected @endif>Hard (Високий)</option>
                                    </select>
                                    @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- 4. Статус --}}
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Статус*</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        {{--
                                            Припускаємо, що $task->status - це Enum,
                                            тому беремо з нього ->value
                                        --}}
                                        <option value="pending" @if(old('status', $task->status->value) == 'pending') selected @endif>Pending (Очікує)</option>
                                        <option value="in_progress" @if(old('status', $task->status->value) == 'in_progress') selected @endif>In Progress (В роботі)</option>
                                        <option value="done" @if(old('status', $task->status->value) == 'done') selected @endif>Done (Виконано)</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr>

                            {{-- Кнопка відправки --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Оновити завдання</button>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- =================================== --}}
                {{-- НЕБЕЗПЕЧНА ЗОНА (ВИДАЛЕННЯ ТАСКУ) --}}
                {{-- =================================== --}}
                <div class="card shadow-sm border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Небезпечна зона</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Ця дія є незворотною. Видалення завдання неможливо буде скасувати.
                        </p>

                        {{-- Це ОКРЕМА форма для видалення --}}
                        <form action="{{ route('task.destroy', [$project, $task]) }}" method="POST"
                              onsubmit="return confirm('Ви абсолютно впевнені, що хочете видалити це завдання?');">
                            @csrf
                            @method('DELETE') {{-- ❗️ ВАЖЛИВО: Кажемо Laravel, що це DELETE запит --}}

                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                        <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m3 0l-.5 8.5a.5.5 0 1 0 .998.06l.5-8.5a.5.5 0 1 0-.998.06m3.5-.029l-.5 8.5a.5.5 0 1 0 .998.06l.5-8.5a.5.5 0 1 0-.998.06"/>
                                    </svg>
                                    Я розумію наслідки, видалити це завдання
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
