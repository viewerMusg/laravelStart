<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Главная страница через контроллер
Route::get('/', [PageController::class, 'home'])
    ->name('home');

// Приветствие через контроллер
Route::get('/hello/{name?}', [PageController::class, 'hello'])
    ->name('hello');

// Страница пользователя через контроллер
Route::get('/user/{id}', [PageController::class, 'show'])
    ->whereNumber('id');

// Страница о проекте
Route::get('/about', function () {
    return 'Страница о нашем проекте';
});

// Статья и комментарий
Route::get('/posts/{post}/comments/{comment}', function ($post, $comment) {
    return 'Статья №' . $post . ', комментарий №' . $comment;
});

// Просмотр статьи
Route::get('/posts/{id}', function ($id) {
    return 'Просмотр статьи №' . $id;
})->name('posts.show');