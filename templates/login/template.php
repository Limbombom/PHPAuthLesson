<?php $csrfToken = htmlspecialchars($arParams['csrfToken'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Вход</title>
    <script src="/js/login.js" ></script>
    <link rel="stylesheet" href="/css/forms.css">
</head>
<body>
<h1>Вход</h1>

<div id="login-errors" class="errors" role="alert" hidden>
    <ul id="login-errors-list"></ul>
</div>

<form id="login-form" method="post" action="/api/login">
    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

    <p>
        <label>Логин<br>
            <input type="text" name="login" autocomplete="username" required>
        </label>
    </p>
    <p>
        <label>Пароль<br>
            <input type="password" name="password" autocomplete="current-password" required>
        </label>
    </p>
    <div class="website">
        <input type="text" name="website" autocomplete="off">
    </div>
    <button type="submit">Войти</button>
</form>

<p><a href="/register">Регистрация</a></p>
</body>
</html>
