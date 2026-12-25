<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Регистрация</title>
</head>
<body>
<h1>Регистрация</h1>
<?php if (!empty($arParams['errors'])): ?>
    <div class="errors">
        <ul>
            <?php foreach ($arParams['errors'] as $error): ?>
                <li><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<form method="post" action="/register">
    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars($arParams['csrfToken'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
    >

    <p>
        <label>Логин<br>
            <input type="text" name="login" required>
        </label>
    </p>
    <p>
        <label>Email<br>
            <input type="email" name="email" required>
        </label>
    </p>
    <p>
        <label>Имя<br>
            <input type="text" name="first_name">
        </label>
    </p>
    <p>
        <label>Фамилия<br>
            <input type="text" name="second_name">
        </label>
    </p>
    <p>
        <label>Пароль<br>
            <input type="password" name="password" required>
        </label>
    </p>
    <button type="submit">Зарегистрироваться</button>
</form>

<p><a href="/">На главную</a></p>
</body>
</html>
