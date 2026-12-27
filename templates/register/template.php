<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Регистрация</title>
    <script src="/js/register.js"></script>
    <link rel="stylesheet" href="/css/forms.css">
</head>
<body>
<h1>Регистрация</h1>

<div id="form-errors" class="errors" role="alert" hidden>
    <ul id="form-errors-list"></ul>
</div>
<div id="form-success" role="status" hidden></div>

<form id="register-form" method="post" action="/api/register">
    <input type="hidden"
           id="csrf_token"
           name="csrf_token"
           value="<?= htmlspecialchars($arParams['csrfToken'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <p>
        <label>Логин<br>
            <input type="text" id="login" name="login" autocomplete="username" required>
        </label>
    </p>
    <p>
        <label>Email<br>
            <input type="email" id="email" name="email" autocomplete="email" required>
        </label>
    </p>
    <p>
        <label>Имя<br>
            <input type="text" id="first_name" name="first_name" autocomplete="given-name">
        </label>
    </p>
    <p>
        <label>Фамилия<br>
            <input type="text" id="second_name" name="second_name" autocomplete="family-name">
        </label>
    </p>
    <p>
        <label>Пароль<br>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
        </label>
    </p>
    <div class="website">
        <input type="text" name="website" autocomplete="off">
    </div>
    <button type="submit" id="register-button">Зарегистрироваться</button>
</form>

<p><a href="/">На главную</a></p>
</body>
</html>
