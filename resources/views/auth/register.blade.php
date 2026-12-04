<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdFlow — Регистрация</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Unbounded:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<main class="container">
    <div class="login-layout">
        <section class="login-hero">
            <div>
                <h1 class="login-hero-title">Ваши задачи в AdFlow</h1>
                <p class="login-hero-text">После регистрации вы сможете просматривать и отмечать свои задачи.</p>
            </div>
        </section>

        <section class="login-card">
            <div class="logo-box">
                <div class="logo-badge"></div>
                <p class="logo-title">AdFlow</p>
            </div>

            <h2 class="login-title">Создать учётную запись</h2>

            @if($errors->any())
                <div class="error-box" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="login-form">
                @csrf
                <label class="field-label">Имя
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="150" required class="field-input">
                </label>
                <label class="field-label">Email
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required class="field-input">
                </label>
                <label class="field-label">Пароль (от 8 символов)
                    <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required class="field-input">
                </label>
                <label class="field-label">Подтверждение пароля
                    <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required class="field-input">
                </label>
                <button type="submit" class="btn-dark btn-full">Зарегистрироваться</button>
                <a href="{{ route('login') }}" class="page-desc" style="text-align: center;">Уже есть аккаунт? Войти</a>
            </form>
        </section>
    </div>
</main>
</body>
</html>
