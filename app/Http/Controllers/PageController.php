<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Главная страница
    public function home()
    {
        return '<h1>Главная страница</h1>';
    }

    // Приветствие с необязательным именем
    public function hello(string $name = 'гость')
    {
        return 'Привет, ' . $name . '!';
    }

    // Страница пользователя
    public function show(string $id)
    {
        return 'Страница пользователя №' . $id;
    }
}