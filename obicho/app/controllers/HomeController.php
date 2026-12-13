<?php
namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\database\Connection;

class HomeController
{
    public function index()
    {
        view('home', ['title' => 'Página de Login']);
    }
public function imagens(){
	for ($i = 1; $i <= 25; $i++) {
    $imageUrl = "https://bichomania.bet/assets/images/animals/img-bicho-$i.jpg";
    $imageContent = file_get_contents($imageUrl);

    if ($imageContent !== false) {
        // Salvar a imagem localmente
        $localPath = "C:/xampp/htdocs/public_html/assets/imagens/animals/img-bicho-$i.jpg";
        file_put_contents($localPath, $imageContent);
        echo "Imagem $i baixada com sucesso.\n";
    } else {
        echo "Falha ao baixar a imagem $i.\n";
    }
}
}
}
