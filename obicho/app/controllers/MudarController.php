<?php
namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\database\Connection;

class MudarController
{
    public function mudar($id)
    {
        Auth::check("auth");
        Auth::check("admin");
        Auth::check("google");
        $u = "user" . $id;
        $e = "email" . $id;
        $c =  "creditos" . $id;
        $cc =  "cargo" . $id;
        $user = $_POST[$u];
        $email = $_POST[$e];
        $creditos = $_POST[$c];
        $cargo = $_POST[$cc];
        if ($cargo == "Membro"){
            $cargo = 0;
        } else if ($cargo == "Admin") {
            $cargo = 1;
        }
        $pdo = Connection::getConnection();
        $sql = $pdo->prepare("UPDATE `users` SET `usuario` = ?, `credits` = ?, `is_admin` = ?, `email` = ? WHERE `users`.`id` = ?");
        $sql->execute(array($user, $creditos, $cargo, $email, $id));
	
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => "Usuario alterado com sucesso!");
        redirect("/admin");
    }
    public function bloquear($id)
    {
        Auth::check("auth");
        $pdo = Connection::getConnection();
        $sql = $pdo->prepare("UPDATE `users` SET `bloqueado` = ? WHERE `users`.`id` = ?");
        $sql->execute(array(1, $id));
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => "Usuário bloqueado com sucesso!");
        redirect("/admin");
    }

    public function antiblock()
    {
        Auth::check("auth");
        $antiblock = $_POST['antiblock'];
        $pdo = Connection::getConnection();
        $sql = $pdo->prepare("UPDATE `users` SET `anti_block` = ? WHERE `users`.`id` = ?");
        $sql->execute(array($antiblock, $_SESSION['user']->id));
        $_SESSION['user']->anti_block = $antiblock;
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => "Status do antiblock alterado com sucesso!");
        redirect("/dashboard");
    }
    public function valores()
    {
        Auth::check("auth");
        Auth::check("admin");
        Auth::check("google");


        $pdo = Connection::getConnection();
        foreach($_POST as $key => $value) {
            $prepare = $pdo->prepare("select * from precos where vid = :vid");
            $prepare->execute([
                'vid' => $_SESSION['user']->id
            ]);
    
            $userFound = $prepare->fetchObject();
            if (isset($userFound->classic)){
            $sql = $pdo->prepare("UPDATE `precos` SET `$key` = ? WHERE `precos`.`vid` = ?");
            $sql->execute(array($value, $_SESSION['user']->id));
            $sql = $pdo->prepare("UPDATE `mixs` SET `preco` = ? WHERE `mixs`.`vid` = ? and `mixs`.`bin` like '%$key%'");
            $sql->execute(array($value, $_SESSION['user']->id));
            } else {
                
            $sql = $pdo->prepare("INSERT INTO `precos` (`id`, `vid`, `classic`, `standard`, `gold`, `platinum`, `business`, `infinite`, `black`, `prepaid`, `nubank`, `amex`, `elo`, `corporate`, `hipercard`) VALUES (NULL, ?, '20', '20', '20', '20', '20', '20', '20', '20', '20', '20', '20', '20', '20');");
            $sql->execute([$_SESSION['user']->id]);
            
            $sql = $pdo->prepare("UPDATE `mixs` SET `preco` = ? WHERE `mixs`.`vid` = ? and `mixs`.`bin` like '%$key%'");
            $sql->execute(array($value, $_SESSION['user']->id));
            $sql = $pdo->prepare("UPDATE `precos` SET `$key` = ? WHERE `precos`.`vid` = ?");
            $sql->execute(array($value, $_SESSION['user']->id));
            }
          }
          
        $_SESSION['flashmsg'] = array('type' => "green", 'text' => "Valores alterados com sucesso!");
        redirect("/admin");
    }

     public function atualizarlara()
    {
        Auth::check("auth");
        Auth::check("admin");
        Auth::check("google");
        
        $pdo = Connection::getConnection();
        $appusr = $_POST['appusr'];
        $assastoken = $_POST['assastoken'];
        $mp = filter_input(INPUT_POST, "mp", FILTER_SANITIZE_SPECIAL_CHARS);
        $assas = filter_input(INPUT_POST, "assas", FILTER_SANITIZE_SPECIAL_CHARS);
        $lara = "";
        if ($mp == "on") {
            $lara = "MP";
            $mp = 1;
        } else {
            $mp = 0;
        }
        if ($assas == "on") {
            $lara = "ASSAS";
            $assas = 1;
        } else {
            $assas = 0;
        }

        if ($mp == 0 && $assas == 0){
            
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Configuração não efetuada você não selecionou nenhuma lara!');
            
        return redirect("/admin");
        }
        
        
        if ($mp == 1 && $assas == 1){
            
            $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Configuração não efetuada você deve selecionar apenas uma lara!');
                
            return redirect("/admin");
            }
            
        setEnv("APP_USR", $appusr);
        setEnv("ASSAS_TOKEN", $assastoken);
        setEnv("API_PIX", $lara);
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Configuração atualiza com sucesso!');
            
        return redirect("/admin");
    }
}
