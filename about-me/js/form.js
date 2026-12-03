console.log('Проверка формы подключена');

const form = document.querySelector('#registration-form');
const nameInput = document.querySelector('#student-name');
const emailInput = document.querySelector('#student-email');
const passwordInput = document.querySelector('#student-password');
const groupInput = document.querySelector('#student-group');
const result = document.querySelector('#result');

// ===== Проверка формы =====

form.addEventListener('submit', function (event) {

    event.preventDefault();

    const name = nameInput.value.trim();
    const email = emailInput.value.trim();
    const password = passwordInput.value;

    if (name === '') {
        result.textContent = 'Введите имя';
        result.className = 'error';
        return;
    }

    if (name.length < 2) {
        result.textContent = 'Имя слишком короткое';
        result.className = 'error';
        return;
    }

    if (name.length > 30) {
        result.textContent = 'Имя слишком длинное';
        result.className = 'error';
        return;
    }

    if (email === '') {
        result.textContent = 'Введите email';
        result.className = 'error';
        return;
    }

    if (!email.includes('@') || !email.includes('.')) {
        result.textContent = 'Неверный email';
        result.className = 'error';
        return;
    }

    if (password.trim() === '') {
        result.textContent = 'Пароль не может состоять только из пробелов';
        result.className = 'error';
        return;
    }

    if (password.length < 6) {
        result.textContent = 'Пароль слишком короткий';
        result.className = 'error';
        return;
    }

    result.textContent = `Данные проверены. Пользователь: ${name}, email: ${email}`;
    result.className = 'success';
});

// ===== Сохранение имени в localStorage =====

const saveNameBtn = document.querySelector('#save-name');
const showNameBtn = document.querySelector('#show-name');
const deleteNameBtn = document.querySelector('#delete-name');
const savedNameResult = document.querySelector('#saved-result');

saveNameBtn.addEventListener('click', function () {

    const name = nameInput.value.trim();

    if (name === '') {
        savedNameResult.textContent = 'Сначала введите имя';
        savedNameResult.className = 'error';
        return;
    }

    localStorage.setItem('studentName', name);
    savedNameResult.textContent = 'Имя сохранено';
    savedNameResult.className = 'success';

});

showNameBtn.addEventListener('click', function () {

    const name = localStorage.getItem('studentName');

    if (name === null) {
        savedNameResult.textContent = 'Имя не сохранено';
        savedNameResult.className = 'error';
    } else {
        savedNameResult.textContent = 'Ваше имя: ' + name;
        savedNameResult.className = 'success';
    }

});

deleteNameBtn.addEventListener('click', function () {

    const name = localStorage.getItem('studentName');

    if (name === null) {
        savedNameResult.textContent = 'Имя не сохранено';
        savedNameResult.className = 'error';
        return;
    }

    localStorage.removeItem('studentName');
    savedNameResult.textContent = 'Имя удалено';
    savedNameResult.className = 'success';

});

// ===== Сохранение группы в localStorage =====

const saveGroupBtn = document.querySelector('#save-group');
const showGroupBtn = document.querySelector('#show-group');
const deleteGroupBtn = document.querySelector('#delete-group');
const savedGroupResult = document.querySelector('#saved-group-result');

saveGroupBtn.addEventListener('click', function () {

    const group = groupInput.value.trim();

    if (group === '') {
        savedGroupResult.textContent = 'Введите название группы';
        savedGroupResult.className = 'error';
        return;
    }

    localStorage.setItem('studentGroup', group);
    savedGroupResult.textContent = `Группа «${group}» сохранена`;
    savedGroupResult.className = 'success';

});

showGroupBtn.addEventListener('click', function () {

    const group = localStorage.getItem('studentGroup');

    if (group === null) {
        savedGroupResult.textContent = 'Группа не сохранена';
        savedGroupResult.className = 'error';
    } else {
        savedGroupResult.textContent = 'Ваша группа: ' + group;
        savedGroupResult.className = 'success';
    }

});

deleteGroupBtn.addEventListener('click', function () {

    const group = localStorage.getItem('studentGroup');

    if (group === null) {
        savedGroupResult.textContent = 'Группа не сохранена';
        savedGroupResult.className = 'error';
        return;
    }

    localStorage.removeItem('studentGroup');
    savedGroupResult.textContent = 'Группа удалена';
    savedGroupResult.className = 'success';

});

const themeBtn = document.querySelector('#theme-btn');
const themeResult = document.querySelector('#theme-result');



const theme = localStorage.getItem('theme');

if (theme === 'dark') {
    document.body.classList.add('dark');
    themeResult.textContent = 'Тёмная тема включена';
} else {
    themeResult.textContent = 'Светлая тема включена';
}


themeBtn.addEventListener('click', function () {

    document.body.classList.toggle('dark');

    if (document.body.classList.contains('dark')) {
        localStorage.setItem('theme', 'dark');
        themeResult.textContent = 'Тёмная тема включена';
    } else {
        localStorage.setItem('theme', 'light');
        themeResult.textContent = 'Светлая тема включена';
    }

    themeResult.className = 'success';
});

const languageInput = document.querySelector('#fav-language');
const saveLanguageBtn = document.querySelector('#save-language');
const loadLanguageBtn = document.querySelector('#load-language');
const clearLanguageBtn = document.querySelector('#clear-language');
const languageResult = document.querySelector('#language-result');

const LANGUAGE_KEY = 'favoriteLanguage';

saveLanguageBtn.addEventListener('click', function () {

    const language = languageInput.value.trim();

    if (language === '') {
        languageResult.textContent = 'Введите язык программирования';
        languageResult.className = 'error';
        return;
    }

    localStorage.setItem(LANGUAGE_KEY, language);
    languageResult.textContent = `Язык «${language}» сохранён`;
    languageResult.className = 'success';

});

loadLanguageBtn.addEventListener('click', function () {

    const language = localStorage.getItem(LANGUAGE_KEY);

    if (language === null) {
        languageResult.textContent = 'Язык не сохранён';
        languageResult.className = 'error';
    } else {
        languageInput.value = language;
        languageResult.textContent = `Ваш любимый язык: ${language}`;
        languageResult.className = 'success';
    }

});

clearLanguageBtn.addEventListener('click', function () {

    const language = localStorage.getItem(LANGUAGE_KEY);

    if (language === null) {
        languageResult.textContent = 'Язык не сохранён';
        languageResult.className = 'error';
        return;
    }

    localStorage.removeItem(LANGUAGE_KEY);
    languageResult.textContent = 'Сохранённый язык удалён';
    languageResult.className = 'success';

});