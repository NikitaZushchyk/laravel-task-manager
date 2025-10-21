<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project Manager</title>

    <!-- Підключаємо Bootstrap CSS через CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div id="app">

    <!-- ======================= ХЕДЕР ПОЧИНАЄТЬСЯ ТУТ ======================= -->
    <header class="p-3 mb-3 border-bottom bg-light">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">

                {{-- Логотип або назва сайту --}}
                <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-dark text-decoration-none me-lg-4">
                    <strong>ProjectManager</strong>
                </a>

                {{-- Посилання в меню --}}
                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                    <li><a href="/main" class="nav-link px-2 link-secondary">Головна</a></li>
                    <li><a href="#" class="nav-link px-2 link-dark">Проєкти</a></li>
                    <li><a href="#" class="nav-link px-2 link-dark">Користувачі</a></li>
                </ul>

                {{-- Кнопки входу та реєстрації --}}
                <div class="text-end">
                    <a href="/login" role="button" class="btn btn-outline-dark me-2">Увійти</a>
                    <a href="/register" role="button" class="btn btn-primary">Реєстрація</a>
                </div>

            </div>
        </div>
    </header>
    <!-- ======================= ХЕДЕР ЗАКІНЧУЄТЬСЯ ТУТ ======================= -->

    <main class="py-4">
        {{-- Сюди буде вставлятися унікальний контент кожної сторінки --}}
        @yield('content')
    </main>

    {{-- Тут в майбутньому можна буде додати футер --}}

</div>

<!-- Підключаємо Bootstrap JS через CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
