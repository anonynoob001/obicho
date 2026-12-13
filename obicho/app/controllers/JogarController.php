<?php
namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\database\Connection;

class JogarController
{
    public function index()
    {
        Auth::check("auth");
        view('jogar_home', ['title' => 'Página do Jogo do Bicho']);
    }
}
