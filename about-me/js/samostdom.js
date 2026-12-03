const courseTitle = 'JavaScript';
const studentFullName = 'Павлов Кирилл';
const studentGroupNumber = 'ИС-2К-25';
const studentTopicsCount  = 4;

document.querySelector('#cours-title').textContent = 'Информация о курсе';
document.querySelector('#course-name').textContent =
`Название дисциплины: ${courseTitle}`;
document.querySelector('#course-student').textContent =
`Студент: ${studentFullName}`;
document.querySelector('#course-group').textContent =
`Номер группы: ${studentGroupNumber}`;
document.querySelector('#course-topics').textContent =
`Количество изученных тем JavaScript: ${studiedTopicsCount}`;

const productCard = document.querySelector('#course-title');

productCard.style.backgroundColor = '#e7f3f2';
productCard.style.padding = '24px';
productCard.style.border = '2px solid blue';
productCard.style.borderRadius = '300px';

const resultMessage = document.querySelector('#course-result');
resultMessage.textContent = 'Практическая работа завершена';
resultMessage.classList.add('completed');

console.log('Итоговая информаци о курсе заполнена');