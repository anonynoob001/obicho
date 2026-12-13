<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class PoliticaController
{
    public function index()
    {
        

        view('politica_home', ['title' => 'Página de Politica de Privacidade']);
    }

}