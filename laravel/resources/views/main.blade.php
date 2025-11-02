@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">

                {{-- Привітання --}}
                <h1 class="h2 mb-4">
                    Ласкаво просимо, {{ auth()->user()->name }}!
                </h1>
                <p class="lead text-muted mb-4">
                    Що плануєте робити сьогодні?
                </p>

                {{-- Картки-посилання на основні розділи --}}
                <div class="row g-4">

                    {{-- Картка "Проекти" --}}
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="mb-3">
                                    <i class="bi bi-collection-fill fs-1 text-primary"></i>
                                </div>
                                <h4 class="card-title">Ваші Проекти</h4>
                                <p class="card-text text-muted">
                                    Переглядайте, створюйте та керуйте всіма проектами, до яких ви маєте доступ.
                                </p>
                                <div class="mt-auto">
                                    <a href="{{ route('projects') }}" class="btn btn-primary stretched-link">
                                        Перейти до Проектів
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Картка "Користувачі" --}}
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="mb-3">
                                    <i class="bi bi-people-fill fs-1 text-secondary"></i>
                                </div>
                                <h4 class="card-title">Користувачі</h4>
                                <p class="card-text text-muted">
                                    Перегляньте список всіх зареєстрованих користувачів на платформі.
                                </p>
                                <div class="mt-auto">
                                    <a href="{{ route('users') }}" class="btn btn-outline-secondary stretched-link">
                                        Переглянути список
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection
