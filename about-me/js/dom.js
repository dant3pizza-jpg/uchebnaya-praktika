// Практическая работа

console.log('DOM подключён');

const mainTitle = document.querySelector('#main-title');
mainTitle.textContent = 'Моя первая работа с DOM';

const message = document.querySelector('#message');
message.textContent = 'Теперь я умею менять содержимое страницы';

// Задача 2
const studentName = 'Павлов Кирилл';
const studentGroup = 'ИС-2К-25';
//Самостоятельно
const studentAge = '17';
const studentLanguage = 'не знаю';

document.querySelector('#student-name').textContent = `Студент: ${studentName}`;

document.querySelector('#student-group').textContent = `Группа: ${studentGroup}`;

document.querySelector('#student-age').textContent = `Возраст: ${studentAge}`;

document.querySelector('#student-language').textContent = `Язык: ${studentLanguage}`;

// Задача 3
const productCard = document.querySelector('#product-card');

productCard.style.backgroundColor = '#e7f3f2';
productCard.style.padding = '24px';
productCard.style.border = '2px solid blue';
productCard.style.borderRadius = '300px';

const productPrice = document.querySelector('#product-price');

productPrice.style.color = 'green';
productPrice.style.fontWeight = 'bold';

// Задача 4
const items = document.querySelectorAll('#subjects li');

console.log('Количество предметов:', items.length);

for (const item of items) {
    item.style.color = 'darkblue';
    item.style.fontSize = '20px';
    item.style.fontWeight = 'bold';
}

// Задача  5
const statusText = document.querySelector('#status');

statusText.classList.add('success');
statusText.textContent = 'Статус: выполнено';