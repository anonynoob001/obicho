<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class TermosController
{
    public function index()
    {
        

        view('termos_home', ['title' => 'Página de Termos']);
    }

}