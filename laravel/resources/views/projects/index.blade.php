{{-- Вказуємо, що ця в'юшка розширює твій головний макет з хедером --}}
@extends('layouts.app')

{{-- Все, що всередині цієї секції, буде вставлено в @yield('content') --}}
@section('content')
    <div class="container">
        {{-- ======================= БЛОК ДЛЯ FLASH-ПОВІДОМЛЕНЬ ======================= --}}

        {{-- Перевіряємо, чи є у сесії повідомлення з ключем 'success' --}}
        @if (session('success'))
            {{--
              alert-dismissible - додає хрестик "закрити"
              fade show - додає анімацію появи та закриття
            --}}
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Успіх!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{--
          (Опціонально) Ти можеш додати такий самий блок для помилок,
          просто зміни 'success' на 'error', а 'alert-success' на 'alert-danger'
        --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Помилка!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ======================= КІНЕЦЬ БЛОКУ ПОВІДОМЛЕНЬ ======================= --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Мої Проєкти</h1>

            {{-- Це твоя "заглушка" - кнопка, що веде на сторінку створення.
                 Ми використовуємо хелпер route(), припускаючи, що ти створиш
                 маршрут з іменем 'projects.create' для GET-запиту. --}}
            <a href="{{ route('project.create') }}" class="btn btn-primary btn-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                </svg>
                Створити проєкт
            </a>
        </div>

        {{-- Перевіряємо, чи є у користувача взагалі якісь проєкти --}}
        @if($ownedProjects->isEmpty() && $participatingProjects->isEmpty())

            {{-- Повідомлення, якщо проєктів немає --}}
            <div class="alert alert-info text-center" role="alert">
                <h4 class="alert-heading">У вас ще немає проєктів!</h4>
                <p>Схоже, ви ще не створили жодного проєкту і не берете участі в інших.</p>
                <hr>
                <p class="mb-0">Натисніть кнопку вище, щоб <a href="{{ route('project.create') }}" class="alert-link">створити свій перший проєкт</a>.</p>
            </div>

        @else

            {{-- Використовуємо сітку Bootstrap (g-4 = gap 4, для відступів) --}}
            <div class="row g-4">

                {{-- --------------------------------- --}}
                {{-- 1. СПОЧАТКУ РЕНДЕРИМО ПРОЄКТИ, ДЕ ВІН ВЛАСНИК --}}
                {{-- --------------------------------- --}}
                @foreach($ownedProjects as $project)
                    {{-- col-md-6 = 2 картки в ряд на середніх екранах --}}
                    {{-- col-lg-4 = 3 картки в ряд на великих екранах --}}
                    <div class="col-md-6 col-lg-4">

                        {{-- h-100 робить картки в одному ряду однакової висоти --}}
                        <div class="card h-100 shadow-sm">

                            {{-- === ОСЬ ТВОЯ УМОВА ДЛЯ ЗОБРАЖЕННЯ === --}}
                            @if($project->image)
                                {{-- Якщо зображення є, показуємо його.
                                     CSS 'object-fit: cover' робить його охайним --}}
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     class="card-img-top"
                                     alt="{{ $project->title }}"
                                     style="height: 200px; object-fit: cover; width: 100%;">
                            @endif
                            {{-- Якщо зображення немає, цей блок просто пропускається --}}

                            <div class="card-body d-flex flex-column">
                                {{-- Назва проєкту. Вона буде показана В БУДЬ-ЯКОМУ ВИПАДКУ --}}
                                <h5 class="card-title">
                                    {{-- Посилання-заглушка на майбутню сторінку перегляду проєкту --}}
                                    <a href="{{ route('project.show', $project) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ $project->title }}
                                    </a>
                                </h5>

                                {{-- Опис (обрізаний до 100 символів) --}}
                                <p class="card-text text-muted flex-grow-1">
                                    {{ Str::limit($project->description, 100) }}
                                </p>

                                {{-- Бейдж, який вказує на роль у цьому проєкті --}}
                                <div>
                                <span class="badge bg-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-person-check-fill" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M15.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L12.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                                        <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                    </svg>
                                    Власник
                                </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- ----------------------------------- --}}
                {{-- 2. ПОТІМ РЕНДЕРИМО ПРОЄКТИ, ДЕ ВІН УЧАСНИК --}}
                {{-- ----------------------------------- --}}
                @foreach($participatingProjects as $project)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">

                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}"
                                     class="card-img-top"
                                     alt="{{ $project->title }}"
                                     style="height: 200px; object-fit: cover; width: 100%;">
                            @endif

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="{{ route('project.show', $project) }}" class="text-decoration-none text-dark stretched-link">
                                        {{ $project->title }}
                                    </a>
                                </h5>

                                <p class="card-text text-muted flex-grow-1">
                                    {{ Str::limit($project->description, 100) }}
                                </p>

                                {{-- Інший бейдж, для Учасника --}}
                                <div>
                                <span class="badge bg-info text-dark">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                    </svg>
                                    Учасник
                                </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        @endif

    </div>
@endsection
