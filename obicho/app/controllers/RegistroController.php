<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class RegistroController
{
    public function index()
    {
        view('registrar', ['title' => 'Página de Registro']);
    }
    public function r($ref)
    {
        $_SESSION['ref'] = filter_var($ref, FILTER_SANITIZE_SPECIAL_CHARS);
        return redirect("../");
    }
    public function criar()
    {

        $pdo = Connection::getConnection();
        $usuario = $_POST['usuario'];
        $usuario = filter_var($usuario, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_HIGH);
        $usuario = filter_var($usuario, FILTER_SANITIZE_SPECIAL_CHARS);
        $nome = $_POST['nomecompleto'];
        $nome = filter_var($nome, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_HIGH);
        $nome = filter_var($nome, FILTER_SANITIZE_SPECIAL_CHARS);
        $telefone = $_POST['telefone'];
        $telefone = filter_var($telefone, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_HIGH);
        $telefone = filter_var($telefone, FILTER_SANITIZE_SPECIAL_CHARS);
        $cpf = $_POST['cpf'];
        $cpf = filter_var($cpf, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_HIGH);
        $cpf = filter_var($cpf, FILTER_SANITIZE_SPECIAL_CHARS);
        $email = $_POST['novoemail'];
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $email = filter_var($email, FILTER_SANITIZE_SPECIAL_CHARS);
        $senha = $_POST['novasenha'];
        $senha = password_hash($senha, PASSWORD_DEFAULT);
        $sql = $pdo->prepare("SELECT * FROM users WHERE usuario = ?");
        $sql->execute([$usuario]);

        if ($sql->rowCount() == 1) {
            $_SESSION['flashmsgr'] = array('type' => "red", 'text' => 'O usuário informado já possui cadastro!');
            return redirect("/?modal=auth&tab=registrar");
            exit;
        }
        $sql = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $sql->execute([$email]);
        if ($sql->rowCount() == 1) {

            $_SESSION['flashmsgr'] = array('type' => "red", 'text' => 'O email informado já possui cadastro!');
            return redirect("/?modal=auth&tab=registrar");
            exit;
        }

        $sql = $pdo->prepare("SELECT * FROM users WHERE cpf = ?");
        $sql->execute([$cpf]);
        if ($sql->rowCount() == 1) {

            $_SESSION['flashmsgr'] = array('type' => "red", 'text' => 'O CPF informado já possui cadastro!');
            return redirect("/?modal=auth&tab=registrar");
            exit;
        }
        $indicacao = $_POST['indicacao'];
        /*  if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response']))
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
   } */

        if ($usuario == "" || $usuario == null || $email == "" || $email == null || $nome == "" || $nome == null || $cpf == "" || $cpf == null || $telefone == "" || $telefone == null) {

            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Todos os campos são obrigatorios!');
            return redirect("/?modal=auth&tab=registrar");
        } else {
            if (!strpos($nome, " ")){

            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Você deve preencher o nome e sobrenome!');
            return redirect("/?modal=auth&tab=registrar");
            }
            if (isset($_SESSION['ref'])){
                if ($_POST['indicacao'] !== ""){
                    if ($_POST['indicacao'] !== $_SESSION['ref']){
                $ref = filter_var($_POST['indicacao'], FILTER_SANITIZE_SPECIAL_CHARS);
                    } else {

                $ref = filter_var($_SESSION['ref'], FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                } else {

                $ref = filter_var($_SESSION['ref'], FILTER_SANITIZE_SPECIAL_CHARS);
                }
            } else {
                $ref = "0";
            }
            
            $cref = random_strings(6);
            $sql = $pdo->prepare("SELECT * FROM users WHERE refcode = ?");
            $sql->execute([$cref]);
            while ($sql->rowCount() == 1) {
                $cref = random_strings(10);
            }
            $data = strtotime("now");
            $stmt = $pdo->prepare("INSERT INTO users (usuario, email, password, nome, cpf, telefone, refcode, ref) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute(array($usuario, $email, $senha, $nome, $cpf, $telefone, $cref, $ref));
            if ($stmt) {
                $_SESSION['flashmsgr'] = array('type' => "green", 'text' => 'Usuario cadastrado com sucesso efetue o login!');
                return redirect("/?modal=auth&tab=registrar");
            } else {
                $_SESSION['flashmsgr'] = array('type' => "red", 'text' => 'Não foi possivel efetuar o cadastro aconteceu um erro!');
                return redirect("/?modal=auth&tab=registrar");
            }
        }
    }
}
