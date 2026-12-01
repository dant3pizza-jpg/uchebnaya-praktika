console.log('Скрипт подключён');

const fullName = 'Павлов Кирилл';

const group = 'ИС-2К-25';

let pagesCount = 5;

const isStudent = true;

console.log('Имя: ' + fullName);

console.log(`Группа: ${group}, страниц на сайте: ${pagesCount}`);

pagesCount = pagesCount + 1;

console.log(`После доработки страниц: ${pagesCount}`);

console.log('Студент:',  isStudent);

console.log(typeof 42);
console.log(typeof 'текст');
console.log(typeof true);
let notSet;
console.log(typeof notSet);
console.log('5' + 5);
console.log('5' - 2);
console.log(5 + 5);
console.log(Number('12') + 3);
console.log(Number('abc'));

const width = 8;
const height = 5;
console.log('Площадь:', width * height);
console.log('Периметр:', 2 * (width + height));

const mark1 = 5;
const mark2 = 4;
const mark3 = 5;
const average = (mark1 + mark2 + mark3) / 3;
console.log('Средний балл', average.toFixed(2));

const totalMinutes = 135;
const hours = Math.floor(totalMinutes / 60);
const minutes = totalMinutes % 60;
console.log(`${totalMinutes} минут = ${hours} ч ${minutes} мин`);

const city = ' Чебоксары ';
console.log(city.length);
console.log(city.trim());
console.log(city.trim().toUpperCase());

const text = 'Практика по веб-разработке';
console.log(text.slice(0, 8));

console.log(text.includes('веб'));

const greeting = `Привет, ${fullName}! Добро  пожаловать на сайт.`;
console.log(greeting);s