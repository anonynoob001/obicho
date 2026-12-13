<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class DashboardController
{
    public function index()
    {
        Auth::check("auth");

        view('dashboard_home', ['title' => 'Página Inicial']);
    }
    public function getBalance()
    {
        Auth::check("auth");
        $balance = $_SESSION['user']->credits;
        echo '{"balance":' . $balance . '}';
    }

    public function loop()
    {

        view('loop_home', ['title' => 'Página Inicial']);
    }
    public function modality($id)
    {
        echo getModalidadeById($id);
    }
    public function modalitys()
    {

        echo '[{"campo_modalidade_ident":1,"campo_modalidade_descricao":"Grupo","campo_modalidade_sigla":"G","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":2,"campo_modalidade_descricao":"Milhar","campo_modalidade_sigla":"M","campo_modalidade_texto":"","campo_modalidade_probabilidade":"0"},{"campo_modalidade_ident":6,"campo_modalidade_descricao":"Centena","campo_modalidade_sigla":"C","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":8,"campo_modalidade_descricao":"Dezena","campo_modalidade_sigla":"DZ","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":3,"campo_modalidade_descricao":"Milhar Centena","campo_modalidade_sigla":"MC","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":12,"campo_modalidade_descricao":"Duque de Dezena","campo_modalidade_sigla":"DDZ","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":15,"campo_modalidade_descricao":"Dupla de Grupo","campo_modalidade_sigla":"DG","campo_modalidade_texto":"","campo_modalidade_probabilidade":""}
        ,{"campo_modalidade_ident":11,"campo_modalidade_descricao":"Terno de Dezena","campo_modalidade_sigla":"TDZ","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":13,"campo_modalidade_descricao":"Terno de Grupo","campo_modalidade_sigla":"TG","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":17,"campo_modalidade_descricao":"Passe","campo_modalidade_sigla":"PAS","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":18,"campo_modalidade_descricao":"Passe Vai e Vem","campo_modalidade_sigla":"PVV","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":22,"campo_modalidade_descricao":"Quadra de Grupo","campo_modalidade_sigla":"QG","campo_modalidade_texto":"","campo_modalidade_probabilidade":""},{"campo_modalidade_ident":19,"campo_modalidade_descricao":"Quina de Grupo","campo_modalidade_sigla":"QG5","campo_modalidade_texto":"","campo_modalidade_probabilidade":""}]';
    }
    public function lotteries($dt)
    {


        $json = '[{"campo_nome_grupo_loteria":"L- LotoPix","campo_loterias":[{"campo_loteria_ident":40,"campo_loteria_descricao":"PIX-01:00","campo_loteria_horario":"01:00:00","campo_loteria_sigla":"PIX01","campo_loteria_grupo":12},{"campo_loteria_ident":41,"campo_loteria_descricao":"PIX-02:00","campo_loteria_horario":"02:00:00","campo_loteria_sigla":"PIX02","campo_loteria_grupo":12},{"campo_loteria_ident":42,"campo_loteria_descricao":"PIX-03:00","campo_loteria_horario":"03:00:00","campo_loteria_sigla":"PIX03","campo_loteria_grupo":12},{"campo_loteria_ident":43,"campo_loteria_descricao":"PIX-04:00","campo_loteria_horario":"04:00:00","campo_loteria_sigla":"PIX04","campo_loteria_grupo":12},{"campo_loteria_ident":44,"campo_loteria_descricao":"PIX-05:00","campo_loteria_horario":"05:00:00","campo_loteria_sigla":"PIX05","campo_loteria_grupo":12},{"campo_loteria_ident":45,"campo_loteria_descricao":"PIX-06:00","campo_loteria_horario":"06:00:00","campo_loteria_sigla":"PIX06","campo_loteria_grupo":12},{"campo_loteria_ident":46,"campo_loteria_descricao":"PIX-07:00","campo_loteria_horario":"07:00:00","campo_loteria_sigla":"PIX07","campo_loteria_grupo":12},{"campo_loteria_ident":47,"campo_loteria_descricao":"PIX-08:00","campo_loteria_horario":"08:00:00","campo_loteria_sigla":"PIX08","campo_loteria_grupo":12},{"campo_loteria_ident":48,"campo_loteria_descricao":"PIX-09:00","campo_loteria_horario":"09:00:00","campo_loteria_sigla":"PIX09","campo_loteria_grupo":12},{"campo_loteria_ident":49,"campo_loteria_descricao":"PIX-10:00","campo_loteria_horario":"10:00:00","campo_loteria_sigla":"PIX10","campo_loteria_grupo":12},{"campo_loteria_ident":50,"campo_loteria_descricao":"PIX-11:00","campo_loteria_horario":"11:00:00","campo_loteria_sigla":"PIX11","campo_loteria_grupo":12},{"campo_loteria_ident":51,"campo_loteria_descricao":"PIX-12:00","campo_loteria_horario":"12:00:00","campo_loteria_sigla":"PIX12","campo_loteria_grupo":12},{"campo_loteria_ident":52,"campo_loteria_descricao":"PIX-13:00","campo_loteria_horario":"13:00:00","campo_loteria_sigla":"PIX13","campo_loteria_grupo":12},{"campo_loteria_ident":53,"campo_loteria_descricao":"PIX-14:00","campo_loteria_horario":"14:00:00","campo_loteria_sigla":"PIX14","campo_loteria_grupo":12},{"campo_loteria_ident":54,"campo_loteria_descricao":"PIX-15:00","campo_loteria_horario":"15:00:00","campo_loteria_sigla":"PIX15","campo_loteria_grupo":12},{"campo_loteria_ident":55,"campo_loteria_descricao":"PIX-16:00","campo_loteria_horario":"16:00:00","campo_loteria_sigla":"PIX16","campo_loteria_grupo":12},{"campo_loteria_ident":56,"campo_loteria_descricao":"PIX-17:00","campo_loteria_horario":"17:00:00","campo_loteria_sigla":"PIX17","campo_loteria_grupo":12},{"campo_loteria_ident":57,"campo_loteria_descricao":"PIX-18:00","campo_loteria_horario":"18:00:00","campo_loteria_sigla":"PIX18","campo_loteria_grupo":12},{"campo_loteria_ident":58,"campo_loteria_descricao":"PIX-19:00","campo_loteria_horario":"19:00:00","campo_loteria_sigla":"PIX19","campo_loteria_grupo":12},{"campo_loteria_ident":59,"campo_loteria_descricao":"PIX-20:00","campo_loteria_horario":"20:00:00","campo_loteria_sigla":"PIX20","campo_loteria_grupo":12},{"campo_loteria_ident":60,"campo_loteria_descricao":"PIX-21:00","campo_loteria_horario":"21:00:00","campo_loteria_sigla":"PIX21","campo_loteria_grupo":12},{"campo_loteria_ident":61,"campo_loteria_descricao":"PIX-22:00","campo_loteria_horario":"22:00:00","campo_loteria_sigla":"PIX22","campo_loteria_grupo":12},{"campo_loteria_ident":62,"campo_loteria_descricao":"PIX-23:00","campo_loteria_horario":"23:00:00","campo_loteria_sigla":"PIX23","campo_loteria_grupo":12},{"campo_loteria_ident":65,"campo_loteria_descricao":"PIX-23:50","campo_loteria_horario":"23:50:00","campo_loteria_sigla":"PIX00","campo_loteria_grupo":12}]},{"campo_nome_grupo_loteria":"L-Rio de Janeiro","campo_loterias":[{"campo_loteria_ident":6,"campo_loteria_descricao":"PTM-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"RJ11","campo_loteria_grupo":2},{"campo_loteria_ident":3,"campo_loteria_descricao":"PT-14:00","campo_loteria_horario":"13:55:00","campo_loteria_sigla":"RJ14","campo_loteria_grupo":2},{"campo_loteria_ident":7,"campo_loteria_descricao":"PTV-16:00","campo_loteria_horario":"15:55:00","campo_loteria_sigla":"RJ16","campo_loteria_grupo":2},{"campo_loteria_ident":4,"campo_loteria_descricao":"PTN-18:00","campo_loteria_horario":"17:55:00","campo_loteria_sigla":"RJ18","campo_loteria_grupo":2},{"campo_loteria_ident":5,"campo_loteria_descricao":"CRJ-21:05","campo_loteria_horario":"21:00:00","campo_loteria_sigla":"RJ21","campo_loteria_grupo":2}]},{"campo_nome_grupo_loteria":"L-Goiás","campo_loterias":[{"campo_loteria_ident":106,"campo_loteria_descricao":"LK-07:20","campo_loteria_horario":"07:10:00","campo_loteria_sigla":"LK07","campo_loteria_grupo":4},{"campo_loteria_ident":107,"campo_loteria_descricao":"LK-09:20","campo_loteria_horario":"09:10:00","campo_loteria_sigla":"LK09","campo_loteria_grupo":4},{"campo_loteria_ident":13,"campo_loteria_descricao":"LK-11:20","campo_loteria_horario":"11:10:00","campo_loteria_sigla":"LK11","campo_loteria_grupo":4},{"campo_loteria_ident":14,"campo_loteria_descricao":"LK-14:20","campo_loteria_horario":"14:10:00","campo_loteria_sigla":"LK14","campo_loteria_grupo":4},{"campo_loteria_ident":15,"campo_loteria_descricao":"LK-16:20","campo_loteria_horario":"16:10:00","campo_loteria_sigla":"LK16","campo_loteria_grupo":4},{"campo_loteria_ident":16,"campo_loteria_descricao":"LK-18:20","campo_loteria_horario":"18:10:00","campo_loteria_sigla":"LK18","campo_loteria_grupo":4},{"campo_loteria_ident":17,"campo_loteria_descricao":"LK-21:20","campo_loteria_horario":"21:10:00","campo_loteria_sigla":"LK21","campo_loteria_grupo":4},{"campo_loteria_ident":108,"campo_loteria_descricao":"LK-23:20","campo_loteria_horario":"23:10:00","campo_loteria_sigla":"LK23","campo_loteria_grupo":4}]},{"campo_nome_grupo_loteria":"L-Nacional","campo_loterias":[{"campo_loteria_ident":66,"campo_loteria_descricao":"LN-02:00","campo_loteria_horario":"01:50:00","campo_loteria_sigla":"LN02","campo_loteria_grupo":5},{"campo_loteria_ident":27,"campo_loteria_descricao":"LN-08:00","campo_loteria_horario":"07:50:00","campo_loteria_sigla":"LN08","campo_loteria_grupo":5},{"campo_loteria_ident":18,"campo_loteria_descricao":"LN-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"LN10","campo_loteria_grupo":5},{"campo_loteria_ident":19,"campo_loteria_descricao":"LN-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"LN12","campo_loteria_grupo":5},{"campo_loteria_ident":20,"campo_loteria_descricao":"LN-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"LN15","campo_loteria_grupo":5},{"campo_loteria_ident":21,"campo_loteria_descricao":"LN-17:00","campo_loteria_horario":"16:50:00","campo_loteria_sigla":"LN17","campo_loteria_grupo":5},{"campo_loteria_ident":22,"campo_loteria_descricao":"LN-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"LN20","campo_loteria_grupo":5},{"campo_loteria_ident":23,"campo_loteria_descricao":"LN-23:00","campo_loteria_horario":"22:50:00","campo_loteria_sigla":"LN23","campo_loteria_grupo":5}]},{"campo_nome_grupo_loteria":"L-Bahia","campo_loterias":[{"campo_loteria_ident":68,"campo_loteria_descricao":"BA-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"BA10","campo_loteria_grupo":13},{"campo_loteria_ident":69,"campo_loteria_descricao":"BA-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"BA12","campo_loteria_grupo":13},{"campo_loteria_ident":70,"campo_loteria_descricao":"BA-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"BA15","campo_loteria_grupo":13},{"campo_loteria_ident":71,"campo_loteria_descricao":"BA-19:00","campo_loteria_horario":"18:50:00","campo_loteria_sigla":"BA19 ","campo_loteria_grupo":13},{"campo_loteria_ident":72,"campo_loteria_descricao":"BA-21:00","campo_loteria_horario":"20:50:00","campo_loteria_sigla":"BA21","campo_loteria_grupo":13}]},{"campo_nome_grupo_loteria":"L-Bahia Maluca","campo_loterias":[{"campo_loteria_ident":73,"campo_loteria_descricao":"MBA-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"MBA10","campo_loteria_grupo":14},{"campo_loteria_ident":74,"campo_loteria_descricao":"MBA-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"MBA12","campo_loteria_grupo":14},{"campo_loteria_ident":75,"campo_loteria_descricao":"MBA-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"MBA15","campo_loteria_grupo":14},{"campo_loteria_ident":76,"campo_loteria_descricao":"MBA-19:00","campo_loteria_horario":"18:50:00","campo_loteria_sigla":"MBA19 ","campo_loteria_grupo":14},{"campo_loteria_ident":77,"campo_loteria_descricao":"MBA-21:00","campo_loteria_horario":"20:50:00","campo_loteria_sigla":"MBA21","campo_loteria_grupo":14}]},{"campo_nome_grupo_loteria":"L-São Paulo","campo_loterias":[{"campo_loteria_ident":78,"campo_loteria_descricao":"SP-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"SP10","campo_loteria_grupo":6},{"campo_loteria_ident":79,"campo_loteria_descricao":"SP-13:00","campo_loteria_horario":"12:50:00","campo_loteria_sigla":"SP13","campo_loteria_grupo":6},{"campo_loteria_ident":80,"campo_loteria_descricao":"SP-15:20","campo_loteria_horario":"15:00:00","campo_loteria_sigla":"SP15","campo_loteria_grupo":6},{"campo_loteria_ident":109,"campo_loteria_descricao":"SP-17:20","campo_loteria_horario":"17:00:00","campo_loteria_sigla":"SP17","campo_loteria_grupo":6},{"campo_loteria_ident":85,"campo_loteria_descricao":"SP-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"SP20","campo_loteria_grupo":6}]},{"campo_nome_grupo_loteria":"L-ParaTodos - PB","campo_loterias":[{"campo_loteria_ident":110,"campo_loteria_descricao":"PB-09:45","campo_loteria_horario":"09:35:00","campo_loteria_sigla":"PB09","campo_loteria_grupo":15},{"campo_loteria_ident":115,"campo_loteria_descricao":"PB-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"PB20","campo_loteria_grupo":15}]},{"campo_nome_grupo_loteria":"L-Lotep - PB","campo_loterias":[{"campo_loteria_ident":111,"campo_loteria_descricao":"PB-10:45","campo_loteria_horario":"10:35:00","campo_loteria_sigla":"PB10","campo_loteria_grupo":7},{"campo_loteria_ident":112,"campo_loteria_descricao":"PB-12:45","campo_loteria_horario":"12:35:00","campo_loteria_sigla":"PB12","campo_loteria_grupo":7},{"campo_loteria_ident":113,"campo_loteria_descricao":"PB-15:45","campo_loteria_horario":"15:35:00","campo_loteria_sigla":"PB15","campo_loteria_grupo":7},{"campo_loteria_ident":114,"campo_loteria_descricao":"PB-18:00","campo_loteria_horario":"17:50:00","campo_loteria_sigla":"PB18","campo_loteria_grupo":7}]},{"campo_nome_grupo_loteria":"L-Minas Gerais","campo_loterias":[{"campo_loteria_ident":81,"campo_loteria_descricao":"UNI-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"MG11","campo_loteria_grupo":9},{"campo_loteria_ident":35,"campo_loteria_descricao":"ALV-12:00","campo_loteria_horario":"11:35:00","campo_loteria_sigla":"MG12","campo_loteria_grupo":9},{"campo_loteria_ident":36,"campo_loteria_descricao":"DIA-15:00","campo_loteria_horario":"14:35:00","campo_loteria_sigla":"MG15","campo_loteria_grupo":9},{"campo_loteria_ident":38,"campo_loteria_descricao":"NOITE-19:00","campo_loteria_horario":"18:35:00","campo_loteria_sigla":"MG19","campo_loteria_grupo":9}]},{"campo_nome_grupo_loteria":"L-RSul","campo_loterias":[{"campo_loteria_ident":116,"campo_loteria_descricao":"RS-14:00","campo_loteria_horario":"13:50:00","campo_loteria_sigla":"RS14","campo_loteria_grupo":10},{"campo_loteria_ident":117,"campo_loteria_descricao":"RS-18:00","campo_loteria_horario":"17:50:00","campo_loteria_sigla":"RS18","campo_loteria_grupo":10}]},{"campo_nome_grupo_loteria":"L-Lotece - CE","campo_loterias":[{"campo_loteria_ident":118,"campo_loteria_descricao":"CE-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"CE11","campo_loteria_grupo":11},{"campo_loteria_ident":119,"campo_loteria_descricao":"CE-14:00","campo_loteria_horario":"13:55:00","campo_loteria_sigla":"CE14","campo_loteria_grupo":11},{"campo_loteria_ident":120,"campo_loteria_descricao":"CE-19:00","campo_loteria_horario":"18:55:00","campo_loteria_sigla":"CE19","campo_loteria_grupo":11}]}]';

        if (date('Y-m-d', strtotime("now")) == $dt) {
            // Convertendo o JSON para array PHP
            $lotteries = json_decode($json, true);
            // Obtendo a data atual
            $currentTime = time();

            // Convertendo a data fornecida na URL para o formato Unix Timestamp
            $requestedTime = strtotime($dt);

            if (!$requestedTime) {
                echo "Data invalida";
            }

            // Filtrando os horários que já passaram para cada grupo de loterias
            $filteredLotteries = array_map(function ($grupo) use ($currentTime, $requestedTime) {
                $filteredLoterias = array_filter($grupo['campo_loterias'], function ($loteria) use ($currentTime, $requestedTime) {
                    $loteriaTime = strtotime($loteria['campo_loteria_horario']);

                    // Verificando se a loteria ocorre no mesmo dia e se o horário já passou
                    return date('Y-m-d', $loteriaTime) == date('Y-m-d', $requestedTime) && $loteriaTime > $currentTime;
                });

                return ['campo_nome_grupo_loteria' => $grupo['campo_nome_grupo_loteria'], 'campo_loterias' => array_values($filteredLoterias)];
            }, $lotteries);
            echo json_encode($filteredLotteries);
        } else {
            echo $json;
        }
    }

    public function create()
    {

        Auth::check("auth");
        $json_data = file_get_contents("php://input");
        $data = json_decode($json_data, true); // O segundo parâmetro converte em array associativo


        $pdo = Connection::getConnection();

        $user = $_SESSION['user'];
        $modalidadeid = $data[0]["campo_modalidade_ident"];
        $valortotal = 0;
        $jogos = [];
        $jogosqnt = 0;
        $dataHoraAtual = date('d/m/Y H:i:s');
        $dataC = date('Y-m-d H:i:s');
        foreach ($data[0]["campo_colocacoes"] as $colocacao) {
            $valor = $colocacao["campo_valor_total_jogo"];
            $cid = $colocacao["campo_colocacao_ident"];
            $valortotal = $valortotal + $valor;
        }
        if ($user->credits < $valortotal) {
            header('Content-Type: application/json');
            echo '{"message": "Saldo insuficiente. Não é possível concluir a aposta! Valor apostado: R$ ' . $valortotal . ',00 - Saldo Total: R$ ' . $user->credits . ',00","status": 422}';
            exit;
        }

        foreach ($data[0]["campo_loterias"] as $loteri) {
            $loteria = getLotteryById($loteri["campo_loteria_ident"]);
            $docorre = $loteri["campo_data_loteria"];
            $modalidade = json_decode(getModalidadeById($modalidadeid));
            $cotacao = $modalidade->campo_modalidade->campo_modalidade_cotacao;
            $palpites = $data[0]["campo_palpites"];
            $colocaon = "";
            foreach ($data[0]["campo_colocacoes"] as $colocacao) {

                $valor = $colocacao["campo_valor_total_jogo"] / count($data[0]["campo_loterias"]) / count($data[0]["campo_palpites"]);
                $cid = $colocacao["campo_colocacao_ident"];
                $divisor = 1;
                foreach ($modalidade->campo_colocacoes as $cc) {
                    if ($cc->campo_colocacao_ident == $cid) {
                        $colocaon = $cc->campo_colocacao_descricao;
                        $divisor = $cc->campo_colocacao_divisor;
                    }
                }

                $premio =  $cotacao / $divisor;
                foreach ($palpites as $palpite) {
                    $jgident = rand(11111111, 99999999);
                    array_push($jogos, array(
                        "campo_palpites" => $palpite,
                        "campo_modalidade_descricao" => $modalidade->campo_modalidade->campo_modalidade_descricao,
                        "campo_data_loteria" => $docorre,
                        "campo_loterias_descricao" => $loteria->campo_loteria_descricao,
                        "campo_colocacao" => $colocaon,
                        "campo_valor_por_jogo" => $valor,
                    ));

                    $stmt = $pdo->prepare("INSERT INTO `game_bet` (`id`, `campo_jogo_loteria_ident`, `campo_jogo_ident`, `campo_jogo_palpite`, `campo_jogo_valor_aposta`, `campo_jogo_nome_usuario`, `campo_jogo_modalidade`, `campo_jogo_colocacao`, `campo_jogo_colocacao_ident`, `campo_jogo_loteria`, `campo_jogo_cotacao`, `campo_jogo_possibilidade_de_premiacao`, `campo_jogo_combinacao`, `campo_jogo_data_criacao`, `campo_jogo_data_corre`, `campo_jogo_data`, `campo_loteria_horario`, `campo_jogo_status`, `campo_resposta_resultado`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?,?, ?, ?, ?, ?, ?, ?, '1', NULL);");
                    $stmt->execute(array($loteria->campo_loteria_ident, $jgident, $palpite, $valor, $user->usuario, $modalidade->campo_modalidade->campo_modalidade_sigla, $colocaon, $cid, $loteria->campo_loteria_descricao, $premio, ($premio * $valor), 1, $dataC, $docorre, $docorre, $loteria->campo_loteria_horario));
                    if ($modalidade->campo_modalidade->campo_modalidade_sigla == "G" && $valor >= 100) {
                        $stt = $pdo->prepare("INSERT INTO `perigos` (`id`, `modalidade`, `valor`, `jogoident`) VALUES (NULL, ?, ?, ?)");
                        $stt->execute(array($modalidade->campo_modalidade->campo_modalidade_descricao, $valor, $jgident));
                    } else if ($modalidade->campo_modalidade->campo_modalidade_sigla == "M" && $valor >= 10) {
                        $stt = $pdo->prepare("INSERT INTO `perigos` (`id`, `modalidade`, `valor`, `jogoident`) VALUES (NULL, ?, ?, ?)");
                        $stt->execute(array($modalidade->campo_modalidade->campo_modalidade_descricao, $valor, $jgident));
                    } else if ($modalidade->campo_modalidade->campo_modalidade_sigla == "D" && $valor >= 50) {
                        $stt = $pdo->prepare("INSERT INTO `perigos` (`id`, `modalidade`, `valor`, `jogoident`) VALUES (NULL, ?, ?, ?)");
                        $stt->execute(array($modalidade->campo_modalidade->campo_modalidade_descricao, $valor, $jgident));
                    } else if ($modalidade->campo_modalidade->campo_modalidade_sigla == "C" && $valor >= 50) {
                        $stt = $pdo->prepare("INSERT INTO `perigos` (`id`, `modalidade`, `valor`, `jogoident`) VALUES (NULL, ?, ?, ?s)");
                        $stt->execute(array($modalidade->campo_modalidade->campo_modalidade_descricao, $valor, $jgident));
                    }
                    $jogosqnt++;
                }
            }
        }
        $sql = $pdo->prepare("UPDATE `users` set `credits` = credits - ? WHERE `users`.`id` = ?;");
        $sql->execute(array($valortotal, $user->id));
        $_SESSION['user']->credits = $user->credits - $valortotal;
        $jogos = json_encode($jogos);
        echo '{
        "message": "Jogos realizados com sucesso!",
        "status": 201,
        "info": {       
            "campo_data_log_game": "' . $dataHoraAtual . '",
            "campo_nome_usuario": "' . $user->usuario . '",
            "campo_valor_total": ' . $valortotal . ',
            "campo_quantidade_jogos": ' . $jogosqnt . ',
            "campo_jogos": ' . $jogos . '
        }
    }';
    }


    public function checkResultado()
    {

        $estado = $_GET['estado'];
        $horas = $_GET['horas'];
        $html = file_get_contents('https://resultadojogobicho.com/' . $estado . '/hoje/' . $horas . '-horas'); // Substitua pela sua maneira de obter o HTML

        $dom = new \DOMDocument();
        @$dom->loadHTML($html); // Use "@" para suprimir os avisos de erros do DOMDocument

        $xpath = new \DOMXPath($dom);

        // Encontrando o div específico com a classe result-column
        $divResult = $xpath->query('//div[contains(@class, "result-column")]')->item(0);
        $adds = array();
        $resultArray = []; // Array para armazenar os valores
        if ($divResult) {
            // Encontrando todas as linhas dentro do div result-column
            $rows = $xpath->query('.//div[contains(@class, "rs-row")]', $divResult);

            foreach ($rows as $row) {
                if (isset($xpath->query('.//div[@class="rs-posicao"]/span', $row)->item(0)->nodeValue)) {
                    $position = $xpath->query('.//div[@class="rs-posicao"]/span', $row)->item(0)->nodeValue;
                    if (!in_array($position, $adds)) {
                        array_push($adds, $position);
                        $number = $xpath->query('.//div[@class="rs-numero"]/span', $row)->item(0)->nodeValue;
                        $group = $xpath->query('.//div[@class="rs-grupo"]/span', $row)->item(0)->nodeValue;
                        $animal = $xpath->query('.//div[@class="rs-animal"]', $row)->item(0)->nodeValue;

                        $resultArray[] = array($position, $number, $group, $animal);
                    }
                }
            }

            $resultados = selecionarPremios($resultArray, 8);
            print_r($resultados);
            if (verifica_dezena($resultados, "69")) {
                echo "Você ganhou na modalidade centena!";
                return;
            } else {
                echo "Você não ganhou na modalidade centena!";
            }
            echo "<br>";
        } else {
            echo "Div 'result-column' não encontrado.";
        }
    }

    public function groupslottery()
    {

        header('Content-Type: application/json; charset=utf-8');
        echo '[
        {
            "campo_grupo_loteria_ident": 12,
            "campo_nome_grupo_loteria": "L- LotoPix"
            },
            {
                "campo_grupo_loteria_ident": 2,
                "campo_nome_grupo_loteria": "L-Rio de Janeiro"
                },
                {
                    "campo_grupo_loteria_ident": 11,
                    "campo_nome_grupo_loteria": "L-Rio Maluca"
                    },
                    {
                        "campo_grupo_loteria_ident": 3,
                        "campo_nome_grupo_loteria": "L-Federal"
                        },
                        {
                            "campo_grupo_loteria_ident": 4,
                            "campo_nome_grupo_loteria": "L-Goiás"
                            },
                            {
                                "campo_grupo_loteria_ident": 5,
                                "campo_nome_grupo_loteria": "L-Nacional"
                                },
                                {
                                    "campo_grupo_loteria_ident": 13,
                                    "campo_nome_grupo_loteria": "L-Bahia"
                                    },
                                    {
                                        "campo_grupo_loteria_ident": 14,
                                        "campo_nome_grupo_loteria": "L-Bahia Maluca"
                                        },
                                        {
                                            "campo_grupo_loteria_ident": 6,
                                            "campo_nome_grupo_loteria": "L-São Paulo"
                                            },
                                            {
                                                "campo_grupo_loteria_ident": 15,
                                                "campo_nome_grupo_loteria": "L-ParaTodos - PB"
                                                },
                                                {
                                                    "campo_grupo_loteria_ident": 7,
                                                    "campo_nome_grupo_loteria": "L-Lotep - PB"
                                                    },
                                                    {
                                                        "campo_grupo_loteria_ident": 8,
                                                        "campo_nome_grupo_loteria": "L-Lotece - CE"
                                                        },
                                                        {
                                                            "campo_grupo_loteria_ident": 9,
                                                            "campo_nome_grupo_loteria": "L-Minas Gerais"
                                                            },
                                                            {
                                                                "campo_grupo_loteria_ident": 10,
                                                                "campo_nome_grupo_loteria": "L-RSul"
                                                            }
                                                        ]';
    }

    public function games($data, $horario, $campo_jogo_loteria_ident)
    {

        Auth::check("auth");
        try {
            $conn = Connection::getConnection();

            $sql = "SELECT *  FROM game_bet WHERE campo_jogo_nome_usuario = :usuario";
            $params = array();
            $params[':usuario'] = $_SESSION['user']->usuario;

            if ($campo_jogo_loteria_ident != 'todos') {
                $sql .= " AND campo_jogo_loteria_ident = :ident";
                $params[':ident'] = $campo_jogo_loteria_ident;
            }

            if (!empty($data) && $data != 'todos') {
                $sql .= " AND campo_jogo_data = :data";
                $params[':data'] = $data;
            }

            if (!empty($horario) && $horario != 'todos') {
                $sql .= " AND campo_loteria_horario = :horario";
                $params[':horario'] = $horario;
            }

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);

            $results = $stmt->fetchAll();
            $apostas = [];
            foreach ($results as $aposta) {
                $status = "Aguardando";
                if ($aposta->campo_jogo_status == 1) {
                    $status = "Aguardando";
                } else if ($aposta->campo_jogo_status == 2) {
                    $status = "Premiado";
                } else if ($aposta->campo_jogo_status == 3) {
                    $status = "Não Prêmiado";
                }
                $apostas[] = array(
                    "campo_valor_total_apostado" => $aposta->campo_jogo_valor_aposta,
                    "campo_loteria_descricao" => $aposta->campo_jogo_loteria,
                    "campo_loteria_status" => $status,
                    "campo_loteria_ident" => $aposta->campo_jogo_loteria_ident,
                    "campo_loteria_data" => $aposta->campo_jogo_data,
                    "campo_loteria_status_id" => $aposta->campo_jogo_status
                );
            }
            if ($results) {
                $dados = $apostas;

                $loterias = [];

                foreach ($dados as $item) {
                    $identificador = $item["campo_loteria_descricao"];

                    if (!isset($loterias[$identificador])) {
                        $loterias[$identificador] = [
                            "campo_valor_total_apostado" => 0,
                            "campo_loteria_descricao" => $item["campo_loteria_descricao"],
                            "campo_loteria_status" => $item["campo_loteria_status"],
                            "campo_loteria_ident" => $item["campo_loteria_ident"],
                            "campo_loteria_data" => $item["campo_loteria_data"],
                            "campo_loteria_status_id" => 0
                        ];
                    }
                    $loterias[$identificador]["campo_valor_total_apostado"] += floatval($item["campo_valor_total_apostado"]);
                }

                $resultado = array_values($loterias);

                echo json_encode($resultado, JSON_PRETTY_PRINT);
            } else {
                echo "[]";
            }
        } catch (\PDOException $e) {
            echo "Erro: " . $e->getMessage();
        }
    }
    public function betsloterry($data, $campo_jogo_loteria_ident)
    {

        Auth::check("auth");
        try {

            $conn = Connection::getConnection();

            $sql = "SELECT *  FROM game_bet WHERE campo_jogo_nome_usuario = :usuario";
            $params = array();
            $params[':usuario'] = $_SESSION['user']->usuario;

            if ($campo_jogo_loteria_ident != 'todos') {
                $sql .= " AND campo_jogo_loteria_ident = :ident";
                $params[':ident'] = $campo_jogo_loteria_ident;
            }

            if (!empty($data) && $data != 'todos') {
                $sql .= " AND campo_jogo_data = :data";
                $params[':data'] = $data;
            }

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);

            $results = $stmt->fetchAll();
            if ($results) {

                echo json_encode($results);
            } else {
                echo "[]";
            }
        } catch (\PDOException $e) {
            echo "Erro: " . $e->getMessage();
        }
    }
    public function game($game)
    {

        Auth::check("auth");
        try {

            $conn = Connection::getConnection();

            $sql = "SELECT *  FROM game_bet WHERE campo_jogo_ident = :jogo";
            $params = array();
            $params[':jogo'] = $game;


            $stmt = $conn->prepare($sql);
            $stmt->execute($params);

            $results = $stmt->fetchObject();
            $results = array("campo_resposta_game" => $results);
            if ($results) {
                echo json_encode($results);
            } else {
                echo "[]";
            }
        } catch (\PDOException $e) {
            echo "Erro: " . $e->getMessage();
        }
    }
    public function checkGames()
    {


        $conn = Connection::getConnection();

        $sql = "SELECT * FROM game_bet WHERE campo_jogo_status = 1 or campo_jogo_status = NULL";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        $results = $stmt->fetchAll();
        $datahj = date("Y-m-d");
        foreach ($results as $jogo) {
            echo "1<br>";
            if (passouHorario($jogo->campo_loteria_horario) || $datahj !== $jogo->campo_jogo_data) {

                $lt = obterGrupoPorIdentificador($jogo->campo_jogo_loteria_ident);
                if (check($jogo->campo_jogo_data, $jogo->campo_jogo_loteria_ident, $jogo->campo_jogo_loteria, $jogo->campo_jogo_palpite, $jogo->campo_jogo_modalidade, $jogo->campo_jogo_colocacao_ident)) {

                    $premio = $jogo->campo_jogo_possibilidade_de_premiacao;
                    $resultado = checkResult($jogo->campo_jogo_data, $lt, $jogo->campo_jogo_loteria);
                    $qr =  "UPDATE game_bet SET campo_jogo_status = '2', campo_resposta_resultado =  '" . json_encode($resultado) . "' where id = ?";
                    $stmt = $conn->prepare($qr);
                    $stmt->execute([$jogo->id]);

                    $sql = $conn->prepare("UPDATE `users` set `credits` = credits + ? WHERE `users`.`usuario` = ?;");
                    $sql->execute(array($premio, $jogo->campo_jogo_nome_usuario));
                    echo "$jogo->campo_jogo_nome_usuario : Ganhouuuu<br>";
                } else {
                    $resultado = checkResult($jogo->campo_jogo_data, $lt, $jogo->campo_jogo_loteria);
                    $qr =  "UPDATE game_bet SET campo_jogo_status = '3', campo_resposta_resultado =  '" . json_encode($resultado) . "' where id = ?";
                    $stmt = $conn->prepare($qr);
                    $stmt->execute([$jogo->id]);
                    echo "$jogo->campo_jogo_nome_usuario : perdeuu<br>";
                }
            }
        }
    }
    public function results($date, $loteria)
    {

        header('Content-Type: application/json; charset=utf-8');
        if ($loteria !== 8 && $loteria !== "8") {
            echo file_get_contents("https://bichomania.bet/api/game/results/$date/$loteria");
        } else {
            echo checkCE($date);
        }
    }
    public function cancelarjogo($id)
    {
        $pdo = Connection::getConnection();
        if (checkStatus($id)) {
            $aposta = getAposta($id);

            $valor = $aposta->campo_jogo_valor_aposta;
            $idu = $aposta->campo_jogo_nome_usuario;
            $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ?, `msg` = ? WHERE `users`.`usuario` = ?;");
            $msg = '{"titulo":"Você teve uma aposta cancelada", "msg":"Sua aposta no valor de R$ '.number_format($valor, 2, ",", ".").' o saldo foi estornado!"}';
            $resultado = $sql->execute(array($valor, $msg, $idu));
            excluiraposta($id);

            $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Aposta cancelada com sucesso!');
            return redirect("/admin");
        } else {

            $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Aposta já aconteceu você não pode cancelar!');
            return redirect("/admin");
        }
    }
    public function checkAposta($id){
        $aposta = getAposta($id);
        $resultado = "";
        if ($aposta->campo_jogo_status == 1){
            $resultado = "Aguardando resultado";
        } else if ($aposta->campo_jogo_status == 2){
            $resultado = "Ganhou";
        } else if ($aposta->campo_jogo_status == 3){
            $resultado = "Perdeu";
        }
        echo '<center><div class="flex-1 px-3">
<h6 class="mb-0 fw-semibold">Usuario: '.$aposta->campo_jogo_nome_usuario.' Modalidade - '.$aposta->campo_jogo_modalidade.'<br> LOTERIA: '.$aposta->campo_jogo_loteria.' Resultado : '.$resultado.'</h6><br>
<div class="text-success">Palpite: '.$aposta->campo_jogo_palpite.' - VALOR: R$ '.$aposta->campo_jogo_valor_aposta.'</div>
</div></center>';
    }
}
