{{-- Вказуємо, що ця сторінка буде використовувати наш головний шаблон --}}
@extends('layouts.app')

{{-- Все, що всередині цієї секції, вставиться в @yield('content') нашого шаблону --}}
@section('content')
    <div class="container">
        <div class="p-5 text-center bg-body-tertiary rounded-3">
            <h1 class="text-body-emphasis">Твій Проєктний Менеджер</h1>
            <p class="col-lg-8 mx-auto fs-5 text-muted">
                Простий та ефективний інструмент для керування твоїми завданнями та проєктами.
                Це контент сторінки welcome.blade.php.
            </p>
            <div class="d-inline-flex gap-2 mb-5">
                <a href="#" class="d-inline-flex align-items-center btn btn-primary btn-lg px-4 rounded-pill">
                    Почати роботу
                </a>
                <a href="#" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">
                    Дізнатись більше
                </a>
            </div>
        </div>
    </div>
@endsection
