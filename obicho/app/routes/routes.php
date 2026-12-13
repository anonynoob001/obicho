<?php

return [
    'get' =>[
        '/' => 'HomeController@index',
        '/login' => 'LoginController@index',
        '/dashboard' => 'DashBoardController@index:auth',
        '/bb' => 'BbController@index:auth',
        '/mixs' => 'MixsController@index:auth',
        '/pacotes' => 'PacotesController@index:auth',
        '/recarregar' => 'RecarregarController@index:auth',
        '/dashboard/contas' => 'ContasController@index:auth',
        '/comprar/{produto}/{id}' => 'ComprarController@comprar:auth',
        '/logout' => 'LoginController@destroy',
    ],
    'post' =>[
        '/login' => 'LoginController@store',
    ]
];
