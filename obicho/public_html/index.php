<?php

use app\framework\database\Connection;
session_start();
set_time_limit(0);
setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
//https://t.me/networksistemas
require '../vendor/autoload.php';
require './bootstrap.php';