<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class AdminController
{
    public function index()
    {

        Auth::check("auth");
        Auth::check("admin");
        Auth::check("google");
        $dataAtual = strtotime(date('Y-m-d 00:00:00'));
        $connection = Connection::getConnection();
        $pdo = $connection;
        $query = $connection->query("select * from users");
        $users =  $query->fetchAll();
        $query = $connection->query("select * from perigos");
        $perigos =  $query->fetchAll();
        $query = $connection->query("select * from game_bet");
        $jogodobicho =  $query->rowCount();
        $query = $connection->query("select * from acessos");
        $acessos =  $query->rowCount();
        
        $dt = date("d-m-Y", strtotime("now"));
        $query = $connection->prepare("select * from acessos where data = ?");
        $query->execute([$dt]);
        $acessosdiarios =  $query->rowCount();
        $query = $connection->query("select * from jogos where jogo = 'dados'");
        $dados =  $query->rowCount();
        $query = $connection->query("select * from jogos where jogo = 'roleta'");
        $roleta =  $query->rowCount();
        $query = $connection->query("select * from retiradas where status = 'Concluída'");
        $retiradasconcluidas =  $query->rowCount();
        $query = $connection->query("select * from retiradas where status = '0'");
        $retiradasaguardando =  $query->rowCount();
        $query = $connection->query("select * from retiradas where horario >= $dataAtual");
        $retiradasdiarias =  $query->rowCount();
        $query = $connection->query("select * from buys where status = 'Concluido'");
        $depositosconcluidos =  $query->rowCount();
        $query = $connection->query("select * from buys where status != 'Concluido'");
        $depositosaguardando =  $query->rowCount();
        $query = $connection->query("select * from buys where data >= $dataAtual");
        $depositosdiarios =  $query->rowCount();

        // Somar saldo users
        $query = "SELECT SUM(credits) AS valorTotal FROM users where is_admin = 0";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $saldoUsers = $resultado['valorTotal'];

        // Consulta valor jogado no dados
        $query = "SELECT SUM(valor_apostado) AS valorTotal FROM jogos where jogo = 'dados'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $dadosvalorJogado = $resultado['valorTotal'];

        // Consulta valor jogado no roleta
        $query = "SELECT SUM(valor_apostado) AS valorTotal FROM jogos where jogo = 'roleta'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $roletavalorJogado = $resultado['valorTotal'];

        // Consulta valor jogado no jogo do bicho
        $query = "SELECT SUM(campo_jogo_valor_aposta) AS valorTotal FROM game_bet";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $jogodobichovalorJogado = $resultado['valorTotal'];

        // Consulta valor depositos concluidos
        $query = "SELECT SUM(valor) AS valorTotal FROM buys where status = 'Concluido'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $depositosvalorTotalConcluido = $resultado['valorTotal'];

        // Consulta valor depositos pendentes
        $query = "SELECT SUM(valor) AS valorTotal FROM buys where status != 'Concluido'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $depositosvalorTotalAguardando = $resultado['valorTotal'];

        // valor total de depositos
        $query = "SELECT SUM(valor) AS valorTotal FROM buys";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $depositosvalorTotal = $resultado['valorTotal'];

        // Consulta valor depositos concluidos
        $query = "SELECT SUM(valor) AS valorTotal FROM retiradas where status = 'Concluída'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $retiradasvalorTotalConcluido = $resultado['valorTotal'];

        // Consulta valor depositos pendentes
        $query = "SELECT SUM(valor) AS valorTotal FROM retiradas where status = '0'";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $retiradasvalorTotalAguardando = $resultado['valorTotal'];

        // valor total de saques
        $query = "SELECT SUM(valor) AS valorTotal FROM retiradas";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $retiradasvalorTotal = $resultado['valorTotal'];

        // valor total Diario Depositos
        $sql = "SELECT SUM(valor) as soma_valor
                FROM buys
                WHERE data >= :dataAtual";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':dataAtual', $dataAtual, \PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $depositosvalorTotalDiario = $resultado['soma_valor'];

        // valor total Diario Retiradas
        $sql = "SELECT SUM(valor) as soma_valor
                FROM retiradas
                WHERE horario >= :dataAtual";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':dataAtual', $dataAtual, \PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
        $retiradasvalorTotalDiario = $resultado['soma_valor'];
        view('admin_home', ['title' => 'Página Admin', 'users' => $users, 'retiradasconcluidas' => $retiradasconcluidas, 'retiradasaguardando' => $retiradasaguardando, 'retiradasvalorTotal' => $retiradasvalorTotal, 'retiradasvalorTotalAguardando' => $retiradasvalorTotalAguardando, 'retiradasvalorTotalConcluido' => $retiradasvalorTotalConcluido, 'retiradasvalorTotalDiario' => $retiradasvalorTotalDiario, 'retiradasdiarias' => $retiradasdiarias, 'depositosconcluidos' => $depositosconcluidos, 'depositosaguardando' => $depositosaguardando, 'depositosvalorTotal' => $depositosvalorTotal, 'depositosvalorTotalAguardando' => $depositosvalorTotalAguardando, 'depositosvalorTotalConcluido' => $depositosvalorTotalConcluido, 'depositosvalorTotalDiario' => $depositosvalorTotalDiario, 'depositosdiarios' => $depositosdiarios, 'jogodobicho' => $jogodobicho, 'jogodobichovalorJogado' => $jogodobichovalorJogado, 'roleta' => $roleta, 'dados' => $dados, 'roletavalorJogado' => $roletavalorJogado, 'dadosvalorJogado' => $dadosvalorJogado, 'saldoUsers' => $saldoUsers, 'acessos' => $acessos, 'acessosdiarios' => $acessosdiarios, 'perigos' => $perigos ] );
    }
    public function historico()
    {

        Auth::check("auth");
        Auth::check("admin");
        Auth::check("google");
        $connection = Connection::getConnection();
        $query = $connection->query("select * from historico order by id DESC LIMIT 1000");
        $historicos = $query->fetchAll();
        $hist = "";
        foreach ($historicos as $historico) {
            $data = $historico->horario;
            $dataa = date("d/m H:i", $data);
            $hist = $hist . '<tr>
            <td>'.htmlentities($historico->id).'</td>
            <td>'.htmlentities($historico->acao).'</td>
            <td class="text-end">'.htmlentities($dataa).'</td>
            </tr>';
        }
        
        view('historico_home', ['title' => 'Página Admin', 'historico' => $hist]);
    }
    public function recargas()
    {

        Auth::check("auth");
        Auth::check("admin");
        Auth::check("google");
        $connection = Connection::getConnection();

        $query = $connection->query("select * from buys where status  = 'Pago' or status = 'Concluido' order by id DESC");
        $buys = $query->fetchAll();
        $buuys = "";
        foreach ($buys as $buy) {
            $up = getUser($buy->iduser);
            if (isset($up->usuario)){
            $data = $buy->data;
            $dataa = date("d/m H:i", $data);
            $preco = number_format($buy->preco, 2, '.', ',');
            $status = $buy->status;
            $buuys = $buuys . '<tr>
            <td>'.htmlentities($up->usuario).'</td>
            <td>PIX - '.htmlentities($buy->codcompra).'</td>
            <td>'.htmlentities($dataa).'</td>
            <td>R$ '.htmlentities($preco).'</td>
            <td>'.htmlentities($status).'</td>
            </tr>';
            }
        }
        view('recargasadm_home', ['title' => 'Página Admin', 'buys' => $buuys]);
    }
    public function retiradas()
    {

        Auth::check("auth");
        Auth::check("admin");
        Auth::check("google");
        $connection = Connection::getConnection();

        $query = $connection->query("select * from retiradas order by id DESC");
        $buys = $query->fetchAll();
        $buuys = "";
        foreach ($buys as $buy) {
            $up = getUser($buy->usuario);
            if (isset($up->usuario)){
            $data = $buy->horario;
            $dataa = date("d/m H:i", $data);
            $preco = number_format($buy->valor, 2, '.', ',');
            $status = $buy->status;
            if ($status == "Aguardando"){
                $btns = '
                <a onclick="concluir(' . $buy->id . ')" class="text-info"><i class="fa fa-check mr-1"></i></a>
                <a onclick="negar(' . $buy->id . ')" class="text-info"><i class="fa fa-close mr-1"></i></a>';
            } else {
                $btns = '<a class="text-info">Sem ações</a>';
            }
            $buuys = $buuys . '<tr>
            <td>PIX - #'.htmlentities($buy->id).'</td>
            <td>'.htmlentities($up->usuario).'</td>
            <td>'.htmlentities($buy->chave).'</td>
            <td>'.htmlentities($dataa).'</td>
            <td>R$ '.htmlentities($preco).'</td>
            <td>'.htmlentities($status).'</td>
            <td>'.$btns.'</td>
            </tr>';
            }
        }
        view('retiradas_home', ['title' => 'Página Admin', 'retiradas' => $buuys]);
    }

    public function enviarMsg(){
        Auth::check("auth");
        $titulo = $_POST['titulomsg'];
        $msg = $_POST['msg'];
        $type = $_POST['type'];
        $pdo = Connection::getConnection();
        $msgg = '{"titulo":"'.$titulo.'", "msg":"'.$msg.'", "type":"'.$type.'"}';
        $stmt = $pdo->prepare("UPDATE `users` SET `msg` = ?"); 
        $stmt->execute([$msgg]); 
        
        $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Você enviou uma mensagem para todos!');
        redirect("/admin");
    }
}
