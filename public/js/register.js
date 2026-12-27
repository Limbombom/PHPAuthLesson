document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('register-form');
    const errorsBox = document.getElementById('form-errors');
    const errorsList = document.getElementById('form-errors-list');
    const successBox = document.getElementById('form-success');
    const submitButton = document.getElementById('register-button');

    function showErrors(messages) {
        errorsList.innerHTML = '';

        for (let i = 0; i < messages.length; i++) {
            const item = document.createElement('li');
            item.textContent = messages[i];
            errorsList.appendChild(item);
        }

        errorsBox.hidden = false;
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        errorsBox.hidden = true;
        successBox.hidden = true;
        submitButton.disabled = true;

        const body = {
            website: form.elements.website.value,
            login: document.getElementById('login').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            first_name: document.getElementById('first_name').value,
            second_name: document.getElementById('second_name').value
        };

        try {
            const response = await fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': document.getElementById('csrf_token').value
                },
                body: JSON.stringify(body)
            });

            const data = await response.json();

            if (!response.ok) {
                showErrors(data.error.errors || [data.error.message]);
                return;
            }

            form.hidden = true;
            successBox.textContent = 'Регистрация успешна';
            successBox.hidden = false;
        } catch (error) {
            showErrors(['Не удалось отправить форму. Попробуйте ещё раз.']);
        } finally {
            submitButton.disabled = false;
        }
    });
});
