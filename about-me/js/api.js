console.log('Работа с API подключена');

// ===== Задача 1

const student = {
    name: 'Кирилл',              
    group: 'ИС-2К-25',
    age: 17,
    city: 'Чебоксары',          
    subjects: ['HTML', 'CSS', 'JavaScript', 'PHP'] 
};

console.log(student);
console.log(student.name);
console.log(student.subjects);

const jsonText = JSON.stringify(student);
console.log('JSON:', jsonText);

const restoredStudent = JSON.parse(jsonText);
console.log('После преобразования:', restoredStudent);

const jsonResult = document.querySelector('#json-result');
const subjectsCount = restoredStudent.subjects.length;

jsonResult.textContent =
    `Студент: ${restoredStudent.name}, группа: ${restoredStudent.group}, ` +
    `город: ${restoredStudent.city}. ` +
    `Количество предметов: ${subjectsCount}`;

// ===== Задача 2. 

const loadPostBtn = document.querySelector('#load-post');
const postResult = document.querySelector('#post-result');

loadPostBtn.addEventListener('click', function () {

    postResult.textContent = 'Загрузка...';

    fetch('https://jsonplaceholder.typicode.com/posts/1')
        .then(response => {
            if (!response.ok) {
                throw new Error('Ошибка HTTP: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            postResult.textContent = `Заголовок записи: ${data.title}`;
            console.log(data);
        })
        .catch(error => {
            postResult.textContent = 'Ошибка загрузки данных';
            console.error(error);
        });
});

// ===== Задача 3.

const loadUsersBtn = document.querySelector('#load-users');
const usersResult = document.querySelector('#users-result');

loadUsersBtn.addEventListener('click', async function () {

    usersResult.textContent = 'Загрузка...';

    try {
        const response = await fetch('https://jsonplaceholder.typicode.com/users');
        const users = await response.json();

        usersResult.innerHTML = '';

        const count = document.createElement('p');
        count.textContent = `Всего пользователей: ${users.length}`;
        usersResult.prepend(count);

        users.forEach(function (user) {
            const card = document.createElement('div');
            card.className = 'card';

            const name = document.createElement('h3');
            name.className = 'card-title';
            name.textContent = user.name;

            const info = document.createElement('p');
            info.innerHTML = `
                Email: ${user.email}<br>
                Телефон: ${user.phone}<br>
                Город: ${user.address.city}`;

            card.appendChild(name);
            card.appendChild(info);
            usersResult.appendChild(card);
        });
    } catch (error) {
        usersResult.textContent = 'Не удалось загрузить пользователей: ' + error.message;
        usersResult.className = 'error';
    }

});

// ===== Задача 4.

const loadProductsBtn = document.querySelector('#load-products');
const productsResult = document.querySelector('#products-result');

loadProductsBtn.addEventListener('click', async function () {

    productsResult.textContent = 'Загрузка...';

    try {
        const response = await fetch('https://dummyjson.com/products?limit=6');
        const data = await response.json();

        productsResult.innerHTML = '';


        data.products.forEach(function (product) {
            const card = document.createElement('div');
            card.className = 'product-card';

            const image = document.createElement('img');
            image.src = product.thumbnail;
            image.alt = product.title;
            image.width = 150;
            card.append(image);

            const title = document.createElement('h3');
            title.className = 'card-title';
            title.textContent = product.title;

            const category = document.createElement('p');
            category.className = 'product-category';
            category.textContent = `Категория: ${product.category}`;

            const description = document.createElement('p');
            description.className = 'product-description';
            description.textContent = product.description;

            const rating = document.createElement('p');
            rating.className = 'product-rating';
            rating.textContent = `Рейтинг: ${product.rating}`;

            const price = document.createElement('p');
            price.className = 'product-price';
            price.textContent = `Цена: ${product.price} руб.`;

            card.append(title, category, description, rating, price);
            productsResult.appendChild(card);
        });
    } catch (error) {
        productsResult.textContent = 'Не удалось загрузить товары: ' + error.message;
        productsResult.className = 'error';
    }

});

// ===== Задача 5.

const loadCommentsBtn = document.querySelector('#load-comments');
const commentsResult = document.querySelector('#comments-result');

loadCommentsBtn.addEventListener('click', async function () {

    commentsResult.textContent = 'Загрузка...';

    try {
        const response = await fetch('https://jsonplaceholder.typicode.com/comments?_limit=5');
        const comments = await response.json();

        commentsResult.innerHTML = '';

        comments.forEach(function (comment) {
            const card = document.createElement('div');
            card.className = 'card';

            const name = document.createElement('h3');
            name.className = 'card-title';
            name.textContent = comment.name;

            const info = document.createElement('p');
            info.innerHTML = `Email: ${comment.email}<br>${comment.body}`;

            card.appendChild(name);
            card.appendChild(info);
            commentsResult.appendChild(card);
        });
    } catch (error) {
        commentsResult.textContent = 'Не удалось загрузить комментарии: ' + error.message;
        commentsResult.className = 'error';
    }

});


const saveGroupBtn = document.querySelector('#save-group');

saveGroupBtn.addEventListener('click', function () {
    localStorage.setItem('student', JSON.stringify(restoredStudent));
    jsonResult.textContent += ' — группа сохранена ✔';
});