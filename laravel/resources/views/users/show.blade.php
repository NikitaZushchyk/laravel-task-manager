@extends('layouts.app')

{{-- Весь контент сторінки вставляється в секцію 'content' --}}
@section('content')
    <div class="container">
        <div class="row justify-content-center">

            <!-- ======================= КАРТКА ПРОФІЛЮ (ЛІВА КОЛОНКА) ======================= -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body text-center">

                        {{-- Блок для аватара або першої літери імені --}}
                        <div class="mb-3">
                            @if($user->avatar)
                                {{-- Якщо є аватар - показуємо його --}}
                                <img src="{{ asset('storage/' . $user->avatar) }}"
                                     alt="{{ $user->name }}"
                                     class="rounded-circle img-fluid shadow-sm"
                                     style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #fff;">
                            @else
                                {{-- Якщо аватара немає - генеруємо "заглушку" з першою літерою --}}
                                <div class="d-flex justify-content-center align-items-center rounded-circle bg-primary text-white mx-auto shadow-sm"
                                     style="width: 150px; height: 150px; font-size: 4.5rem; font-weight: 500; border: 3px solid #fff;">
                                    {{-- Беремо перший символ імені, переводимо у верхній регістр --}}
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        {{-- Ім'я користувача --}}
                        <h2 class="card-title h4">{{ $user->name }}</h2>

                        {{-- Email --}}
                        <p class="text-muted mb-1">{{ $user->email }}</p>

                        {{-- Дата реєстрації. Використовуємо format() для гарного вигляду --}}
                        <p class="text-muted small">
                            Приєднався: {{ $user->created_at->format('d.m.Y') }}
                        </p>

                        {{-- Кнопка "Редагувати" тут не потрібна, бо це 100% чужий профіль --}}

                    </div>
                </div>
            </div>

            <!-- ======================= СПИСОК ПРОЄКТІВ (ПРАВА КОЛОНКА) ======================= -->
            <div class="col-lg-8 mt-4 mt-lg-0">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-bottom-0 rounded-top-3">
                        <h3 class="h5 mb-0">Проєкти користувача</h3>
                    </div>
                    <div class="card-body">

                        @php
                            // Об'єднуємо колекції проєктів, де юзер власник, і де він учасник.
                            $allProjects = $user->ownedProjects->merge($user->projects)->unique('id');
                        @endphp

                        @if($allProjects->count() > 0)
                            <ul class="list-group list-group-flush">
                                {{-- Проходимо по всіх проєктах --}}
                                @foreach($allProjects as $project)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        {{-- Назва проєкту (не клікабельна, як ти і просив) --}}
                                        <span class="fw-500">{{ $project->title }}</span>

                                        {{-- Додамо бейдж, щоб було видно роль юзера в проєкті --}}
                                        @if($project->user_id == $user->id)
                                            <span class="badge bg-primary rounded-pill">Власник</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill">Учасник</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            {{-- Якщо проєктів немає --}}
                            <p class="text-muted text-center">
                                Цей користувач ще не бере участі в жодному проєкті.
                            </p>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

