@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- ======================= СПОВІЩЕННЯ ======================= --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Успіх!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Я додав 'message' для сумісності з вашим CommentController --}}
        @if (session('message'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Помилка!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        {{-- ================================================================= --}}

        <div class="row g-4"> {{-- g-4 додає відступи --}}

            {{-- =================================== --}}
            {{-- ЛІВА КОЛОНКА (ОСНОВНИЙ КОНТЕНТ ТАСКУ) --}}
            {{-- =================================== --}}
            <div class="col-md-8">

                {{-- Кнопка "Назад" --}}
                <a href="{{ route('project.show', $task->project) }}" class="btn btn-outline-secondary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg>
                    До проєкту: {{ $task->project->title }}
                </a>

                {{-- Картка з основною інформацією про таск --}}
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Деталі завдання</h5>
                        @if (auth()->id() === $task->project->user_id)
                            <a href="{{ route('task.edit', [$task->project, $task]) }}" class="btn btn-primary btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                </svg>
                                Редагувати
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        {{-- Назва таску --}}
                        <h1 class="card-title">{{ $task->title }}</h1>

                        {{-- Статус і Пріоритет --}}
                        <div class="mb-3">
                            {{-- Пріоритет --}}
                            @switch($task->priority->value)
                                @case('lite')
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill me-1 fs-6">
                                        Пріоритет: Lite
                                    </span>
                                    @break
                                @case('normal')
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill me-1 fs-6">
                                        Пріоритет: Normal
                                    </span>
                                    @break
                                @case('hard')
                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill me-1 fs-6">
                                        Пріоритет: Hard
                                    </span>
                                    @break
                            @endswitch

                            {{-- Статус --}}
                            @switch($task->status->value)
                                @case('pending')
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill fs-6">
                                        Статус: Pending
                                    </span>
                                    @break
                                @case('in_progress')
                                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill fs-6">
                                        Статус: In Progress
                                    </span>
                                    @break
                                @case('done')
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill fs-6">
                                        Статус: Done
                                    </span>
                                    @break
                            @endswitch
                        </div>

                        {{-- Дати --}}
                        <p class="card-text text-muted small">
                            Створено: {{ $task->created_at->format('d.m.Y H:i') }} ({{ $task->created_at->diffForHumans() }})
                            <br>
                            Востаннє оновлено: {{ $task->updated_at->format('d.m.Y H:i') }} ({{ $task->updated_at->diffForHumans() }})
                        </p>
                        <hr>

                        {{-- Опис --}}
                        <h5 class="mt-4">Опис завдання</h5>
                        <div class="fs-6" style="white-space: pre-wrap;">{{ $task->description ?? 'Опис відсутній.' }}</div>
                    </div>
                </div>

                {{-- =================================== --}}
                {{-- БЛОК: КОМЕНТАРІ --}}
                {{-- =================================== --}}
                <div class="card shadow-sm mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Коментарі</h5>
                    </div>

                    {{--
                        ==================================
                        ПОЧАТОК ЗМІН: Показ коментарів
                        ==================================
                    --}}
                    <div class="card-body">
                        {{-- Використовуємо @forelse для циклу, який має "запасний" варіант --}}
                        {{-- Ми також сортуємо коментарі, щоб найновіші були зверху --}}
                        @forelse ($task->comments->sortByDesc('created_at') as $comment)
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    {{-- Інфо про автора --}}
                                    <div class="d-flex align-items-center">
                                        {{-- Аватар (або ініціали) --}}
                                        @if($comment->user->avatar)
                                            <img src="{{ asset('storage/' . $comment->user->avatar) }}" alt="{{ $comment->user->name }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary me-2 d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; font-size: 14px;">
                                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="fw-bold">{{ $comment->user->name }}</span>
                                        <small class="text-muted ms-2">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>

                                    {{--
                                        Кнопка "Видалити"
                                        Показуємо, ЯКЩО:
                                        1. Поточний юзер - автор коментаря
                                        2. Поточний юзер - власник ПРОЄКТУ
                                    --}}
                                    @if(auth()->id() === $comment->user_id || auth()->id() === $task->project->user_id)
                                        <form action="{{ route('comment.delete', [$task->project, $task, $comment]) }}" method="POST" onsubmit="return confirm('Ви впевнені, що хочете видалити цей коментар?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Видалити коментар">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                {{-- Тіло коментаря --}}
                                {{-- 'ms-4 ps-3' додає відступ, щоб текст був під автором --}}
                                <div class="ms-4 ps-3" style="white-space: pre-wrap;">
                                    {{ $comment->content }}
                                </div>
                            </div>

                            {{-- Додаємо лінію-розділювач, але не після останнього --}}
                            @if(!$loop->last)
                                <hr class="my-3">
                            @endif

                        @empty
                            {{-- Це покажеться, якщо $task->comments порожній --}}
                            <p class="text-muted text-center my-3">Коментарів ще немає. Будьте першим!</p>
                        @endforelse
                    </div>
                    {{-- ===================================
                        КІНЕЦЬ ЗМІН
                        ================================== --}}


                    {{--
                        Форма додавання коментаря.
                        Перевірка @if вже правильна.
                    --}}
                    @if(auth()->id() === $task->project->user_id || $task->users->contains(auth()->id()))
                        <div class="card-footer">
                            {{--
                                ==================================
                                ПОЧАТОК ЗМІН: Виправлено форму
                                ==================================
                            --}}
                            <form action="{{ route('comment.store', [$task->project, $task]) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="comment_content" class="form-label">Ваш коментар:</label>
                                    {{--
                                        1. Змінено 'name' з 'body' на 'content'
                                        2. Додано обробку помилок валідації
                                    --}}
                                    <textarea class="form-control @error('content') is-invalid @enderror"
                                              id="comment_content"
                                              name="content"
                                              rows="3"
                                              required>{{ old('content') }}</textarea>

                                    @error('content')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Надіслати</button>
                            </form>
                            {{-- ===================================
                                КІНЕЦЬ ЗМІН
                                ================================== --}}
                        </div>
                    @endif
                </div>

            </div>

            {{-- =================================== --}}
            {{-- ПРАВА КОЛОНКА (БІЧНА ПАНЕЛЬ) --}}
            {{-- =================================== --}}
            <div class="col-md-4">

                {{-- КНОПКИ КЕРУВАННЯ (ТІЛЬКИ ДЛЯ ВЛАСНИКА) --}}
                @if (auth()->id() === $task->project->user_id)
                    <div class="card shadow-sm mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Панель власника</h5>
                        </div>
                        <div class="card-body">
                            <button class="btn btn-success w-100" type="button" data-bs-toggle="collapse" data-bs-target="#addUserToTaskCollapse" aria-expanded="false" aria-controls="addUserToTaskCollapse">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                                    <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                    <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5"/>
                                </svg>
                                Призначити виконавця
                            </button>

                            {{-- Блок з формою додавання юзера до таску --}}
                            <div class="collapse @if($errors->has('user_id')) show @endif" id="addUserToTaskCollapse">
                                <hr>
                                <form action="{{ route('task.add', [$task->project, $task]) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="user_id" class="form-label small">Виберіть учасника проєкту:</label>
                                        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                            <option value="" disabled selected>-- Учасники проєкту --</option>
                                            @foreach ($task->project->users as $member)
                                                @if (!$task->users->contains($member))
                                                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                                                @endif
                                            @endforeach
                                        </select>

                                        @error('user_id')
                                        <div class="invalid-feedback small">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100">Додати</button>
                                </form>
                            </div>
                        </div> {{-- кінець .card-body --}}
                    </div> {{-- кінець .card --}}
                @endif

                {{-- БЛОК "ПРИЗНАЧЕНІ ВИКОНАВЦІ" (для таску) --}}
                <div class="card shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Призначені виконавці</h5>
                    </div>

                    @if ($task->users->isEmpty())
                        <div class="card-body">
                            <p class="text-muted mb-0">Для цього завдання ще не призначено виконавців.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($task->users as $assignee)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{-- Інфо про юзера --}}
                                    <div class="d-flex align-items-center">
                                        @if($assignee->avatar)
                                            <img src="{{ asset('storage/' . $assignee->avatar) }}"
                                                 alt="{{ $assignee->name }}"
                                                 class="rounded-circle me-3"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary me-3 d-flex align-items-center justify-content-center text-white"
                                                 style="width: 40px; height: 40px; font-size: 16px;">
                                                {{ strtoupper(substr($assignee->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-0">
                                                <a href="{{ route('users.show', $assignee) }}" class="text-dark text-decoration-none">
                                                    {{ $assignee->name }}
                                                </a>
                                            </h6>
                                            <span class="text-muted small">{{ $assignee->email }}</span>
                                        </div>
                                    </div>

                                    {{-- Кнопка "Видалити" (тільки для власника проєкту) --}}
                                    @if (auth()->id() === $task->project->user_id)
                                        <form action="{{ route('task.kick', [$task->project, $task, $assignee]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Видалити з завдання">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                {{-- БЛОК "ВЛАСНИК ПРОЄКТУ" (для контексту) --}}
                <div class="card shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Власник проєкту</h5>
                    </div>
                    <div class="card-body d-flex align-items-center">
                        @if($task->project->owner->avatar)
                            <img src="{{ asset('storage/' . $task->project->owner->avatar) }}"
                                 alt="{{ $task->project->owner->name }}"
                                 class="rounded-circle me-3"
                                 style="width: 48px; height: 48px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary me-3 d-flex align-items-center justify-content-center text-white"
                                 style="width: 48px; height: 48px; font-size: 20px;">
                                {{ strtoupper(substr($task->project->owner->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h6 class="mb-0">
                                <a href="{{ route('users.show', $task->project->owner) }}" class="text-dark text-decoration-none">
                                    {{ $task->project->owner->name }}
                                </a>
                            </h6>
                            <span class="text-muted small">{{ $task->project->owner->email }}</span>
                        </div>
                    </div>
                </div>

            </div> {{-- кінець .col-md-4 --}}
        </div> {{-- кінець .row --}}
    </div> {{-- кінець .container --}}
@endsection
