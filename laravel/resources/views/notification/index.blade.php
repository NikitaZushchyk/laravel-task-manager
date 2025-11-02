@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h2 mb-0">Мої сповіщення</h1>
                </div>

                {{-- ГОЛОВНИЙ БЛОК: СПИСОК СПОВІЩЕНЬ --}}
                <div class="card">
                    <div class="card-body p-0">
                        {{--
                            Використовуємо list-group-flush, щоб прибрати рамки
                            і зробити список чистішим, як у вашому профілі.
                        --}}
                        <div class="list-group list-group-flush">

                            {{--
                                $notifications приходить з NotificationController@index
                            --}}
                            @forelse ($notifications as $notification)
                                {{--
                                    Кожен елемент списку є посиланням, якщо 'url' існує.
                                    Ми також перевіряємо, чи сповіщення НЕ прочитане.
                                --}}
                                <a href="{{ $notification->data['url'] ?? '#' }}"
                                   class="list-group-item list-group-item-action py-3 {{ !$notification->read_at ? 'list-group-item-light' : '' }}">

                                    <div class="d-flex w-100 align-items-center">
                                        {{--
                                            Іконка (крапка) для непрочитаних.
                                            Якщо $notification->read_at є null, значить воно нове.
                                        --}}
                                        @if (!$notification->read_at)
                                            <span class="badge bg-primary rounded-pill me-3" title="Нове сповіщення">&nbsp;</span>
                                        @else
                                            {{-- Пусте місце, щоб вирівняти прочитані --}}
                                            <span class="badge rounded-pill me-3 invisible">&nbsp;</span>
                                        @endif

                                        {{-- Тіло сповіщення --}}
                                        <div class="flex-grow-1">
                                            {{--
                                                Повідомлення, яке ми згенерували в toDatabase()
                                                Додаємо fw-bold, якщо воно непрочитане.
                                            --}}
                                            <p class="mb-1 {{ !$notification->read_at ? 'fw-bold' : '' }}">
                                                {{ $notification->data['message'] }}
                                            </p>

                                            {{-- Дата сповіщення --}}
                                            <small class="text-muted">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                {{--
                                    Це покажеться, якщо $notifications->isEmpty()
                                --}}
                                <div class="card-body text-center">
                                    <p class="text-muted my-3">У вас поки що немає сповіщень.</p>
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
