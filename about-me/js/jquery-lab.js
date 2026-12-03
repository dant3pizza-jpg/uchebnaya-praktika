console.log('jQuery подключена');
console.log('Версия:', $.fn.jquery);

// Задача 1. Изменение текста

$('#change-btn').click(function () {

    // Пункт 1: новый текст
    $('#message').text('Я изучаю jQuery');

    // Пункт 2: зелёный цвет
    $('#message').css('color', 'green');

    // Пункт 3: размер шрифта
    $('#message').css('font-size', '24px');

});

// Задача 2. Скрытие блока

$('#hide-btn').click(function () {
    $('#info-box').hide();
});

$('#show-btn').click(function () {
    $('#info-box').show();
});


$('#toggle-btn').click(function () {
    $('#info-box').toggle();
});

// Задача 3

$('#hello-btn').click(function () {

    const name = $('#name-input').val().trim();

    if (name === '') {

        $('#hello-result')
            .text('Введите имя')
            .css('color', 'red');

    } else if (name.length < 2) {
        $('#hello-result')
            .text('Имя должно содержать минимум 2 символа')
            .css('color', 'red');

    } else {
        $('#hello-result')
            .text('Привет, ' + name + '!')
            .css('color', 'green');
    }

});

// Задача 4.

$('#load-btn').click(function () {

    $('#users').text('Загрузка...');

    $.ajax({
        url: 'https://dummyjson.com/users?limit=10',
        method: 'GET',

        success: function (data) {

            const users = data.users;

            $('#users').empty();

            const count = $('<p>').text(`Всего пользователей: ${users.length}`);
            $('#users').append(count);

            for (const user of users) {

                const card = $('<div>').addClass('card');

                $('<h3>').text(`${user.firstName} ${user.lastName}`).appendTo(card);

                $('<p>').text(`Email: ${user.email}`).appendTo(card);
                $('<p>').text(`Телефон: ${user.phone}`).appendTo(card);
                $('<p>').text(`Город: ${user.address.city}`).appendTo(card);

                $('#users').append(card);
            }
        },

        error: function () {
            $('#users').text('Ошибка загрузки');
        }
    });
});


$('#course-toggle-btn').click(function () {

    $('#course-info').toggle();

});