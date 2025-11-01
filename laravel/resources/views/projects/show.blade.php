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

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Помилка!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        {{-- ================================================================= --}}
        <div class="row g-4"> {{-- g-4 додає відступи між колонками --}}

            {{-- =================================== --}}
            {{-- ЛІВА КОЛОНКА (ОСНОВНИЙ КОНТЕНТ) --}}
            {{-- =================================== --}}
            <div class="col-md-8">

                {{-- Кнопка "Назад" --}}
                <a href="{{ route('projects') }}" class="btn btn-outline-secondary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
                    </svg>
                    До списку проєктів
                </a>

                {{-- Картка з основною інформацією про проєкт --}}
                <div class="card shadow-sm">
                    {{-- Перевірка, чи є у проєкту заставка --}}
                    @if ($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}"
                             class="card-img-top"
                             alt="{{ $project->title }}"
                             style="max-height: 400px; object-fit: cover;">
                    @endif

                    <div class="card-body">
                        {{-- Назва проєкту --}}
                        <h1 class="card-title">{{ $project->title }}</h1>

                        {{-- Дата створення (гарно відформатована) --}}
                        <p class="card-text text-muted">
                            Створено: {{ $project->created_at->diffForHumans() }}
                            ({{ $project->created_at->format('d.m.Y') }})
                        </p>
                        <hr>

                        {{-- Опис --}}
                        <div class="fs-5" style="white-space: pre-wrap;">{{ $project->description }}</div>
                    </div>
                </div>

                {{-- =================================== --}}
                {{-- ↓↓↓ БЛОК: СПИСОК ТАСКІВ ↓↓↓ --}}
                {{-- =================================== --}}
                <div class="card shadow-sm mt-4">

                    {{-- Ми додали сюди d-flex, щоб розмістити заголовок і кнопку на одному рядку --}}
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Завдання проєкту</h5>

                        {{--
                            Кнопка "Створити завдання"
                            Відображається, якщо поточний користувач є власником проєкту
                        --}}
                        @if(auth()->id() === $project->user_id)
                            <a href="{{ route('task.create', $project) }}" class="btn btn-primary btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                                </svg>
                                Створити завдання
                            </a>
                        @endif
                    </div>

                    @if ($project->tasks->isEmpty())
                        <div class="card-body">
                            <p class="text-muted mb-0">Для цього проєкту ще не створено завдань.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            {{-- Маленький заголовок для списку --}}
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light-subtle">
                                <span class="fw-bold small text-muted">Назва завдання</span>
                                <span class="fw-bold small text-muted text-end" style="min-width: 170px;">Пріоритет / Статус</span>
                            </li>

                            {{-- Цикл по тасках --}}
                            @foreach ($project->tasks as $task)
                                <li class="list-group-item d-flex justify-content-between align-items-center">

                                    {{-- Назва таска (як посилання) --}}
                                    <div>
                                        <a href="{{ route('task.show',[$project, $task]) }}" class="text-decoration-none fs-6">{{ $task->title }}</a>
                                    </div>

                                    {{-- Бейджі для Пріоритету та Статусу --}}
                                    <div class="text-end" style="min-width: 170px;">

                                        {{-- Пріоритет --}}
                                        @switch($task->priority->value)
                                            @case('lite')
                                                <span class="badge bg-info-subtle text-info-emphasis rounded-pill me-1">
                                    <small>Lite</small>
                                </span>
                                                @break
                                            @case('normal')
                                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill me-1">
                                    <small>Normal</small>
                                </span>
                                                @break
                                            @case('hard')
                                                <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill me-1">
                                    <small>Hard</small>
                                </span>
                                                @break
                                        @endswitch

                                        {{-- Статус --}}
                                        @switch($task->status->value)
                                            @case('pending')
                                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">
                                    <small>Pending</small>
                                </span>
                                                @break
                                            @case('in_progress')
                                                <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">
                                    <small>In Progress</small>
                                </span>
                                                @break
                                            @case('done')
                                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill">
                                    <small>Done</small>
                                </span>
                                                @break
                                        @endswitch
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                {{-- =================================== --}}
                {{-- ↑↑↑ КІНЕЦЬ БЛОКУ ТАСКІВ ↑↑↑ --}}
                {{-- =================================== --}}

            </div>

            {{-- =================================== --}}
            {{-- ПРАВА КОЛОНКА (БІЧНА ПАНЕЛЬ) --}}
            {{-- =================================== --}}
            <div class="col-md-4">

                {{-- ----------------------------- --}}
                {{-- КНОПКИ КЕРУВАННЯ (ТІЛЬКИ ДЛЯ ВЛАСНИКА) --}}
                {{-- ----------------------------- --}}
                @if (auth()->id() === $project->user_id)
                    <div class="card shadow-sm mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Панель власника</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('project.edit', $project) }}" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                    </svg>
                                    Редагувати проєкт
                                </a>

                                <button class="btn btn-success" type="button" data-bs-toggle="collapse" data-bs-target="#addUserFormCollapse" aria-expanded="false" aria-controls="addUserFormCollapse">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                                        <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                        <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5"/>
                                    </svg>
                                    Додати користувача
                                </button>
                            </div>

                            {{-- Блок з формою --}}
                            <div class="collapse @if($errors->has('email')) show @endif" id="addUserFormCollapse">
                                <hr>
                                <form action="{{ route('project.add', $project) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label small">Email користувача:</label>
                                        <input type="email"
                                               class="form-control form-control-sm @error('email') is-invalid @enderror"
                                               id="email"
                                               name="email"
                                               value="{{ old('email') }}"
                                               required>
                                        @error('email')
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
                {{-- (Я прибрав звідси твій закоментований зайвий </div>) --}}

                {{-- ----------------------------- --}}
                {{-- БЛОК "ВЛАСНИК" --}}
                {{-- ----------------------------- --}}
                <div class="card shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Власник проєкту</h5>
                    </div>
                    <div class="card-body d-flex align-items-center">
                        @if($project->owner->avatar)
                            <img src="{{ asset('storage/' . $project->owner->avatar) }}"
                                 alt="{{ $project->owner->name }}"
                                 class="rounded-circle me-3"
                                 style="width: 48px; height: 48px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-secondary me-3 d-flex align-items-center justify-content-center text-white"
                                 style="width: 48px; height: 48px; font-size: 20px;">
                                {{ strtoupper(substr($project->owner->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h6 class="mb-0">
                                <a href="{{ route('users.show', $project->owner) }}" class="text-dark text-decoration-none">
                                    {{ $project->owner->name }}
                                </a>
                            </h6>
                            <span class="text-muted small">{{ $project->owner->email }}</span>
                        </div>
                    </div>
                </div>

                {{-- =================================== --}}
                {{-- ↓↓↓ ОНОВЛЕНИЙ БЛОК "УЧАСНИКИ" ↓↓↓ --}}
                {{-- =================================== --}}
                <div class="card shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Учасники</h5>
                    </div>

                    @if ($project->users->isEmpty())
                        <div class="card-body">
                            <p class="text-muted mb-0">У цьому проєкті ще немає учасників.</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($project->users as $member)
                                {{--
                                    1. Додано 'justify-content-between'
                                    2. Вся інфа про юзера обгорнута в <div>, щоб кнопка "відлипла"
                                --}}
                                <li class="list-group-item d-flex justify-content-between align-items-center">

                                    {{-- Групуючий div для інфо про юзера --}}
                                    <div class="d-flex align-items-center">
                                        @if($member->avatar)
                                            <img src="{{ asset('storage/' . $member->avatar) }}"
                                                 alt="{{ $member->name }}"
                                                 class="rounded-circle me-3"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary me-3 d-flex align-items-center justify-content-center text-white"
                                                 style="width: 40px; height: 40px; font-size: 16px;">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-0">
                                                <a href="{{ route('users.show', $member) }}" class="text-dark text-decoration-none">
                                                    {{ $member->name }}
                                                </a>
                                            </h6>
                                            <span class="text-muted small">{{ $member->email }}</span>
                                        </div>
                                    </div>

                                    {{-- 3. НОВА КНОПКА (видна тільки власнику) --}}
                                    @if (auth()->id() === $project->user_id)
                                        <form action="{{ route('project.kick', [$project, $member]) }}" method="POST" onsubmit="return confirm('Ви впевнені, що хочете видалити {{ $member->name }} з проєкту?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Видалити з проєкту">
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
                {{-- =================================== --}}
                {{-- ↑↑↑ КІНЕЦЬ ОНОВЛЕНОГО БЛОКУ ↑↑↑ --}}
                {{-- =================================== --}}

            </div> {{-- кінець .col-md-4 --}}
        </div> {{-- кінець .row --}}
    </div> {{-- кінець .container --}}
@endsection
