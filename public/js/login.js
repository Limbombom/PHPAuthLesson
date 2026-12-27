document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('login-form');
    const errorsBox = document.getElementById('login-errors');
    const errorsList = document.getElementById('login-errors-list');

    function showErrors(messages) {
        errorsList.innerHTML = '';

        for (let i = 0; i < messages.length; i++) {
            const item = document.createElement('li');
            item.textContent = messages[i];
            errorsList.appendChild(item);
        }

        errorsBox.hidden = false;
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

    loginForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        errorsBox.hidden = true;
        errorsList.innerHTML = '';

        const button = loginForm.querySelector('button[type="submit"]');
        button.disabled = true;

        try {
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': loginForm.elements.csrf_token.value
                },
                body: JSON.stringify({
                    website: loginForm.elements.website.value,
                    login: loginForm.elements.login.value,
                    password: loginForm.elements.password.value
                })
            });

            const data = await response.json();

            if (!response.ok) {
                showErrors(getErrorMessages(data));
                return;
            }

            window.location.reload();
        } catch (error) {
            showErrors(['Не удалось войти. Попробуйте ещё раз.']);
        } finally {
            button.disabled = false;
        }
    });
});
