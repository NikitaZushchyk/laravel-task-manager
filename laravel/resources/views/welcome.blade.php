@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">

                {{-- Головний "Hero" блок --}}
                <div class="p-5 mb-4 bg-light rounded-3 text-center">
                    <div class="container-fluid py-5">
                        <h1 class="display-5 fw-bold">Ласкаво просимо до Project Manager</h1>
                        <p class="fs-4 col-md-10 mx-auto">
                            Простий та потужний інструмент для управління вашими проектами, відстеження завдань та ефективної співпраці з командою.
                        </p>

                        {{--
                            Кнопки показуються тільки гостям.
                            Ми використовуємо @guest, хоча на цій сторінці і так
                            будуть тільки гості (бо вона в 'guest' middleware)
                        --}}
                        @guest
                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-5">
                                <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 gap-3">
                                    Почати роботу (Реєстрація)
                                </a>
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">
                                    Увійти
                                </a>
                            </div>
                        @endguest
                    </div>
                </div>

                {{-- Блок з "фічами" --}}
                <div class="row g-4 py-5 text-center">
                    <div class="col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4">
                                <h2 class="h1 text-primary mb-3">
                                    <i class="bi bi-collection-fill"></i>
                                </h2>
                                <h4 class="h5">Керуйте Проектами</h4>
                                <p class="text-muted">Створюйте проекти, додавайте учасників та тримайте все під контролем в одному місці.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4">
                                <h2 class="h1 text-primary mb-3">
                                    <i class="bi bi-check2-square"></i>
                                </h2>
                                <h4 class="h5">Відстежуйте Завдання</h4>
                                <p class="text-muted">Призначайте завдання, встановлюйте пріоритети та коментуйте прогрес виконання.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body p-4">
                                <h2 class="h1 text-primary mb-3">
                                    <i class="bi bi-bell-fill"></i>
                                </h2>
                                <h4 class="h5">Отримуйте Сповіщення</h4>
                                <p class="text-muted">Будьте в курсі всіх оновлень: нові коментарі, додавання до завдань та інше.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
