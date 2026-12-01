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
console.log(greeting);

// ===== Пара 23: условия и циклы =====.

const number = 17;
if (number % 2 === 0) {
    console.log(number + ' - чётное');
} else {
    console.log(number + ' - нечётное');
}

if (number > 0) {
    console.log('Положительное');
} else if (number < 0) {
    console.log('Отрицательное');
} else {
    console.log('Ноль');
}

const userNumber = Number(prompt('Введите целое число'));

if (Number.isNaN(userNumber)) {
    console.log('Это не число');
} else if (userNumber % 2 === 0) {
    console.log(userNumber + ' - чётное');
} else {
    console.log(userNumber + ' - нечётное');
}

const score = 78;
let mark;

if (score >= 90) {
    mark = 5;
} else if (score >= 75) {
    mark = 4;
} else if (scoe >= 60) {
    mark = 3;
} else {
    mark = 2;
}

console.log(`Баллов: ${score}, оценка: ${mark}`);

const dayNumber = 3;
let dayName;

switch (dayNumber) {
    case 1:
        dayName = 'понедельник';
        break;
    case 2:
        dayName = 'вторник';
        break;
    case 3:
        dayName = 'среда';
        break;
    case 4:
        dayName = 'четверг';
        break;
    case 5:
        dayName = 'пятница';
        break;
    case 6:
        dayName = 'суббота';
        break;
    case 7:
        dayName = 'воскресенье';
        break;
    default:
        dayName = 'такого дня нет';    
}

console.log(`День ${dayNumber}: ${dayName}`);

const isWeekend = dayNumber === 6 || dayNumber === 7;
const notWeekend = dayNumber >= 1 || dayNumber <= 5;
console.log(`Выходной:`, isWeekend);
console.log(`Будний:`, notWeekend);
for (let i = 1; i <= 10; i++) {
    console.log(`7 x ${i} = ${7 * i}`);
}

const n = 5;
let sum = 0;
let k = 1;
while (k <= n) {
    sum = sum + k;
    k = k + 1;
}
console.log(`Сумма чисел от 1 до ${n}: ${sum}`);

// ===== Пара 24: функции и массивы =====.
// Задача 9
function greet(name) {
    return `Привет, ${name}!`;
}

console.log(greet('Анна'));

console.log(greet('Пётр'));

function isEven(number) {
    return number % 2 === 0;
}

console.log(isEven(10));

console.log(isEven(7));

function test() { 
    const inside = 'внутри'; 
    console.log(inside); 
    } 
    test(); 
    // console.log(inside); 
//  Задача 10
    const square = (x) => x * x;
    const celsiusToFahrenheit = (c) => c * 9 / 5 + 32;
    const addNumbers = (a, b) => a + b;

    console.log(square(7));
    console.log(celsiusToFahrenheit(20));
    console.log(addNumbers(2,3));
// Задача 11
    const subjects = ['Математика','Информатика', 'Физика'];
    console.log(subjects.length);
    console.log(subjects[0]);
    console.log(subjects[subjects.length - 1]);

    subjects.push('История');
    console.log(subjects);
    const removed = subjects.pop();
    console.log('Удалили:', removed);
// Задача 12. map и filter
    const numbers = [3, 8, 12, 5, 20, 1];
    const doubled = numbers.map((x) => x * 2);
    const big = numbers.filter((x) => x > 5);
    console.log(doubled);
    console.log(big);
    console.log(numbers);

    // Самостоятельная часть пары 24.
    function analyzeGrades(list) {
        console.log ("Количество оценок:", list.length);
        console.log("Средний балл:", getAverage(list).toFixed(2));

        const twos = list.filter((grade) => grade == 2);
        console.log("Количество двоек:", twos.length);
    }

    analyzeGrades([5, 4, 3, 2, 5, 4, 2]);
    function getAverage(list) {
        const sum = list.reduce((total, grade) => total + grade, 0);
        return sum / list.length;
    }