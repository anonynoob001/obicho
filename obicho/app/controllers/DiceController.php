<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class DiceController
{
    public function index()
    {
        Auth::check("auth");
        

        view('dados_home', ['title' => 'Página de Dados']);
    }

    public function apostar(){

        Auth::check("auth");
        $pdo = Connection::getConnection();
        $userid = $_SESSION['user']->id;
    $postData = file_get_contents("php://input");
    $postData = json_decode($postData, true);

        // Retrieve the value of 'valorAposta'numeros
        $valorApostado = floatval($postData['valorAposta']);
        $valorMulti = floatval($postData['valorAposta']) * $postData['numeros'];

        $creditos = $_SESSION['user']->credits;
        if ($creditos < $valorMulti){

            echo "semsaldo";
            exit;
        }
        if ($valorApostado < 1){

            echo "minimo";
            exit;
        }
        $conn = Connection::getConnection();
        // Verifica o lucro atual da casa
        $lucroAtual = obterLucroAtual($conn);

        // Calcula o valor máximo que a casa pode pagar ao jogador (18 vezes a aposta)
        $multiplicador =  generateRandomNumber();
        $valorMaximoCasaPodePagar = $valorApostado * $multiplicador;

        // Simula a chance de o jogador perder mesmo quando a casa está no lucro
        $chanceJogadorPerder = 0.7; // Ajuste conforme necessário
        $resultadoUsuario = (rand(0, 70) < 5) ? 'ganhou' : 'perdeu';
        
        // Verifica se a casa pode pagar o prêmio ao jogador
        if ($resultadoUsuario == 'ganhou' && $lucroAtual >= ($valorMaximoCasaPodePagar + 200)) {

            $resultadoCasa = 'perdeu';

            // Diminui o lucro da casa quando o jogador ganha
            $lucroAtual -= $valorMaximoCasaPodePagar;

            $creditos = $valorApostado * ($multiplicador + 1);
            $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ? WHERE `users`.`id` = ?;");
            $sql->execute(array($creditos, $userid));
            $_SESSION['user']->credits = $_SESSION['user']->credits + $creditos;
        } else {
            // A casa sempre ganha se estiver no lucro ou se o jogador perder
            $resultadoCasa = 'ganhou';        	$resultadoUsuario = "perdeu";

            // Atualiza o lucro da casa quando a casa ganha
            $lucroAtual += $valorMulti;

            
            $sql = $pdo->prepare("UPDATE `users` set `credits` = credits - ? WHERE `users`.`id` = ?;");
            $sql->execute(array($valorMulti, $userid));
            $_SESSION['user']->credits = $_SESSION['user']->credits - $valorMulti;
        }

        // Insere os resultados no banco de dados usando prepared statement
        $stmt = $conn->prepare("INSERT INTO jogos (jogo, valor_apostado, resultado_usuario, resultado_casa) VALUES ('dados', ?, ?, ?)");
        $stmt->bindParam(1, $valorApostado, \PDO::PARAM_STR);
        $stmt->bindParam(2, $resultadoUsuario, \PDO::PARAM_STR);
        $stmt->bindParam(3, $resultadoCasa, \PDO::PARAM_STR);

        if ($stmt->execute()) {
            if ($resultadoUsuario == "perdeu"){
                echo "0";
            } else {
                echo "$multiplicador";
            }
        } else {
            $array = array('erro' => "Erro ao executar o jogo: " . $stmt->errorInfo()[2]);
            echo json_encode($array);
        }
    

    // Função para obter o lucro atual da casa
   
    }

}