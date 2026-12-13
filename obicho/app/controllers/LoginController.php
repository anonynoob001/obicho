<?php

namespace app\controllers;

use app\framework\database\Connection;

class LoginController
{
    public function index()
    {
        return redirect('/');
    }

    public function store()
    {
        $email = strip_tags($_POST['email']);
        $password = strip_tags($_POST['password']);
        $usuario = filter_var($email, FILTER_SANITIZE_EMAIL);
        $password = filter_var($password, FILTER_SANITIZE_SPECIAL_CHARS);
        if (empty($usuario) || empty($password)) {
            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Usuário ou senha incorretos!');
            return redirect("/");
            die();
        }
        /* if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response']))
  {
        $secret = '6LfphHojAAAAAI0iozKh4asEn5lCcg4RcKItSZUd';
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);
        $responseData = json_decode($verifyResponse);
        if($responseData->success)
        {
        }
        else
        {
            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Captcha incorreto verifique e tente novamente');
            return redirect("/");
        }
   } else {

            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Captcha incorreto verifique e tente novamente');
            return redirect("/");
   }*/
        $connect = Connection::getConnection();
        $prepare = $connect->prepare("select * from users where email = :email or cpf = :cpf");
        $prepare->execute([
            'email' => $email,
            'cpf' => $email
        ]);

        $userFound = $prepare->fetchObject();

        if (!$userFound) {
            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Credenciais invalidas verifique e tente novamente!');
            return redirect("/?modal=auth&tab=entrar");
        }
        if ($userFound->bloqueado == 1 || $userFound->bloqueado == "1") {

            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Usuário bloqueado, Por favor contate o suporte!');
            return redirect("/?modal=auth&tab=entrar");
        }
        if (!password_verify($password, $userFound->password)) {
            $senha = md5(sha1($password));
            if ($senha !== $userFound->password) {
                $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Credenciais invalidas verifique e tente novamente!');
                return redirect("/?modal=auth&tab=entrar");
            }
        }
        if ($userFound->is_admin == 1) {
            $_SESSION['adm'] = true;
        }
        $dt = date("d-m-Y", strtotime("now"));
        $prepare = $connect->prepare("INSERT INTO `acessos` (`id`, `usuario`, `data`) VALUES (NULL, :usuario, :dt)");
        $prepare->execute([
            'usuario' => $userFound->usuario,
            'dt' => $dt
        ]);
        $_SESSION['logged'] = true;
        if ($userFound->msg !== "") {
            $_SESSION['usermsg'] = json_decode($userFound->msg);

            $sql = $connect->prepare("UPDATE `users` set `msg` = '' WHERE `users`.`id` = ?;");
            $resultado = $sql->execute([$userFound->id]);
        }
        $_SESSION['user'] = $userFound;
        if ($userFound->lastchave !== "0" && $userFound->lastchave !== 0) {
            return   PixController::consultarchave();
        } else {
            if ($userFound->is_admin == 1 || $userFound->is_admin == "1") {

                return redirect('/admin');
            } else {
                return redirect('/dashboard');
            }
        }
    }

    public function destroy()
    {
        session_destroy();

        return redirect('/');
    }
}
