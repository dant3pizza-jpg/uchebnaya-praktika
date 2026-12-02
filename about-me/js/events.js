console.log('Обработчики событий подключены');

// Задача 1
const helloBtn = document.querySelector('#hello-btn');
const helloResult = document.querySelector('#hello-result');

helloBtn.addEventListener('click', function () {
    helloResult.textContent = 'Уже нажато!';
});

let count = 0;

const counter = document.querySelector('#counter');
const plusBtn = document.querySelector('#plus-btn');
const minusBtn = document.querySelector('#minus-btn');
const resetBtn = document.querySelector('#reset-btn');

plusBtn.addEventListener('click', function () {
    count = count + 1;
    counter.textContent = count;
});

minusBtn.addEventListener('click', function () {
    count = count - 1;
    counter.textContent = count;
});

resetBtn.addEventListener('click', function () {
    count = 0;
    counter.textContent = count;
});

// Задача 3
const nameInput = document.querySelector('#name-input');
const nameResult = document.querySelector('#name-result');

nameInput.addEventListener('input', function () {
    const userName = nameInput.value.trim();

    if (userName === '') {
        nameResult.textContent = 'Введите ваше имя';
    } else {
        nameResult.textContent = `Привет, ${userName}!`;
    }
});

// Задача  4
const colorBox = document.querySelector('#color-box');
const colorBtn = document.querySelector('#color-btn');
const colorText = document.querySelector('#color-text');

let isBlue = false;

colorBtn.addEventListener('click', function () {
    if (isBlue === false) {
        colorBox.style.backgroundColor = 'lightblue';
        colorText.textContent = 'Цвет включен';
        isBlue = true;
    } else {
        colorBox.style.backgroundColor = 'white';
        colorText.textContent = 'Цвет выключен';
        isBlue = false;
    }
});

// Задача 5
const feedbackForm = document.querySelector('#feedback-form');

const feedbackName = document.querySelector('#feedback-name');

const formResult = document.querySelector('#form-result');

feedbackForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const userName = feedbackName.value.trim();
    if (userName === '') {
        formResult.textContent = 'Ошибка: введите имя';
        formResult.style.color = 'red';
    } else {
        formResult.textContent = `Спасибо, ${userName}! Данные проверены.`;
        formResult.style.color = 'green';
    }
});