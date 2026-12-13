<?php

use Bramus\Router\Router;

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__FILE__, 2));
$dotenv->load();

$router = new Router();

$router->setNamespace('\app\controllers');

// GET REQUEST
$router->get('/', 'HomeController@index');
$router->get('/login', 'HomeController@index');
$router->get('/binchk/(\w+)', 'ConsultaController@bin');

// APIS BIXO
$router->get('/api/game/gameslottery/(.*)/(\w+)/(\w+)', 'DashboardController@games');
$router->get('/api/game/betslottery/(.*)/(\w+)', 'DashboardController@betsloterry');
$router->get('/api/game/results/(.*)/(\w+)', 'DashboardController@results');
$router->get('/api/game/lotteries/(.*)', 'DashboardController@lotteries');
$router->get('/api/game/bet/(\w+)', 'DashboardController@game');
$router->get('/api/game/modality/(\w+)', 'DashboardController@modality');
$router->get('/api/game/modalities', 'DashboardController@modalitys');
$router->get('/api/game/groupslottery', 'DashboardController@groupslottery');
$router->get('/api/game/check', 'DashboardController@checkGames');
$router->get('/api/getBalance', 'DashboardController@getBalance');
$router->get('/api/game/checkResultado', 'DashboardController@checkResultado');
$router->post('/api/game/create', 'DashboardController@create');
$router->post('/api/roleta/apostar', 'RoletaController@apostar');
$router->post('/api/dados/apostar', 'DiceController@apostar');


// API PIX

$router->get('/pix/consultar', 'PixController@consultar');
$router->get('/pix/check', 'PixController@check');
$router->get('/loop', 'DashboardController@loop');
$router->get('/api/historico/(\w+)/(\d+)', 'PixController@historico');
$router->get('/concluir/saque/(\d+)', 'PixController@concluirsaque');
$router->get('/negar/saque/(\d+)', 'PixController@negarsaque');
$router->post('/api/pix/gerar', 'PixController@personalizado');
$router->get('/api/pix/teste', 'PixController@teste');
$router->post('/api/pix/retirar', 'PixController@retirar');

// OUTRAS ROTAS GET
$router->get('/admin', 'AdminController@index');
$router->get('/termos', 'TermosController@index');
$router->get('/politica', 'PoliticaController@index');
$router->get('/historico', 'AdminController@historico');
$router->get('/resultados', 'ResultadosController@index');
$router->get('/comojogar', 'ComojogarController@index');
$router->get('/recargas', 'AdminController@recargas');
$router->get('/retiradas', 'AdminController@retiradas');
$router->get('/dashboard', 'DashboardController@index');
$router->get('/apostas', 'ApostasController@index');
$router->get('/roleta', 'RoletaController@index');
$router->get('/dados', 'DiceController@index');
$router->get('/cotacoes', 'CotacoesController@index');
$router->get('/sonhos', 'SonhosController@index');
$router->get('/jogar', 'JogarController@index');
$router->get('/registrar', 'RegistroController@index');
$router->get('/verificar', 'TwofactoryController@index');
$router->get('/logout', 'LoginController@destroy');
$router->get('/excluir/(\w+)/(\d+)', 'ExcluirController@excluir');
$router->get('/excluirtodos', 'ExcluirController@excluirtodos');
$router->get('/excluir/lixeira', 'ExcluirController@excluirlixeira');
$router->get('/imagens', 'HomeController@imagens');
$router->get('/r/(\w+)', 'RegistroController@r');

// POST 
$router->post('/login', 'LoginController@store');
$router->post('/criar', 'RegistroController@criar');
$router->post('/enviarmsg', 'AdminController@enviarMsg');
$router->post('/verificar', 'TwofactoryController@verificar');
$router->post('/mudar/(\d+)', 'MudarController@mudar');
$router->post('/bloquear/usuario/(\d+)', 'MudarController@bloquear');  
$router->get('/cancelar/jogo/(\d+)', 'DashboardController@cancelarjogo');  
$router->get('/check/aposta/(\d+)', 'DashboardController@checkAposta'); 
$router->post('/configurarlara', 'MudarController@atualizarlara');           


$router->run();
