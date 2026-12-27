<?php
$csrfToken = htmlspecialchars($arParams['csrfToken'] ?? '', ENT_QUOTES, 'UTF-8');
$user = $arParams['user'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Профиль</title>
    <script src="/js/profile.js"></script>
    <link rel="stylesheet" href="/css/forms.css">
</head>
<body>
<h1>Профиль</h1>
<p>Вы вошли как <strong id="current-login"><?= htmlspecialchars($user['login'], ENT_QUOTES, 'UTF-8') ?></strong></p>

<div id="profile-errors" class="errors" role="alert" hidden>
    <ul id="profile-errors-list"></ul>
</div>
<div id="profile-success" role="status" hidden></div>

<form id="profile-form" method="post" action="/api/me">
    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

    <p>
        <label>Логин<br>
            <input type="text" name="login" value="<?= htmlspecialchars($user['login'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="username" required>
        </label>
    </p>
    <p>
        <label>Email<br>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" autocomplete="email" required>
        </label>
    </p>
    <p>
        <label>Имя<br>
            <input type="text" name="first_name" value="<?= htmlspecialchars((string)($user['first_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" autocomplete="given-name">
        </label>
    </p>
    <p>
        <label>Фамилия<br>
            <input type="text" name="second_name" value="<?= htmlspecialchars((string)($user['second_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" autocomplete="family-name">
        </label>
    </p>
    <div class="website">
        <input type="text" name="website" autocomplete="off">
    </div>
    <button type="submit">Сохранить</button>
</form>

<h2>Смена пароля</h2>

<div id="password-errors" class="errors" role="alert" hidden>
    <ul id="password-errors-list"></ul>
</div>
<div id="password-success" role="status" hidden></div>

<form id="password-form" method="post" action="/api/me/password">
    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

    <p>
        <label>Текущий пароль<br>
            <input type="password" name="current_password" autocomplete="current-password" required>
        </label>
    </p>
    <p>
        <label>Новый пароль<br>
            <input type="password" name="new_password" autocomplete="new-password" required>
        </label>
    </p>
    <div class="website">
        <input type="text" name="website" autocomplete="off">
    </div>
    <button type="submit">Сменить пароль</button>
</form>

<div id="logout-errors" class="errors" role="alert" hidden>
    <ul id="logout-errors-list"></ul>
</div>

<form id="logout-form" method="post" action="/api/logout">
    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
    <button type="submit">Выйти</button>
</form>
</body>
</html>
