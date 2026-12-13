<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class ResultadosController
{
    public function index()
    {
        Auth::check("auth");
        

        view('resultados_home', ['title' => 'Página de Resultados']);
    }

}