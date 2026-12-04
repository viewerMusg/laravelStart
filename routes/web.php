
<?php

use Illuminate\Support\Facades\Route;

// 1. Главная страница
Route::get('/', function () {
    return 'Главная страница';
})->name('home');

// 2. Страница о проекте
Route::get('/about', function () {
    return 'Страница о нашем проекте';
});

// 3. Страница пользователя с параметром ID
Route::get('/user/{id}', function ($id) {
    return 'Страница пользователя №' . $id;
});

// 4. Приветствие с необязательным именем
Route::get('/hello/{name?}', function ($name = 'Гость') {
    return 'Привет, ' . $name . '!';
})->name('hello');

// 5. Статья и комментарий с двумя параметрами
Route::get('/posts/{post}/comments/{comment}', function ($post, $comment) {
    return 'Статья №' . $post . ', комментарий №' . $comment;
});

// 6. Просмотр статьи с параметром ID
Route::get('/posts/{id}', function ($id) {
    return 'Просмотр статьи №' . $id;
})->name('posts.show');
