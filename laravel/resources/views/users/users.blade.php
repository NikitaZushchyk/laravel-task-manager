@extends('layouts.app')

{{-- Початок секції 'content', яка буде вставлена в @yield('content') твого макета --}}
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8"> {{-- Трохи обмежуємо ширину для кращого вигляду на великих екранах --}}

                <h1 class="mb-4">Користувачі</h1>

                {{-- Використовуємо .card та .list-group для гарного оформлення списку --}}
                <div class="card shadow-sm">
                    <div class="list-group list-group-flush">

                        {{--
                          Перебираємо всіх користувачів, переданих у змінній $users.
                          Використовуємо @forelse, щоб обробити випадок, коли $users порожній.
                        --}}
                        @forelse($users as $user)

                            {{--
                              Головна перевірка: не показуємо поточного авторизованого користувача
                              у загальному списку.
                            --}}
                            @if($user->id !== auth()->id())

                                <div class="list-group-item p-3">
                                    <div class="d-flex align-items-center">

                                        {{--
                                          БЛОК 1: АВАТАР АБО ПЕРША БУКВА ІМЕНІ
                                          Це посилання-заглушка, як ти і просив.
                                        --}}
                                        <a href="{{ route('users.show', $user) }}" class="me-3 flex-shrink-0">
                                            @if($user->avatar)
                                                {{-- Якщо аватар є - показуємо його --}}
                                                <img src="{{ asset('storage/' . $user->avatar) }}"
                                                     alt="{{ $user->name }}"
                                                     class="rounded-circle"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                {{--
                                                  Якщо аватара немає - показуємо першу букву імені.
                                                  Використовуємо 'mb_substr' для коректної роботи з кирилицею
                                                  та 'Str::upper' для верхнього регістру.
                                                --}}
                                                <div class="d-flex align-items-center justify-content-center rounded-circle bg-secondary text-white"
                                                     style="width: 50px; height: 50px; font-size: 1.3rem; font-weight: 500;">
                                                    {{ \Illuminate\Support\Str::upper(mb_substr($user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </a>

                                        {{-- БЛОК 2: ІМ'Я ТА ПОШТА --}}
                                        <div class="flex-grow-1">
                                            {{-- Ім'я - це теж посилання-заглушка --}}
                                            <a href="{{ route('users.show', $user) }}" class="text-decoration-none text-dark">
                                                <strong class="fs-5">{{ $user->name }}</strong>
                                            </a>
                                            {{-- Пошта --}}
                                            <div class="text-muted">{{ $user->email }}</div>
                                        </div>

                                    </div>
                                </div>

                            @endif {{-- Кінець перевірки auth()->id() --}}

                        @empty
                            {{-- Це покажеться, якщо змінна $users порожня (або містить лише поточного юзера) --}}
                            <div class="list-group-item p-4 text-center text-muted">
                                Інших користувачів не знайдено.
                            </div>
                        @endforelse {{-- Кінець циклу @forelse --}}

                    </div> {{-- .list-group --}}
                </div> {{-- .card --}}

            </div> {{-- .col --}}
        </div> {{-- .row --}}
    </div> {{-- .container --}}
@endsection
