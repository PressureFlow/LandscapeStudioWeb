document.getElementById('burger').addEventListener('click', function () {
    document.getElementById('nav').classList.toggle('open');
});

document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".portfolio-card");

    cards.forEach(function (card) {
        card.addEventListener("click", function () {
            const url = card.dataset.url;

            if (url) {
                window.location.href = url;
            }
        })
    })
});

document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("#requestForm");

    if (!form) {
        return;
    }

    const name = form.querySelector('[name="name"]');
    const phone = form.querySelector('[name="phone"]');
    const email = form.querySelector('[name="email"]');

    // Вывод сообщения об ошибке
    function showError(input, message) {
        let error = input.parentElement.querySelector(".error-message");

        if (!error) {
            error = document.createElement("small");
            error.className = "error-message";
            input.parentElement.appendChild(error);
        }

        error.textContent = message;
        input.classList.add("input-error");
    }

    // Удаление ошибки
    function clearError(input) {
        const error = input.parentElement.querySelector(".error-message");

        if (error) {
            error.remove();
        }

        input.classList.remove("input-error");
    }

    // Проверка имени
    function validateName() {
        clearError(name);

        if (name.value.trim().length < 2) {
            showError(name, "Введите имя (минимум 2 символа)");
            return false;
        }

        return true;
    }

    // Проверка телефона
    function validatePhone() {
        clearError(phone);

        const digits = phone.value.replace(/\D/g, "");

        const valid =
            digits.length === 10 ||
            (digits.length === 11 &&
                (digits.startsWith("7") || digits.startsWith("8")));

        if (!valid) {
            showError(phone, "Введите корректный номер телефона");
            return false;
        }

        return true;
    }

    // Проверка email
    function validateEmail() {
        clearError(email);

        const value = email.value.trim();

        if (value === "") {
            return true;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(value)) {
            showError(email, "Введите корректный email");
            return false;
        }

        return true;
    }

    // Проверка при отправке формы
    form.addEventListener("submit", function (event) {

        const nameValid = validateName();
        const phoneValid = validatePhone();
        const emailValid = validateEmail();

        if (!nameValid || !phoneValid || !emailValid) {
            event.preventDefault();
        }

    });

    // Убираем ошибки при изменении полей
    name.addEventListener("input", validateName);
    phone.addEventListener("input", validatePhone);
    email.addEventListener("input", validateEmail);

});