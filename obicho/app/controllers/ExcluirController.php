<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class ExcluirController
{
    public function excluir($tipo, $id)
    {
        Auth::check("auth");
        switch ($tipo) {
            case 'usuario':
                return $this->excluirusuario($id);
                break;


            default:
                # code...
                break;
        }
    }

 
    
	public function excluirusuario($id)
    {
        Auth::check("auth");
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("DELETE FROM `users` WHERE id = ?"); 
        $stmt->execute([$id]); 
        
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Você excluiu um usuario de id '.$id.'!');
        redirect("/admin");
    }

    public function excluirpagamentos()
    {
        Auth::check("auth");
        $user = $_SESSION["user"];
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("DELETE FROM `pagamentos` WHERE `ref`= ? "); 
        $stmt->execute([$user->id]); 
        
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Pagamentos excluidos!');
        redirect("/dashboard");
    }
}
