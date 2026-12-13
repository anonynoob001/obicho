<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class CotacoesController
{
    public function index()
    {
        Auth::check("auth");
        

        view('cotacoes_home', ['title' => 'Página de Cotações']);
    }

}