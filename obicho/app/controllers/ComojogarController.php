<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class ComojogarController
{
    public function index()
    {
        Auth::check("auth");
        

        view('comojogar_home', ['title' => 'Página de Como jogar']);
    }

}