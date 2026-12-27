document.addEventListener('DOMContentLoaded', function () {
    const profileForm = document.getElementById('profile-form');
    const profileErrorsBox = document.getElementById('profile-errors');
    const profileErrorsList = document.getElementById('profile-errors-list');
    const profileSuccessBox = document.getElementById('profile-success');

    const passwordForm = document.getElementById('password-form');
    const passwordErrorsBox = document.getElementById('password-errors');
    const passwordErrorsList = document.getElementById('password-errors-list');
    const passwordSuccessBox = document.getElementById('password-success');

    const logoutForm = document.getElementById('logout-form');
    const logoutErrorsBox = document.getElementById('logout-errors');
    const logoutErrorsList = document.getElementById('logout-errors-list');

    function showErrors(errorsBox, errorsList, messages) {
        errorsList.innerHTML = '';

        for (let i = 0; i < messages.length; i++) {
            const item = document.createElement('li');
            item.textContent = messages[i];
            errorsList.appendChild(item);
        }

        errorsBox.hidden = false;
    }

    function hideErrors(errorsBox, errorsList) {
        errorsBox.hidden = true;
        errorsList.innerHTML = '';
    }

    function getErrorMessages(data) {
        if (data && data.error && data.error.errors && data.error.errors.length) {
            return data.error.errors;
        }

        if (data && data.error && data.error.message) {
            return [data.error.message];
        }

        return ['Ошибка запроса'];
    }

    profileForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        hideErrors(profileErrorsBox, profileErrorsList);
        profileSuccessBox.hidden = true;
        profileSuccessBox.textContent = '';

        const button = profileForm.querySelector('button[type="submit"]');
        button.disabled = true;

        try {
            const response = await fetch('/api/me', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': profileForm.elements.csrf_token.value
                },
                body: JSON.stringify({
                    website: profileForm.elements.website.value,
                    login: profileForm.elements.login.value,
                    email: profileForm.elements.email.value,
                    first_name: profileForm.elements.first_name.value,
                    second_name: profileForm.elements.second_name.value
                })
            });

            const data = await response.json();

            if (!response.ok) {
                showErrors(profileErrorsBox, profileErrorsList, getErrorMessages(data));
                return;
            }

            const user = data.data.user;

            document.getElementById('current-login').textContent = user.login;
            profileForm.elements.login.value = user.login;
            profileForm.elements.email.value = user.email;
            profileForm.elements.first_name.value = user.first_name || '';
            profileForm.elements.second_name.value = user.second_name || '';

            profileSuccessBox.textContent = 'Профиль сохранён';
            profileSuccessBox.hidden = false;
        } catch (error) {
            showErrors(profileErrorsBox, profileErrorsList, ['Не удалось сохранить профиль. Попробуйте ещё раз.']);
        } finally {
            button.disabled = false;
        }
    });

    passwordForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        hideErrors(passwordErrorsBox, passwordErrorsList);
        passwordSuccessBox.hidden = true;
        passwordSuccessBox.textContent = '';

        const button = passwordForm.querySelector('button[type="submit"]');
        button.disabled = true;

        try {
            const response = await fetch('/api/me/password', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': passwordForm.elements.csrf_token.value
                },
                body: JSON.stringify({
                    website: passwordForm.elements.website.value,
                    current_password: passwordForm.elements.current_password.value,
                    new_password: passwordForm.elements.new_password.value
                })
            });

            const data = await response.json();

            if (!response.ok) {
                showErrors(passwordErrorsBox, passwordErrorsList, getErrorMessages(data));
                return;
            }

            passwordForm.reset();

            passwordSuccessBox.textContent = 'Пароль изменён';
            passwordSuccessBox.hidden = false;
        } catch (error) {
            showErrors(passwordErrorsBox, passwordErrorsList, ['Не удалось изменить пароль. Попробуйте ещё раз.']);
        } finally {
            button.disabled = false;
        }
    });

    logoutForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        hideErrors(logoutErrorsBox, logoutErrorsList);

        const button = logoutForm.querySelector('button[type="submit"]');
        button.disabled = true;

        try {
            const response = await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'X-CSRF-Token': logoutForm.elements.csrf_token.value
                }
            });

            const data = await response.json();

            if (!response.ok) {
                showErrors(logoutErrorsBox, logoutErrorsList, getErrorMessages(data));
                return;
            }

            window.location.reload();
        } catch (error) {
            showErrors(logoutErrorsBox, logoutErrorsList, ['Не удалось выйти. Попробуйте ещё раз.']);
        } finally {
            button.disabled = false;
        }
    });
});
