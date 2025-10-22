<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Верифікація пошти</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    {{-- Стилі, щоб відцентрувати картку, як на сторінках входу --}}
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa; /* Світлий фон */
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-center py-3">
                    <h4 class="card-title mb-0">Підтвердіть свою Email адресу</h4>
                </div>
                <div class="card-body p-4 p-md-5">

                    <p class="text-center text-muted mb-4">
                        Дякуємо за реєстрацію! Перш ніж продовжити, будь ласка,
                        перевірте свою пошту та перейдіть за посиланням для верифікації.
                    </p>

                    {{-- Повідомлення про успішну відправку --}}
                    @if (session('message'))
                        <div class="alert alert-success text-center" role="alert">
                            {{ session('message') }}
                        </div>
                    @endif

                    <p class="text-center fw-bold mb-3">
                        Не отримали листа?
                    </p>

                    {{-- Форма для повторної відправки (кнопка на всю ширину) --}}
                    <form method="POST" action="{{ route('verification.send') }}" class="d-grid mb-4">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg">
                            Відправити лист повторно
                        </button>
                    </form>

                    {{-- Форма для виходу (якщо юзер хоче вийти) --}}
                    <form method="POST" action="{{ route('logout') }}" class="text-center">
                        @csrf
                        <button type="submit" class="btn btn-link text-muted">
                            Вийти з акаунту
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
