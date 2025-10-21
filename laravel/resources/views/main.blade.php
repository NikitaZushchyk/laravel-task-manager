{{-- Розширюємо твій головний шаблон --}}
@extends('layouts.main')

@section('content')
    <div class="container">
        <div class="p-5 text-center bg-body-tertiary rounded-3">
            <h1 class="text-body-emphasis">Головна</h1>
            <p class="col-lg-8 mx-auto fs-5 text-muted">
                Простий та ефективний інструмент для керування твоїми завданнями та проєктами.
                Це контент сторінки welcome.blade.php.
            </p>
        </div>
    </div>
@endsection
