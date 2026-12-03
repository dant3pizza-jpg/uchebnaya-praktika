console.log('Интерактивная страница подключена');

// Задача 1
const  container = document.querySelector('#container');

const newParagraph = document.createElement('p');

newParagraph.textContent = 
  'Этот абзац создан с помощью JavaScript';

  container.append(newParagraph);

  // Самостоятельно

const aboutSection = document.querySelectorAll('section')[1];

const myParagraph = document.createElement('p');

myParagraph.textContent = 'Меня зовут Кирилл, моя группа ИС-2К-25';

aboutSection.append(myParagraph);

const heading = document.createElement('h3');

heading.textContent = 'Мои навыки';
heading.style.color='blue';

aboutSection.append(heading);

// Задача 2

const taskInput = document.querySelector('#task-input');
const addTaskBtn = document.querySelector('#add-task');
const taskList = document.querySelector('#task-list');

addTaskBtn.addEventListener('click', function () {

    const taskText = taskInput.value.trim();

    if (taskText === '') {
        alert('Введите название задачи');
        return;
    }

    const li = document.createElement('li');
    li.textContent = taskText + '';

    const doneBtn = document.createElement('button');
    doneBtn.textContent = 'Выполнено';
    doneBtn.addEventListener('click', function () {
        li.classList.toggle('completed');
    });

    // Кнопка удаления
    const deleteBtn = document.createElement('button');
    deleteBtn.textContent = 'Удалить';
    deleteBtn.addEventListener('click', function () {
        li.remove();
    });

    li.append(doneBtn);
    li.append(deleteBtn);
    taskList.append(li);

    taskInput.value = '';
});

// Задача 3

const questions = document.querySelectorAll('.question');

for (const question of questions) {
    
    question.addEventListener('click', function () {
        
        const answer = question.nextElementSibling;

        answer.classList.toggle('open');
    });
}

// Задача 4
const images = [
    'https://static.vecteezy.com/system/resources/previews/029/148/585/non_2x/java-file-format-icon-vector.jpg',
    'https://i.pinimg.com/736x/96/71/35/96713558b56b4e30ad5ff188026619d5.jpg',
    'https://i.pinimg.com/736x/ac/a7/3b/aca73bb9ad70e795ecba7528620204ba.jpg',
    'https://i.pinimg.com/474x/99/a6/18/99a6183377db32388080047e4f1ea9e7.jpg?nii=t'
];

let currentSlide = 0;

const sliderImage = document.querySelector('#slider-image');

const slideNumber = document.querySelector('#slide-number');

const nextBtn = document.querySelector('#next-slide');

const prevBtn = document.querySelector('#prev-slide');

function showSlide() {
    sliderImage.src = images[currentSlide];
    sliderImage.style.width = '400px';
    slideNumber.textContent =
    `Слайд ${currentSlide + 1} из  ${images.length}`;
}

nextBtn.addEventListener('click', function () {
    currentSlide++;

    if (currentSlide >= images.length) {
        currentSlide = 0;
    }

    showSlide();
});

prevBtn.addEventListener('click', function () {
    currentSlide--;

    if (currentSlide < 0) {
        currentSlide = images.length - 1;
    }

    showSlide();
});

showSlide();