<?php

use app\framework\classes\Auth;
use app\framework\classes\Engine;
use app\framework\classes\Macros;
use app\framework\classes\Router;
use app\framework\database\Connection;

function path()
{
    return $_SERVER['REQUEST_URI'];
}
function generateRandomNumber() {
    $randomNumber = mt_rand() / mt_getrandmax(); // Gera um número aleatório entre 0 e 1

    if ($randomNumber < 0.4) {
        // 40% de chance de retornar 2
        return 2;
    } elseif ($randomNumber < 0.8) {
        // 40% de chance de retornar 3
        return 3;
    } elseif ($randomNumber < 0.9) {
        // 10% de chance de retornar 4
        return 4;
    } elseif ($randomNumber < 0.95) {
        // 5% de chance de retornar 5
        return 5;
    } else {
        // 5% de chance de retornar 6
        return 6;
    }
}
function calcularPorcentagem($x, $y) {
    if ($x == 0) {
        return ($y == 0) ? 100 : 0;
    }

    return ($y / $x) * 100;
}
function getPais($cc)
{
    return file_get_contents("https://conceptutils.net.br/country.php?lista=$cc");
}
 function obterLucroAtual($conn) {
        $sql = "SELECT SUM(CASE WHEN resultado_casa = 'ganhou' THEN valor_apostado ELSE -valor_apostado*18 END) AS lucro FROM jogos";
        $stmt = $conn->query($sql);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return ($row['lucro'] !== null) ? $row['lucro'] : 0;
    }
function getModalidadeById($id)
{
    $filename = dirname(__FILE__) . '\modalidade_' . $id . '.txt';

    // Verifica se o arquivo da modalidade existe
    if (file_exists($filename)) {
        // Lê o conteúdo do arquivo
        $modalidadeData = file_get_contents($filename);

        // Retorna os dados da modalidade
        return $modalidadeData;
    } else {
        return 'Modalidade não encontrada';
    }
}

function getLotteryById($id)
{
    $json = '[{"campo_nome_grupo_loteria":"L- LotoPix","campo_loterias":[{"campo_loteria_ident":40,"campo_loteria_descricao":"PIX-01:00","campo_loteria_horario":"01:00:00","campo_loteria_sigla":"PIX01","campo_loteria_grupo":12},{"campo_loteria_ident":41,"campo_loteria_descricao":"PIX-02:00","campo_loteria_horario":"02:00:00","campo_loteria_sigla":"PIX02","campo_loteria_grupo":12},{"campo_loteria_ident":42,"campo_loteria_descricao":"PIX-03:00","campo_loteria_horario":"03:00:00","campo_loteria_sigla":"PIX03","campo_loteria_grupo":12},{"campo_loteria_ident":43,"campo_loteria_descricao":"PIX-04:00","campo_loteria_horario":"04:00:00","campo_loteria_sigla":"PIX04","campo_loteria_grupo":12},{"campo_loteria_ident":44,"campo_loteria_descricao":"PIX-05:00","campo_loteria_horario":"05:00:00","campo_loteria_sigla":"PIX05","campo_loteria_grupo":12},{"campo_loteria_ident":45,"campo_loteria_descricao":"PIX-06:00","campo_loteria_horario":"06:00:00","campo_loteria_sigla":"PIX06","campo_loteria_grupo":12},{"campo_loteria_ident":46,"campo_loteria_descricao":"PIX-07:00","campo_loteria_horario":"07:00:00","campo_loteria_sigla":"PIX07","campo_loteria_grupo":12},{"campo_loteria_ident":47,"campo_loteria_descricao":"PIX-08:00","campo_loteria_horario":"08:00:00","campo_loteria_sigla":"PIX08","campo_loteria_grupo":12},{"campo_loteria_ident":48,"campo_loteria_descricao":"PIX-09:00","campo_loteria_horario":"09:00:00","campo_loteria_sigla":"PIX09","campo_loteria_grupo":12},{"campo_loteria_ident":49,"campo_loteria_descricao":"PIX-10:00","campo_loteria_horario":"10:00:00","campo_loteria_sigla":"PIX10","campo_loteria_grupo":12},{"campo_loteria_ident":50,"campo_loteria_descricao":"PIX-11:00","campo_loteria_horario":"11:00:00","campo_loteria_sigla":"PIX11","campo_loteria_grupo":12},{"campo_loteria_ident":51,"campo_loteria_descricao":"PIX-12:00","campo_loteria_horario":"12:00:00","campo_loteria_sigla":"PIX12","campo_loteria_grupo":12},{"campo_loteria_ident":52,"campo_loteria_descricao":"PIX-13:00","campo_loteria_horario":"13:00:00","campo_loteria_sigla":"PIX13","campo_loteria_grupo":12},{"campo_loteria_ident":53,"campo_loteria_descricao":"PIX-14:00","campo_loteria_horario":"14:00:00","campo_loteria_sigla":"PIX14","campo_loteria_grupo":12},{"campo_loteria_ident":54,"campo_loteria_descricao":"PIX-15:00","campo_loteria_horario":"15:00:00","campo_loteria_sigla":"PIX15","campo_loteria_grupo":12},{"campo_loteria_ident":55,"campo_loteria_descricao":"PIX-16:00","campo_loteria_horario":"16:00:00","campo_loteria_sigla":"PIX16","campo_loteria_grupo":12},{"campo_loteria_ident":56,"campo_loteria_descricao":"PIX-17:00","campo_loteria_horario":"17:00:00","campo_loteria_sigla":"PIX17","campo_loteria_grupo":12},{"campo_loteria_ident":57,"campo_loteria_descricao":"PIX-18:00","campo_loteria_horario":"18:00:00","campo_loteria_sigla":"PIX18","campo_loteria_grupo":12},{"campo_loteria_ident":58,"campo_loteria_descricao":"PIX-19:00","campo_loteria_horario":"19:00:00","campo_loteria_sigla":"PIX19","campo_loteria_grupo":12},{"campo_loteria_ident":59,"campo_loteria_descricao":"PIX-20:00","campo_loteria_horario":"20:00:00","campo_loteria_sigla":"PIX20","campo_loteria_grupo":12},{"campo_loteria_ident":60,"campo_loteria_descricao":"PIX-21:00","campo_loteria_horario":"21:00:00","campo_loteria_sigla":"PIX21","campo_loteria_grupo":12},{"campo_loteria_ident":61,"campo_loteria_descricao":"PIX-22:00","campo_loteria_horario":"22:00:00","campo_loteria_sigla":"PIX22","campo_loteria_grupo":12},{"campo_loteria_ident":62,"campo_loteria_descricao":"PIX-23:00","campo_loteria_horario":"23:00:00","campo_loteria_sigla":"PIX23","campo_loteria_grupo":12},{"campo_loteria_ident":65,"campo_loteria_descricao":"PIX-23:50","campo_loteria_horario":"23:50:00","campo_loteria_sigla":"PIX00","campo_loteria_grupo":12}]},{"campo_nome_grupo_loteria":"L-Rio de Janeiro","campo_loterias":[{"campo_loteria_ident":6,"campo_loteria_descricao":"PTM-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"RJ11","campo_loteria_grupo":2},{"campo_loteria_ident":3,"campo_loteria_descricao":"PT-14:00","campo_loteria_horario":"13:55:00","campo_loteria_sigla":"RJ14","campo_loteria_grupo":2},{"campo_loteria_ident":7,"campo_loteria_descricao":"PTV-16:00","campo_loteria_horario":"15:55:00","campo_loteria_sigla":"RJ16","campo_loteria_grupo":2},{"campo_loteria_ident":4,"campo_loteria_descricao":"PTN-18:00","campo_loteria_horario":"17:55:00","campo_loteria_sigla":"RJ18","campo_loteria_grupo":2},{"campo_loteria_ident":5,"campo_loteria_descricao":"CRJ-21:05","campo_loteria_horario":"21:00:00","campo_loteria_sigla":"RJ21","campo_loteria_grupo":2}]},{"campo_nome_grupo_loteria":"L-Goiás","campo_loterias":[{"campo_loteria_ident":106,"campo_loteria_descricao":"LK-07:20","campo_loteria_horario":"07:10:00","campo_loteria_sigla":"LK07","campo_loteria_grupo":4},{"campo_loteria_ident":107,"campo_loteria_descricao":"LK-09:20","campo_loteria_horario":"09:10:00","campo_loteria_sigla":"LK09","campo_loteria_grupo":4},{"campo_loteria_ident":13,"campo_loteria_descricao":"LK-11:20","campo_loteria_horario":"11:10:00","campo_loteria_sigla":"LK11","campo_loteria_grupo":4},{"campo_loteria_ident":14,"campo_loteria_descricao":"LK-14:20","campo_loteria_horario":"14:10:00","campo_loteria_sigla":"LK14","campo_loteria_grupo":4},{"campo_loteria_ident":15,"campo_loteria_descricao":"LK-16:20","campo_loteria_horario":"16:10:00","campo_loteria_sigla":"LK16","campo_loteria_grupo":4},{"campo_loteria_ident":16,"campo_loteria_descricao":"LK-18:20","campo_loteria_horario":"18:10:00","campo_loteria_sigla":"LK18","campo_loteria_grupo":4},{"campo_loteria_ident":17,"campo_loteria_descricao":"LK-21:20","campo_loteria_horario":"21:10:00","campo_loteria_sigla":"LK21","campo_loteria_grupo":4},{"campo_loteria_ident":108,"campo_loteria_descricao":"LK-23:20","campo_loteria_horario":"23:10:00","campo_loteria_sigla":"LK23","campo_loteria_grupo":4}]},{"campo_nome_grupo_loteria":"L-Nacional","campo_loterias":[{"campo_loteria_ident":66,"campo_loteria_descricao":"LN-02:00","campo_loteria_horario":"01:50:00","campo_loteria_sigla":"LN02","campo_loteria_grupo":5},{"campo_loteria_ident":27,"campo_loteria_descricao":"LN-08:00","campo_loteria_horario":"07:50:00","campo_loteria_sigla":"LN08","campo_loteria_grupo":5},{"campo_loteria_ident":18,"campo_loteria_descricao":"LN-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"LN10","campo_loteria_grupo":5},{"campo_loteria_ident":19,"campo_loteria_descricao":"LN-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"LN12","campo_loteria_grupo":5},{"campo_loteria_ident":20,"campo_loteria_descricao":"LN-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"LN15","campo_loteria_grupo":5},{"campo_loteria_ident":21,"campo_loteria_descricao":"LN-17:00","campo_loteria_horario":"16:50:00","campo_loteria_sigla":"LN17","campo_loteria_grupo":5},{"campo_loteria_ident":22,"campo_loteria_descricao":"LN-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"LN20","campo_loteria_grupo":5},{"campo_loteria_ident":23,"campo_loteria_descricao":"LN-23:00","campo_loteria_horario":"22:50:00","campo_loteria_sigla":"LN23","campo_loteria_grupo":5}]},{"campo_nome_grupo_loteria":"L-Bahia","campo_loterias":[{"campo_loteria_ident":68,"campo_loteria_descricao":"BA-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"BA10","campo_loteria_grupo":13},{"campo_loteria_ident":69,"campo_loteria_descricao":"BA-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"BA12","campo_loteria_grupo":13},{"campo_loteria_ident":70,"campo_loteria_descricao":"BA-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"BA15","campo_loteria_grupo":13},{"campo_loteria_ident":71,"campo_loteria_descricao":"BA-19:00","campo_loteria_horario":"18:50:00","campo_loteria_sigla":"BA19 ","campo_loteria_grupo":13},{"campo_loteria_ident":72,"campo_loteria_descricao":"BA-21:00","campo_loteria_horario":"20:50:00","campo_loteria_sigla":"BA21","campo_loteria_grupo":13}]},{"campo_nome_grupo_loteria":"L-Bahia Maluca","campo_loterias":[{"campo_loteria_ident":73,"campo_loteria_descricao":"MBA-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"MBA10","campo_loteria_grupo":14},{"campo_loteria_ident":74,"campo_loteria_descricao":"MBA-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"MBA12","campo_loteria_grupo":14},{"campo_loteria_ident":75,"campo_loteria_descricao":"MBA-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"MBA15","campo_loteria_grupo":14},{"campo_loteria_ident":76,"campo_loteria_descricao":"MBA-19:00","campo_loteria_horario":"18:50:00","campo_loteria_sigla":"MBA19 ","campo_loteria_grupo":14},{"campo_loteria_ident":77,"campo_loteria_descricao":"MBA-21:00","campo_loteria_horario":"20:50:00","campo_loteria_sigla":"MBA21","campo_loteria_grupo":14}]},{"campo_nome_grupo_loteria":"L-São Paulo","campo_loterias":[{"campo_loteria_ident":78,"campo_loteria_descricao":"SP-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"SP10","campo_loteria_grupo":6},{"campo_loteria_ident":79,"campo_loteria_descricao":"SP-13:00","campo_loteria_horario":"12:50:00","campo_loteria_sigla":"SP13","campo_loteria_grupo":6},{"campo_loteria_ident":80,"campo_loteria_descricao":"SP-15:20","campo_loteria_horario":"15:00:00","campo_loteria_sigla":"SP15","campo_loteria_grupo":6},{"campo_loteria_ident":109,"campo_loteria_descricao":"SP-17:20","campo_loteria_horario":"17:00:00","campo_loteria_sigla":"SP17","campo_loteria_grupo":6},{"campo_loteria_ident":85,"campo_loteria_descricao":"SP-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"SP20","campo_loteria_grupo":6}]},{"campo_nome_grupo_loteria":"L-ParaTodos - PB","campo_loterias":[{"campo_loteria_ident":110,"campo_loteria_descricao":"PB-09:45","campo_loteria_horario":"09:35:00","campo_loteria_sigla":"PB09","campo_loteria_grupo":15},{"campo_loteria_ident":115,"campo_loteria_descricao":"PB-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"PB20","campo_loteria_grupo":15}]},{"campo_nome_grupo_loteria":"L-Lotep - PB","campo_loterias":[{"campo_loteria_ident":111,"campo_loteria_descricao":"PB-10:45","campo_loteria_horario":"10:35:00","campo_loteria_sigla":"PB10","campo_loteria_grupo":7},{"campo_loteria_ident":112,"campo_loteria_descricao":"PB-12:45","campo_loteria_horario":"12:35:00","campo_loteria_sigla":"PB12","campo_loteria_grupo":7},{"campo_loteria_ident":113,"campo_loteria_descricao":"PB-15:45","campo_loteria_horario":"15:35:00","campo_loteria_sigla":"PB15","campo_loteria_grupo":7},{"campo_loteria_ident":114,"campo_loteria_descricao":"PB-18:00","campo_loteria_horario":"17:50:00","campo_loteria_sigla":"PB18","campo_loteria_grupo":7}]},{"campo_nome_grupo_loteria":"L-Minas Gerais","campo_loterias":[{"campo_loteria_ident":81,"campo_loteria_descricao":"UNI-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"MG11","campo_loteria_grupo":9},{"campo_loteria_ident":35,"campo_loteria_descricao":"ALV-12:00","campo_loteria_horario":"11:35:00","campo_loteria_sigla":"MG12","campo_loteria_grupo":9},{"campo_loteria_ident":36,"campo_loteria_descricao":"DIA-15:00","campo_loteria_horario":"14:35:00","campo_loteria_sigla":"MG15","campo_loteria_grupo":9},{"campo_loteria_ident":38,"campo_loteria_descricao":"NOITE-19:00","campo_loteria_horario":"18:35:00","campo_loteria_sigla":"MG19","campo_loteria_grupo":9}]},{"campo_nome_grupo_loteria":"L-RSul","campo_loterias":[{"campo_loteria_ident":116,"campo_loteria_descricao":"RS-14:00","campo_loteria_horario":"13:50:00","campo_loteria_sigla":"RS14","campo_loteria_grupo":10},{"campo_loteria_ident":117,"campo_loteria_descricao":"RS-18:00","campo_loteria_horario":"17:50:00","campo_loteria_sigla":"RS18","campo_loteria_grupo":10}]},{"campo_nome_grupo_loteria":"L-Lotece - CE","campo_loterias":[{"campo_loteria_ident":118,"campo_loteria_descricao":"CE-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"CE11","campo_loteria_grupo":8},{"campo_loteria_ident":119,"campo_loteria_descricao":"CE-14:00","campo_loteria_horario":"13:55:00","campo_loteria_sigla":"CE14","campo_loteria_grupo":8},{"campo_loteria_ident":120,"campo_loteria_descricao":"CE-19:00","campo_loteria_horario":"18:55:00","campo_loteria_sigla":"CE19","campo_loteria_grupo":8}]}]';
    $array = json_decode($json);
    foreach ($array as $loteria) {
        foreach ($loteria->campo_loterias as $lt) {
            if ($lt->campo_loteria_ident == $id) {
                return $lt;
            }
        }
    }
}
function selecionarPremios($resultado, $ate = 1)
{
    $premios = [];
    if ($ate <= 5) {
        $premios[] = $resultado[$ate - 1];
    } else if ($ate == 8) {
        for ($i = 1; $i <= 5; $i++) {
            $premios[] = $resultado[$i - 1];
        }
    } else if ($ate == 12) {
        for ($i = 1; $i <= 6; $i++) {
            $premios[] = $resultado[$i - 1];
        }
    } else if ($ate == 13) {
        for ($i = 1; $i <= 7; $i++) {
            $premios[] = $resultado[$i - 1];
        }
    }

    return $premios;
}
function getPremios($json)
{
    // Decodificar o JSON para um array associativo
    $data = json_decode($json);

    return array(
        array("1", $data->campo_resultado_primeira_colocacao, $data->campo_resultado_primeiro_grupo, $data->campo_resultado_primeiro_animal),
        array("2", $data->campo_resultado_segunda_colocacao, $data->campo_resultado_segundo_grupo, $data->campo_resultado_segundo_animal),
        array("3", $data->campo_resultado_terceira_colocacao, $data->campo_resultado_terceiro_grupo, $data->campo_resultado_terceiro_animal),
        array("4", $data->campo_resultado_quarta_colocacao, $data->campo_resultado_quarto_grupo, $data->campo_resultado_quarto_animal),
        array("5", $data->campo_resultado_quinta_colocacao, $data->campo_resultado_quinto_grupo, $data->campo_resultado_quinto_animal),
        array("6", $data->campo_resultado_sexta_colocacao, $data->campo_resultado_sexto_grupo, $data->campo_resultado_sexto_animal),
        array("7", $data->campo_resultado_setima_colocacao, $data->campo_resultado_setimo_grupo, $data->campo_resultado_setimo_animal),
    );
}
function numeroParaPalavra($numero)
{
    switch ($numero) {
        case 1:
            return "primeira";
        case 2:
            return "segunda";
        case 3:
            return "terceira";
        case 4:
            return "quarta";
        case 5:
            return "quinta";
        case 6:
            return "sexta";
        case 7:
            return "setima";
        case 8:
            return "oitava";
        case 9:
            return "nona";
        case 10:
            return "decima";
        default:
            return "";
    }
}
function verifica_grupo($resultado, $aposta)
{
    $grupos = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $grupos[] = $resultado[$i][2];
    }
    // Verifica se o grupo da aposta é igual ao grupo do resultado
    if (in_array($aposta, $grupos)) {
        return true;
    }
}

function verifica_milhar($resultado, $aposta)
{
    $milhas = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $milhas[] = $resultado[$i][1];
    }
    // Verifica se o grupo da aposta é igual ao grupo do resultado
    if (in_array($aposta, $milhas)) {
        return true;
    }
}

function verifica_centena($resultado, $aposta)
{

    $centenas = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $centenas[] = substr(1, $resultado[$i][1]);
    }
    // Verifica se o grupo da aposta é igual ao grupo do resultado
    if (in_array($aposta, $centenas)) {
        return true;
    }
}

function verifica_milhar_centena($resultado, $aposta)
{
    $mcentena = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $milhar = $resultado[$i][1];
        $mcentena[] = array("milhar" => $milhar, "centena" => substr($milhar, 1));
    }
    if (in_array(array("milhar" => $aposta[0], "centena" => $aposta[1]), $mcentena)) {
        return true;
    } else {
        return false;
    }
}


function verifica_dezena($resultado, $aposta)
{
    $dezenas = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $dezena = substr($resultado[$i][1], 2);
        $dezenas[] = $dezena;
    }

    print_r($dezenas);
    // Verifica se o grupo da aposta é igual ao grupo do resultado
    if (in_array($aposta, $dezenas)) {
        return true;
    }
}

function verifica_terno_dezena($resultado, $aposta)
{
    $dezenas = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $dezenas[] = substr($resultado[$i][1], 2);
    }
    if (in_array($aposta[0], $dezenas) && in_array($aposta[1], $dezenas) && in_array($aposta[2], $dezenas)) {
        return true;
    }
    return false;
}

function verifica_duque_dezena($resultado, $aposta)
{
    $dezenas = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $dezenas[] = substr($resultado[$i][1], 2);
    }
    if (in_array($aposta[0], $dezenas) && in_array($aposta[1], $dezenas)) {
        return true;
    }
    return false;
}

function verifica_terno_grupo($resultado, $aposta)
{
    $grupos = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $grupos[] = $resultado[$i][2];
    }
    if (in_array($aposta[0], $grupos) && in_array($aposta[1], $grupos) && in_array($aposta[2], $grupos)) {
        return true;
    }
    return false;
}

function verifica_quadra_grupo($resultado, $aposta)
{
    $grupos = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $grupos[] = $resultado[$i][2];
    }
    if (in_array($aposta[0], $grupos) && in_array($aposta[1], $grupos) && in_array($aposta[2], $grupos) && in_array($aposta[3], $grupos)) {
        return true;
    }
    return false;
}
function verifica_quina_grupo($resultado, $aposta)
{
    $grupos = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $grupos[] = $resultado[$i][2] . "";
    }
    print_r($grupos);
    if (in_array($aposta[0], $grupos) && in_array($aposta[1], $grupos) && in_array($aposta[2], $grupos) && in_array($aposta[3], $grupos) && in_array($aposta[4], $grupos)) {
        return true;
    }
    return false;
}
function verifica_duque_grupo($resultado, $aposta)
{
    $grupos = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $grupos[] = $resultado[$i][2];
    }
    if (in_array($aposta[0], $grupos) && in_array($aposta[1], $grupos)) {
        return true;
    }
    return false;
}

function verifica_passe($resultado, $aposta)
{
    $grupos = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $grupos[] = $resultado[$i][2];
    }
    if ($aposta[0] == $grupos[0] && in_array($aposta[1], $grupos)) {
        return true;
    }
    return false;
}

function verifica_passevv($resultado, $aposta)
{
    $grupos = [];
    // Verifica se as três dezenas da aposta são iguais às três dezenas do resultado
    for ($i = 0; $i < count($resultado); $i++) {
        $grupos[] = $resultado[$i][2];
    }
    if ($aposta[0] == $grupos[0] && in_array($aposta[1], $grupos) || $aposta[1] == $grupos[0] && in_array($aposta[0], $grupos)) {
        return true;
    }
    return false;
}

function getCardIcon($firstNumber)
{
    $cardBrand = '';

    if (preg_match('/^4/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-visa';
    } elseif (preg_match('/^5[1-5]/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-mastercard';
    } elseif (preg_match('/^3[47]/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-amex';
    } elseif (preg_match('/^6(?:011|5[0-9]{2})/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-discover';
    } elseif (preg_match('/^(?:2131|1800|35\d{3})/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-jcb';
    } elseif (preg_match('/^3(?:0[0-5]|[68][0-9])/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-diners-club';
    } elseif (preg_match('/^(?:5[0678]\d{2}|6304|6390|67\d{2})/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-mastercard';
    } elseif (preg_match('/^62/', $firstNumber)) {
        $cardBrand = 'fa-regular fa-credit-card';
    } elseif (preg_match('/^35(2[89]|[3-8]\d)/', $firstNumber)) {
        $cardBrand = 'fa-brands fa-cc-jcb';
    }

    return $cardBrand;
}

function setEnv($key, $value)
{
    $envFilePath =  'C:/xampp/htdocs/.env';

    // Read the contents of the .env file
    $envContents = file_get_contents($envFilePath);

    // Modify the desired value (for example, change the value of an existing variable)
    $modifiedEnvContents = preg_replace('/^' . $key . '=.*/m', '' . $key . '=' . $value . '', $envContents);

    // Write the updated contents back to the .env file
    file_put_contents($envFilePath, $modifiedEnvContents);
}
function getCreditCardBrand($cardNumber, $size = '30')
{
    $firstSixDigits = substr($cardNumber, 0, 6);
    $cardBrand = '';

    if (preg_match('/^4/', $firstSixDigits)) {
        $cardBrand = 'visa';
    } elseif (preg_match('/^5[1-5]/', $firstSixDigits)) {
        $cardBrand = 'mastercard';
    } elseif (preg_match('/^3[47]/', $firstSixDigits)) {
        $cardBrand = 'amex';
    } elseif (preg_match('/^6(?:011|5[0-9]{2})/', $firstSixDigits)) {
        $cardBrand = 'discover';
    } elseif (preg_match('/^(?:2131|1800|35\d{3})/', $firstSixDigits)) {
        $cardBrand = 'jcb';
    } elseif (preg_match('/^3(?:0[0-5]|[68][0-9])/', $firstSixDigits)) {
        $cardBrand = 'diners-club';
    } elseif (preg_match('/^(?:5[0678]\d{2}|6304|6390|67\d{2})/', $firstSixDigits)) {
        $cardBrand = 'maestro';
    } elseif (preg_match('/^62/', $firstSixDigits)) {
        $cardBrand = 'unionpay';
    } elseif (preg_match('/^(636368|636369|438935|504175|451416|636297|5067|4576|4011|5067|5090|5093|5094|5095|5096|5097|5098|5099|417500|4185|4576|4576|4576|4508|4844|4913|4917|4917|4913)/', $cardNumber)) {
        $cardBrand = 'elo';
    } elseif (preg_match('/^(3841|6062)/', $firstSixDigits)) {
        $cardBrand = 'hipercard';
    } elseif (preg_match('/^(6011|65|64|644)/', $firstSixDigits)) {
        $cardBrand = 'discover';
    } else {
        $cardBrand = 'unknown';
    }

    $cardIconPath = "flat-rounded/$cardBrand.svg"; // Substitua "flat-rounded" pelo caminho correto
    $cardIconHTML = "<img src='$cardIconPath'  alt='' class='me-4' width='$size'>";

    return $cardIconHTML;
}
function getCreditCardBrandInv($cardNumber, $size = '24')
{
    $firstSixDigits = substr($cardNumber, 0, 6);
    $cardBrand = '';

    if (preg_match('/^4/', $firstSixDigits)) {
        $cardBrand = 'visa';
    } elseif (preg_match('/^5[1-5]/', $firstSixDigits)) {
        $cardBrand = 'mastercard';
    } elseif (preg_match('/^3[47]/', $firstSixDigits)) {
        $cardBrand = 'amex';
    } elseif (preg_match('/^6(?:011|5[0-9]{2})/', $firstSixDigits)) {
        $cardBrand = 'discover';
    } elseif (preg_match('/^(?:2131|1800|35\d{3})/', $firstSixDigits)) {
        $cardBrand = 'jcb';
    } elseif (preg_match('/^3(?:0[0-5]|[68][0-9])/', $firstSixDigits)) {
        $cardBrand = 'diners-club';
    } elseif (preg_match('/^(?:5[0678]\d{2}|6304|6390|67\d{2})/', $firstSixDigits)) {
        $cardBrand = 'maestro';
    } elseif (preg_match('/^62/', $firstSixDigits)) {
        $cardBrand = 'unionpay';
    } elseif (preg_match('/^(636368|636369|438935|504175|451416|636297|5067|4576|4011|5067|5090|5093|5094|5095|5096|5097|5098|5099|417500|4185|4576|4576|4576|4508|4844|4913|4917|4917|4913)/', $cardNumber)) {
        $cardBrand = 'elo';
    } elseif (preg_match('/^(3841|6062)/', $firstSixDigits)) {
        $cardBrand = 'hipercard';
    } elseif (preg_match('/^(6011|65|64|644)/', $firstSixDigits)) {
        $cardBrand = 'discover';
    } else {
        $cardBrand = 'unknown';
    }


    return $cardBrand;
}
function getBrandName($cardNumber, $size = '24')
{
    $firstSixDigits = substr($cardNumber, 0, 6);
    $cardBrand = '';

    if (preg_match('/^4/', $firstSixDigits)) {
        $cardBrand = 'Visa';
    } elseif (preg_match('/^5[1-5]/', $firstSixDigits)) {
        $cardBrand = 'Master Card';
    } elseif (preg_match('/^3[47]/', $firstSixDigits)) {
        $cardBrand = 'Amex';
    } elseif (preg_match('/^6(?:011|5[0-9]{2})/', $firstSixDigits)) {
        $cardBrand = 'Discover';
    } elseif (preg_match('/^(?:2131|1800|35\d{3})/', $firstSixDigits)) {
        $cardBrand = 'Jcb';
    } elseif (preg_match('/^3(?:0[0-5]|[68][0-9])/', $firstSixDigits)) {
        $cardBrand = 'Diners Club';
    } elseif (preg_match('/^(?:5[0678]\d{2}|6304|6390|67\d{2})/', $firstSixDigits)) {
        $cardBrand = 'Maestro';
    } elseif (preg_match('/^62/', $firstSixDigits)) {
        $cardBrand = 'Union Pay';
    } elseif (preg_match('/^(636368|636369|438935|504175|451416|636297|5067|4576|4011|5067|5090|5093|5094|5095|5096|5097|5098|5099|417500|4185|4576|4576|4576|4508|4844|4913|4917|4917|4913)/', $cardNumber)) {
        $cardBrand = 'Elo';
    } elseif (preg_match('/^(3841|6062)/', $firstSixDigits)) {
        $cardBrand = 'Hipercard';
    } elseif (preg_match('/^(6011|65|64|644)/', $firstSixDigits)) {
        $cardBrand = 'Discover';
    } else {
        $cardBrand = 'unknown';
    }

    return $cardBrand;
}
function request()
{
    return strtolower($_SERVER['REQUEST_METHOD']);
}
function multiexplode($delimiters, $string)
{
    $ready = str_replace($delimiters, $delimiters[0], $string);
    $launch = explode($delimiters[0], $ready);
    return  $launch;
}
function getvendedorstars($idpara)
{

    Auth::check("auth");
    $connection = Connection::getConnection();
    $query = $connection->prepare("SELECT AVG(estrelas) AS media FROM avaliacoes where vid = ?");
    $query->execute([$idpara]);
    $ss = $query->fetchObject();
    $chkstars = array();
    $stars = $ss->media;
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $stars) {
            $chkstars[$i] = "checked";
        } else {

            $chkstars[$i] = " ";
        }
    }
    return $chkstars;
}
function binchk($bin)
{

    $file = 'bins.csv';
    $searchfor = $bin;
    $contents = file_get_contents($file);
    $pattern = preg_quote($searchfor, '/');
    $pattern = "/^.*$pattern.*\$/m";
    if (preg_match_all($pattern, $contents, $matches)) {
        $encontrada = implode("\n", $matches[0]);

        $pieces = explode(";", $encontrada);
        $c = count($pieces);
    }

    if ($c == 7) {
        $bandeira = $pieces[1];
        $tipo = $pieces[2];
        $categoria = $pieces[3];
        $pais = $pieces[4];
        $banco = $pieces[5];
        $linkbanco = $pieces[6];
        $banktel = $pieces[7];
    } else {
        $bandeira = $pieces[1];
        $tipo = $pieces[2];
        $categoria = $pieces[3];
        $pais = $pieces[4];
        $banco = $pieces[5];
        $linkbanco = $pieces[6];
        $banktel = $pieces[7];
    }
    return "$bin - $bandeira $categoria $tipo $pais";
}
function level($bin)
{

    $file = 'bins.csv';
    $searchfor = $bin;
    $contents = file_get_contents($file);
    $pattern = preg_quote($searchfor, '/');
    $pattern = "/^.*$pattern.*\$/m";
    if (preg_match_all($pattern, $contents, $matches)) {
        $encontrada = implode("\n", $matches[0]);

        $pieces = explode(";", $encontrada);
        $c = count($pieces);
    }

    if ($c == 7) {
        $bandeira = $pieces[1];
        $tipo = $pieces[2];
        $categoria = $pieces[3];
        $pais = $pieces[4];
        $banco = $pieces[5];
        $linkbanco = $pieces[6];
        $banktel = $pieces[7];
    } else {
        $bandeira = $pieces[1];
        $tipo = $pieces[2];
        $categoria = $pieces[3];
        $pais = $pieces[4];
        $banco = $pieces[5];
        $linkbanco = $pieces[6];
        $banktel = $pieces[7];
    }
    return "$pais";
}
function addS($cardNumber)
{
    // Remove todos os espaços em branco do número do cartão
    $cardNumber = preg_replace('/\s+/', '', $cardNumber);

    // Divide o número em grupos de 4 dígitos usando regex
    $formattedNumber = preg_replace('/(\d{4})(?=\d)/', '$1 ', $cardNumber);

    return $formattedNumber;
}
function routerExecute()
{
    try {
        $routes = require '../app/routes/routes.php';
        $router = new Router;
        $router->execute($routes);
    } catch (\Throwable $th) {
        var_dump($th->getMessage());
    }
}
function removePontos($cpf)
{
    // Substituir pontos por uma string vazia
    $cpfSemPontos = str_replace('.', '', $cpf);
    return $cpfSemPontos;
}
function view(string $view, array $data = [])
{
    try {
        $engine = new Engine;
        $engine->dependencies([new Macros]);
        echo $engine->render($view, $data);
    } catch (\Throwable $th) {
        print_r($th);
    }
}
function decodeJWT($token)
{
    return $token;
}
function isMobileDevice()
{
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
function addPontos($cpf)
{
    // Remove any non-numeric characters from the CPF
    $cpf = preg_replace('/[^0-9]/', '', $cpf);

    // Check if the CPF has a valid length (11 digits)
    if (strlen($cpf) != 11) {
        return "Invalid CPF";
    }

    // Split the CPF into an array of digits
    $cpfArray = str_split($cpf);

    // Convert the array of digits back to a string
    $cpf = implode('', $cpfArray);

    // Add points to the CPF
    $newCPF = $cpf;

    // Format the new CPF with dots and dashes
    $formattedCPF = substr($newCPF, 0, 3) . '.' . substr($newCPF, 3, 3) . '.' . substr($newCPF, 6, 3) . '-' . substr($newCPF, 9, 2);

    return $formattedCPF;
}
function calcularFrete($cepOrigem, $cepDestino)
{
    // Valores predefinidos para um pacote médio
    $peso = 1.5; // Peso em quilos
    $comprimento = 30; // Comprimento em centímetros
    $largura = 20; // Largura em centímetros
    $altura = 10; // Altura em centímetros

    $url = "http://ws.correios.com.br/calculador/CalcPrecoPrazo.aspx?nCdEmpresa=&sDsSenha=&sCepOrigem={$cepOrigem}&sCepDestino={$cepDestino}&nVlPeso={$peso}&nCdFormato=1&nVlComprimento={$comprimento}&nVlAltura={$altura}&nVlLargura={$largura}&sCdMaoPropria=n&nVlValorDeclarado=0&sCdAvisoRecebimento=n&nCdServico=40010,41106&nVlDiametro=0&StrRetorno=xml";

    // Fazendo uma requisição GET para a API dos Correios
    $response = file_get_contents($url);

    // Parseando a resposta XML
    $xml = simplexml_load_string($response);
    $servicos = $xml->cServico;

    $resultados = array();

    // Iterando sobre os serviços retornados
    foreach ($servicos as $servico) {
        $codigo = (int)$servico->Codigo;
        $valor = (float)str_replace(',', '.', $servico->Valor);
        $prazo = (int)$servico->PrazoEntrega;

        // Adicionando os resultados ao array de resultados
        $resultados[] = array(
            'codigo' => $codigo,
            'valor' => $valor,
            'prazo' => $prazo
        );
    }

    return $resultados;
}

function getEnderecoByCep($cep)
{
    $url = "https://viacep.com.br/ws/{$cep}/json/";

    // Fazendo uma requisição GET para a API dos Correios
    $response = file_get_contents($url);

    // Decodificando a resposta JSON para um array associativo
    $data = json_decode($response, true);

    // Verificando se os dados foram encontrados
    if (isset($data['erro']) && $data['erro'] === true) {
        return false; // CEP não encontrado
    } else {
        return $data; // Retorna os dados do endereço
    }
}
function redirect(string $to)
{
    header('Location: ' . $to);
    die('<style>@import url(https://fonts.googleapis.com/css?family=Gilda+Display);

html {
  background: radial-gradient(#000, #111);
  color: white;
  overflow: hidden;
  height: 100%;
  user-select: none;
}

.static {
  width: 100%;
  height: 100%;
  position: relative;
  margin: 0;
  padding: 0;
  top: -100px;
  opacity: 0.05;
  z-index: 230;
  user-select: none;
  user-drag: none;
}

.error {
  text-align: center;
  font-family: "Gilda Display", serif;
  font-size: 95px;
  font-style: italic;
  text-align: center;
  width: 100px;
  height: 60px;
  line-height: 60px;
  margin: auto;
  position: absolute;
  top: 0;
  bottom: 0;
  left: -60px;
  right: 0;
  animation: noise 2s linear infinite;
  overflow: default;
}

.error:after {
  content: "404";
  font-family: "Gilda Display", serif;
  font-size: 100px;
  font-style: italic;
  text-align: center;
  width: 150px;
  height: 60px;
  line-height: 60px;
  margin: auto;
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  opacity: 0;
  color: blue;
  animation: noise-1 .2s linear infinite;
}

.info {
  text-align: center;
  font-family: "Gilda Display", serif;
  font-size: 15px;
  font-style: italic;
  text-align: center;
  width: 200px;
  height: 60px;
  line-height: 60px;
  margin: auto;
  position: absolute;
  top: 140px;
  bottom: 0;
  left: 0;
  right: 0;
  animation: noise-3 1s linear infinite;
}

.error:before {
  content: "404";
  font-family: "Gilda Display", serif;
  font-size: 100px;
  font-style: italic;
  text-align: center;
  width: 100px;
  height: 60px;
  line-height: 60px;
  margin: auto;
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  opacity: 0;
  color: red;
  animation: noise-2 .2s linear infinite;
}

@keyframes noise-1 {
  0%, 20%, 40%, 60%, 70%, 90% {opacity: 0;}
  10% {opacity: .1;}
  50% {opacity: .5; left: -6px;}
  80% {opacity: .3;}
  100% {opacity: .6; left: 2px;}
}

@keyframes noise-2 {
  0%, 20%, 40%, 60%, 70%, 90% {opacity: 0;}
  10% {opacity: .1;}
  50% {opacity: .5; left: 6px;}
  80% {opacity: .3;}
  100% {opacity: .6; left: -2px;}
}

@keyframes noise {
  0%, 3%, 5%, 42%, 44%, 100% {opacity: 1; transform: scaleY(1);}  
  4.3% {opacity: 1; transform: scaleY(1.7);}
  43% {opacity: 1; transform: scaleX(1.5);}
}

@keyframes noise-3 {
  0%,3%,5%,42%,44%,100% {opacity: 1; transform: scaleY(1);}
  4.3% {opacity: 1; transform: scaleY(4);}
  43% {opacity: 1; transform: scaleX(10) rotate(60deg);}
}</style><div class="error">404</div>
<br /><br />
<span class="info">I know exactly what you came here for, dear grasshopper</span>
<img src="http://images2.layoutsparks.com/1/160030/too-much-tv-static.gif" class="static" />');
}

function encrypt_decrypt($action, $string)
{
    $output = false;

    $encrypt_method = "AES-256-CBC";
    $secret_key = 'kkkMicheleminhapika123456@';
    $secret_iv = 'Micheleminhapika123456';
    $key = hash('sha256', $secret_key);

    $iv = substr(hash('sha256', $secret_iv), 0, 16);

    if ($action == 'encrypt') {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } else if ($action == 'decrypt') {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }

    return $output;
}
function getStr($e_9ebeb2a9, $w_9f79558f, $h_fc33b1, $j_590acad0 = 1)
{
    @$s_5caea3f9 = explode($w_9f79558f, $e_9ebeb2a9);
    @$s_5caea3f9 = explode($h_fc33b1, $s_5caea3f9[$j_590acad0]);
    return $s_5caea3f9[0];
}
function random_strings($length_of_string)
{
    $str_result = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890abcdefghijklmnopqrstuvwxyz';
    return substr(str_shuffle($str_result), 0, $length_of_string);
}
function sslrequest($url)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_REFERER, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}
function getEmail($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    $randomString .= "@gmail.com";
    return $randomString;
}
function tirarAcentos($string)
{
    return preg_replace(array("/(á|à|ã|â|ä)/", "/(Á|À|Ã|Â|Ä)/", "/(é|è|ê|ë)/", "/(É|È|Ê|Ë)/", "/(í|ì|î|ï)/", "/(Í|Ì|Î|Ï)/", "/(ó|ò|õ|ô|ö)/", "/(Ó|Ò|Õ|Ô|Ö)/", "/(ú|ù|û|ü)/", "/(Ú|Ù|Û|Ü)/", "/(ñ)/", "/(Ñ)/"), explode(" ", "a A e E i I o O u U n N"), $string);
}
function checkantiblock($id)
{
    $connection = Connection::getConnection();
    $query = $connection->prepare("select * from users where id = ?");
    $query->execute([$id]);
    $user = $query->fetchObject();
    if ($user->anti_block == 1 || $user->anti_block == "1") {
        return true;
    } else {
        return false;
    }
}
function getUser($id)
{
    Auth::check("auth");
    $connection = Connection::getConnection();
    $query = $connection->prepare("select * from users where id = ? or usuario = ?");
    $query->execute(array($id, $id));
    $user = $query->fetchObject();
    return $user;
}
    
     function excluiraposta($id)
    {
        Auth::check("auth");
        $pdo = Connection::getConnection();
        $stmt = $pdo->prepare("DELETE FROM `game_bet` WHERE campo_jogo_ident = ?"); 
        $stmt->execute([$id]); 
        return true;
    }

function getAposta($id)
{
    Auth::check("auth");
    $connection = Connection::getConnection();
    $query = $connection->prepare("select * from game_bet where campo_jogo_ident = $id");
    $query->execute();
    $user = $query->fetchObject();
    return $user;
}
function checkStatus($id)
{
    Auth::check("auth");
    $connection = Connection::getConnection();
    $query = $connection->prepare("select * from game_bet where campo_jogo_ident = $id and campo_jogo_status = 1");
    $query->execute();
    $user = $query->fetchObject();
    return isset($user->id);
}
function BAtirarAcentos($string)
{
    return preg_replace(array("/(á|à|ã|â|ä)/", "/(Á|À|Ã|Â|Ä)/", "/(é|è|ê|ë)/", "/(É|È|Ê|Ë)/", "/(í|ì|î|ï)/", "/(Í|Ì|Î|Ï)/", "/(ó|ò|õ|ô|ö)/", "/(Ó|Ò|Õ|Ô|Ö)/", "/(ú|ù|û|ü)/", "/(Ú|Ù|Û|Ü)/", "/(ñ)/", "/(Ñ)/"), explode(" ", "a A e E i I o O u U n N"), $string);
}


function inStr($string, $start, $end, $value)
{
    $str = explode($start, $string);
    $str = explode($end, $str[$value]);
    return $str[0];
}

function sanitizePhoneNumber($number)
{
    // Remover caracteres não numéricos
    $number = preg_replace('/[^0-9]/', '', $number);

    return $number;
}

function gerarPixMP($valor)
{

    MercadoPago\SDK::setAccessToken($_ENV['APP_USR']);
    $email = $_SESSION['user']->email;
    $nome = tirarAcentos($_SESSION['user']->nome);
    $cpf = $_SESSION['user']->cpf;
    $fname = explode(' ', $nome)[0];
    $lname = explode(' ', $nome)[1];
    $payment = new MercadoPago\Payment();
    $payment->transaction_amount = $valor;
    $payment->description = "$valor creditos";
    $payment->payment_method_id = "pix";
    $payment->payer = array(
        "email" => "$email",
        "first_name" => "$fname",
        "last_name" => "$lname",
        "identification" => array(
            "type" => "CPF",
            "number" => "$cpf"
        ),
        "address" =>  array(
            "zip_code" => "06233200",
            "street_name" => "Av. das Nações Unidas",
            "street_number" => "3003",
            "neighborhood" => "Bonfim",
            "city" => "Osasco",
            "federal_unit" => "SP"
        )
    );

    $payment->save();
    $chave = $payment->id;
    $qrcode = "data:image/png;base64, " . $payment->point_of_interaction->transaction_data->qr_code_base64;
    $copiacola = $payment->point_of_interaction->transaction_data->qr_code;

    $chave = $payment->id;
    $t_a0b3a711 = array(
        "codigo" => 0,
        "txid" => "$chave",
        'qr_copiar_colar' => $copiacola,
        'base64_qr_code' => $qrcode
    );
    return json_encode($t_a0b3a711, JSON_UNESCAPED_SLASHES);
}

function consultarPixMP($id)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/v1/payments/$id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
    $headers = array();
    $headers[] = 'Authorization: Bearer ' . $_ENV['APP_USR'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($ch);
    $valor = getStr($result, 'transaction_amount":', ',');
    $_SESSION['pago'] = false;
    if (strpos($result, '"status_detail":"pending_waiting_transfer"')) {
        $t_a0b3a711 = array(
            "codigo" => 0,
            "mensagem" => 'Aguardando pagamento.',
            "valor" => "$valor"
        );
        return json_encode($t_a0b3a711, JSON_UNESCAPED_SLASHES);
    } else if (strpos($result, '"status":"approved","status_detail":"accredited"')) {
        $t_a0b3a711 = array(
            "codigo" => 1,
            "mensagem" => 'Pagamento recebido',
            "valor" => "$valor"
        );
        return json_encode($t_a0b3a711, JSON_UNESCAPED_SLASHES);
    }
}

function requestAssas($url, $post = "")
{

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    if ($post !== "") {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $headers = [
        'Content-Type:application/json',
        'access_token: ' . $_ENV['ASSAS_TOKEN'],
    ];

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $server_output = curl_exec($ch);

    return $server_output;
}

function gerarPixAssas($valor)
{
    $email = $_SESSION['skemail'];
    $nome = tirarAcentos($_SESSION['sknome']);
    $cpf = $_SESSION['skcpf'];
    $email1 = getEmail(15);
    $email2 = getEmail(15);
    $rt = requestAssas("https://www.asaas.com/api/v3/customers", '{
      "name": "' . $nome . '",
      "email": "' . $email . '",
      "phone": "4738010919",
      "mobilePhone": "4799376637",
      "cpfCnpj": "' . $cpf . '",
      "postalCode": "01310-000",
      "address": "Av. Paulista",
      "addressNumber": "150",
      "complement": "Sala 201",
      "province": "Centro",
      "externalReference": "12987382",
      "notificationDisabled": true,
      "additionalEmails": "' . $email1 . ',' . $email2 . '",
      "municipalInscription": "46683695908",
      "stateInscription": "646681195275",
      "observations": "ótimo pagador, nenhum problema até o momento"
  }');

    $json = json_decode($rt);
    $cid = $json->id;
    $d = date("Y-m-d");
    $rid = rand(111111, 999999);
    $gpix = requestAssas("https://www.asaas.com/api/v3/payments", '{
  "customer": "' . $cid . '",
  "billingType": "PIX",
  "dueDate": "' . $d . '",
  "value": ' . $valor . ',
  "description": "Pedido ' . $rid . '",
  "externalReference": "' . $rid . '",
  "discount": {
    "value": 0,
    "dueDateLimitDays": 0
  },
  "fine": {
    "value": 0
  },
  "interest": {
    "value": 0
  },
  "postalService": false
}');

    $jpix = json_decode($gpix);
    $idp = $jpix->id;
    $piiix = requestAssas("https://www.asaas.com/api/v3/payments/$idp/pixQrCode");
    $pixjson = json_decode($piiix);
    $t_a0b3a711 = array(
        "codigo" => 0,
        "txid" => $idp,
        'qr_copiar_colar' => $pixjson->payload,
        'base64_qr_code' => 'data:image/png;base64, ' . $pixjson->encodedImage
    );
    return json_encode($t_a0b3a711, JSON_UNESCAPED_SLASHES);
}

function consultarPixAssas($txid)
{
    $rt =  request("https://www.asaas.com/api/v3/payments/$txid");
    $json = json_decode($rt);
    if (strpos($rt, '"status":"RECEIVED"')) {
        $t_a0b3a711 = array(
            "codigo" => 1,
            "mensagem" => 'Pagamento recebido',
            "valor" => $json->value
        );
        return json_encode($t_a0b3a711, JSON_UNESCAPED_SLASHES);
    } else {
        $t_a0b3a711 = array(
            "codigo" => 0,
            "mensagem" => 'Aguardando pagamento.',
            "valor" => $json->value
        );
        return json_encode($t_a0b3a711, JSON_UNESCAPED_SLASHES);
    }
}

function consultarPix($txid)
{

    if ($_ENV["API_PIX"] == "MP") {
        return consultarPixMP($txid);
    } else if ($_ENV["API_PIX"] == "ASSAS") {
        return consultarPixAssas($txid);
    }
}

function gerarPix($valor)
{
    if ($_ENV["API_PIX"] == "MP") {
        return gerarPixMP($valor);
    } else if ($_ENV["API_PIX"] == "ASSAS") {
        return gerarPixAssas($valor);
    }
}
function getUrl()
{
    return 'https://' . $_SERVER['HTTP_HOST'] . '/r/';
}

function getUrlRef()
{
    return 'https://' . $_SERVER['HTTP_HOST'] . '/r/' . @$_SESSION['user']->id;
}

function checkResult($data, $loteria, $loteriah)
{
    if ($loteria !== 8 && $loteria !== "8"){
    $result = file_get_contents("https://bichomania.bet/api/game/results/$data/$loteria");
    $rarray = json_decode($result);

    foreach ($rarray as $resultado) {
        if ($resultado->campo_loteria_descricao == $loteriah) {
            return $resultado;
        }
    }
    return array();
} else {
    $result = checkCE($data);
    $rarray = json_decode($result);

    foreach ($rarray as $resultado) {
        if ($resultado->campo_loteria_descricao == $loteriah) {
            return $resultado;
        }
    }
    return array();
}
}
function encontrarNumeroCentena($numeroCentena) {
    $bichos = [
        1 => ['Avestruz', '01', '02', '03', '04'],
        2 => ['Águia', '05', '06', '07', '08'],
        3 => ['Burro', '09', '10', '11', '12'],
        4 => ['Borboleta', '13', '14', '15', '16'],
        5 => ['Cachorro', '17', '18', '19', '20'],
        6 => ['Cabra', '21', '22', '23', '24'],
        7 => ['Carneiro', '25', '26', '27', '28'],
        8 => ['Camelo', '29', '30', '31', '32'],
        9 => ['Cobra', '33', '34', '35', '36'],
        10 => ['Coelho', '37', '38', '39', '40'],
        11 => ['Cavalo', '41', '42', '43', '44'],
        12 => ['Elefante', '45', '46', '47', '48'],
        13 => ['Galo', '49', '50', '51', '52'],
        14 => ['Gato', '53', '54', '55', '56'],
        15 => ['Jacaré', '57', '58', '59', '60'],
        16 => ['Leão', '61', '62', '63', '64'],
        17 => ['Macaco', '65', '66', '67', '68'],
        18 => ['Porco', '69', '70', '71', '72'],
        19 => ['Pavão', '73', '74', '75', '76'],
        20 => ['Peru', '77', '78', '79', '80'],
        21 => ['Touro', '81', '82', '83', '84'],
        22 => ['Tigre', '85', '86', '87', '88'],
        23 => ['Urso', '89', '90', '91', '92'],
        24 => ['Veado', '93', '94', '95', '96'],
        25 => ['Vaca', '97', '98', '99', '00']
    ];

    $centena = intval($numeroCentena);

    foreach ($bichos as $grupo => $animais) {
        if (in_array(str_pad($centena, 2, '0', STR_PAD_LEFT), $animais)) {
            return $grupo;
        }
    }

    return 1;
}
function checkCE($data){
$expd = explode("-", $data);
 $newdata = $expd[2] . '/' . $expd[1] . '/' . $expd[0];
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, 'https://api.spotbicho.com/api/games/jogodobicho/world-results?date='.$newdata.'&state=CE');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

curl_setopt($ch, CURLOPT_ENCODING, 'gzip, deflate');

$headers = array();
$headers[] = 'Authority: api.spotbicho.com';
$headers[] = 'Accept: application/json, text/plain, */*';
$headers[] = 'Accept-Language: pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7';
$headers[] = 'Origin: https://spotbicho.com';
$headers[] = 'Referer: https://spotbicho.com/';
$headers[] = 'Sec-Fetch-Dest: empty';
$headers[] = 'Sec-Fetch-Mode: cors';
$headers[] = 'Sec-Fetch-Site: same-site';
$headers[] = 'User-Agent: Mozilla/5.0 (iPhone; CPU iPhone OS 16_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.6 Mobile/15E148 Safari/604.1';
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

 $dados = curl_exec($ch);
   // Decodificar os dados JSON para PHP array
$dados_decodificados = json_decode($dados, true);

// Preparar um array para os resultados formatados
$resultados_formatados = [];

foreach ($dados_decodificados as $data) {
    if (!empty($data['placement'][0])) {
        $resultado = [
            'campo_resultado_ident' => mt_rand(10000, 99999), // ID de resultado fictício
            'campo_resultado_primeira_colocacao' => $data['placement'][0],
            'campo_resultado_segunda_colocacao' => $data['placement'][1],
            'campo_resultado_terceira_colocacao' => $data['placement'][2],
            'campo_resultado_quarta_colocacao' => $data['placement'][3],
            'campo_resultado_quinta_colocacao' => $data['placement'][4],
            'campo_resultado_sexta_colocacao' => $data['placement'][5],
            'campo_resultado_setima_colocacao' => $data['placement'][6],
            'campo_resultado_primeiro_grupo' => encontrarNumeroCentena(substr($data['placement'][0], -2)),
            'campo_resultado_segundo_grupo' => encontrarNumeroCentena(substr($data['placement'][1], -2)),
            'campo_resultado_terceiro_grupo' => encontrarNumeroCentena(substr($data['placement'][2], -2)),
            'campo_resultado_quarto_grupo' => encontrarNumeroCentena(substr($data['placement'][3], -2)),
            'campo_resultado_quinto_grupo' => encontrarNumeroCentena(substr($data['placement'][4], -2)),
            'campo_resultado_sexto_grupo' => encontrarNumeroCentena(substr($data['placement'][5], -2)),
            'campo_resultado_setimo_grupo' => encontrarNumeroCentena(substr($data['placement'][6], -2)),
            'campo_resultado_primeiro_animal' => animalFromNumber(encontrarNumeroCentena(substr($data["placement"][0], -2))),
            'campo_resultado_segundo_animal' => animalFromNumber(encontrarNumeroCentena(substr($data["placement"][1], -2))),
            'campo_resultado_terceiro_animal' => animalFromNumber(encontrarNumeroCentena(substr($data["placement"][2], -2))),
            'campo_resultado_quarto_animal' => animalFromNumber(encontrarNumeroCentena(substr($data["placement"][3], -2))),
            'campo_resultado_quinto_animal' => animalFromNumber(encontrarNumeroCentena(substr($data["placement"][4], -2))),
            'campo_resultado_sexto_animal' => animalFromNumber(encontrarNumeroCentena(substr($data["placement"][5], -2))),
            'campo_resultado_setimo_animal' => animalFromNumber(encontrarNumeroCentena(substr($data["placement"][6], -2))),
            'campo_loteria_descricao' => $data['state'] . '-' . str_pad($data['time'], 2, '0', STR_PAD_LEFT) . ':00'
        ];

        // Adicionar este resultado ao array de resultados formatados
        $resultados_formatados[] = $resultado;
    }
}

// Codificar os resultados formatados de volta para JSON
$resultados_json = json_encode($resultados_formatados, JSON_PRETTY_PRINT);
return $resultados_json;
}

// Função para derivar os animais dos números
function animalFromNumber($number)
{
    // Definição dos animais do jogo do bicho
    $animals = [
        "Avestruz", "Águia", "Burro", "Borboleta", "Cachorro", 
        "Cabra", "Carneiro", "Camelo", "Cobra", "Coelho", 
        "Cavalo", "Elefante", "Galo", "Gato", "Jacaré", 
        "Leão", "Macaco", "Porco", "Pavão", "Peru", 
        "Touro", "Tigre", "Urso", "Veado", "Vaca"
    ];
    
    return $animals[intval($number) - 1];
}

function verificarGanhador($tipoAposta, $palpite, $numerosSorteados)
{
    switch ($tipoAposta) {
        case "Grupo":
            return in_array($palpite, $numerosSorteados) ? "Ganhou no grupo!" : "Não ganhou no grupo.";
        case "Milhar":
            $num1 = intval($palpite / 10);
            $num2 = $palpite % 10;
            $numSort1 = intval($numerosSorteados[0] / 10);
            $numSort2 = $numerosSorteados[0] % 10;
            return ($num1 === $numSort1 && $num2 === $numSort2) ? "Ganhou na milhar!" : "Não ganhou na milhar.";
        case "Milhar Centena":
            // Lógica para Milhar Centena
            break;
        case "Milhar Combinada":
            // Lógica para Milhar Combinada
            break;
        case "Centena":
            // Lógica para Centena
            break;
        case "Centena Combinada":
            // Lógica para Centena Combinada
            break;
        case "Dezena":
            // Lógica para Dezena
            break;
        case "Dezena Combinada":
            // Lógica para Dezena Combinada
            break;
        case "Terno de Dezena":
            // Lógica para Terno de Dezena
            break;
        case "Duque de Dezena":
            // Lógica para Duque de Dezena
            break;
        case "Terno de Grupo":
            // Lógica para Terno de Grupo
            break;
        case "Dupla de Grupo":
            // Lógica para Dupla de Grupo
            break;
        case "Passe":
            // Lógica para Passe
            break;
        case "Passe Vai e Vem":
            // Lógica para Passe Vai e Vem
            break;
        case "Quina de Grupo":
            // Lógica para Quina de Grupo
            break;
        case "Quadra de Grupo":
            // Lógica para Quadra de Grupo
            break;
        case "Terno de Dezena Combinado":
            // Lógica para Terno de Dezena Combinado
            break;
        case "Duque de Dezena Combinado":
            // Lógica para Duque de Dezena Combinado
            break;
        case "Terno de Grupo Combinado":
            // Lógica para Terno de Grupo Combinado
            break;
        case "Dupla de Grupo Combinado":
            // Lógica para Dupla de Grupo Combinado
            break;
        case "Quina de Grupo Combinado":
            // Lógica para Quina de Grupo Combinado
            break;
        case "Quadra de Grupo Combinado":
            // Lógica para Quadra de Grupo Combinado
            break;
        default:
            return "Tipo de aposta inválido";
    }
}
function obterGrupoPorIdentificador($identificador)
{
     $json = '[{"campo_nome_grupo_loteria":"L- LotoPix","campo_loterias":[{"campo_loteria_ident":40,"campo_loteria_descricao":"PIX-01:00","campo_loteria_horario":"01:00:00","campo_loteria_sigla":"PIX01","campo_loteria_grupo":12},{"campo_loteria_ident":41,"campo_loteria_descricao":"PIX-02:00","campo_loteria_horario":"02:00:00","campo_loteria_sigla":"PIX02","campo_loteria_grupo":12},{"campo_loteria_ident":42,"campo_loteria_descricao":"PIX-03:00","campo_loteria_horario":"03:00:00","campo_loteria_sigla":"PIX03","campo_loteria_grupo":12},{"campo_loteria_ident":43,"campo_loteria_descricao":"PIX-04:00","campo_loteria_horario":"04:00:00","campo_loteria_sigla":"PIX04","campo_loteria_grupo":12},{"campo_loteria_ident":44,"campo_loteria_descricao":"PIX-05:00","campo_loteria_horario":"05:00:00","campo_loteria_sigla":"PIX05","campo_loteria_grupo":12},{"campo_loteria_ident":45,"campo_loteria_descricao":"PIX-06:00","campo_loteria_horario":"06:00:00","campo_loteria_sigla":"PIX06","campo_loteria_grupo":12},{"campo_loteria_ident":46,"campo_loteria_descricao":"PIX-07:00","campo_loteria_horario":"07:00:00","campo_loteria_sigla":"PIX07","campo_loteria_grupo":12},{"campo_loteria_ident":47,"campo_loteria_descricao":"PIX-08:00","campo_loteria_horario":"08:00:00","campo_loteria_sigla":"PIX08","campo_loteria_grupo":12},{"campo_loteria_ident":48,"campo_loteria_descricao":"PIX-09:00","campo_loteria_horario":"09:00:00","campo_loteria_sigla":"PIX09","campo_loteria_grupo":12},{"campo_loteria_ident":49,"campo_loteria_descricao":"PIX-10:00","campo_loteria_horario":"10:00:00","campo_loteria_sigla":"PIX10","campo_loteria_grupo":12},{"campo_loteria_ident":50,"campo_loteria_descricao":"PIX-11:00","campo_loteria_horario":"11:00:00","campo_loteria_sigla":"PIX11","campo_loteria_grupo":12},{"campo_loteria_ident":51,"campo_loteria_descricao":"PIX-12:00","campo_loteria_horario":"12:00:00","campo_loteria_sigla":"PIX12","campo_loteria_grupo":12},{"campo_loteria_ident":52,"campo_loteria_descricao":"PIX-13:00","campo_loteria_horario":"13:00:00","campo_loteria_sigla":"PIX13","campo_loteria_grupo":12},{"campo_loteria_ident":53,"campo_loteria_descricao":"PIX-14:00","campo_loteria_horario":"14:00:00","campo_loteria_sigla":"PIX14","campo_loteria_grupo":12},{"campo_loteria_ident":54,"campo_loteria_descricao":"PIX-15:00","campo_loteria_horario":"15:00:00","campo_loteria_sigla":"PIX15","campo_loteria_grupo":12},{"campo_loteria_ident":55,"campo_loteria_descricao":"PIX-16:00","campo_loteria_horario":"16:00:00","campo_loteria_sigla":"PIX16","campo_loteria_grupo":12},{"campo_loteria_ident":56,"campo_loteria_descricao":"PIX-17:00","campo_loteria_horario":"17:00:00","campo_loteria_sigla":"PIX17","campo_loteria_grupo":12},{"campo_loteria_ident":57,"campo_loteria_descricao":"PIX-18:00","campo_loteria_horario":"18:00:00","campo_loteria_sigla":"PIX18","campo_loteria_grupo":12},{"campo_loteria_ident":58,"campo_loteria_descricao":"PIX-19:00","campo_loteria_horario":"19:00:00","campo_loteria_sigla":"PIX19","campo_loteria_grupo":12},{"campo_loteria_ident":59,"campo_loteria_descricao":"PIX-20:00","campo_loteria_horario":"20:00:00","campo_loteria_sigla":"PIX20","campo_loteria_grupo":12},{"campo_loteria_ident":60,"campo_loteria_descricao":"PIX-21:00","campo_loteria_horario":"21:00:00","campo_loteria_sigla":"PIX21","campo_loteria_grupo":12},{"campo_loteria_ident":61,"campo_loteria_descricao":"PIX-22:00","campo_loteria_horario":"22:00:00","campo_loteria_sigla":"PIX22","campo_loteria_grupo":12},{"campo_loteria_ident":62,"campo_loteria_descricao":"PIX-23:00","campo_loteria_horario":"23:00:00","campo_loteria_sigla":"PIX23","campo_loteria_grupo":12},{"campo_loteria_ident":65,"campo_loteria_descricao":"PIX-23:50","campo_loteria_horario":"23:50:00","campo_loteria_sigla":"PIX00","campo_loteria_grupo":12}]},{"campo_nome_grupo_loteria":"L-Rio de Janeiro","campo_loterias":[{"campo_loteria_ident":6,"campo_loteria_descricao":"PTM-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"RJ11","campo_loteria_grupo":2},{"campo_loteria_ident":3,"campo_loteria_descricao":"PT-14:00","campo_loteria_horario":"13:55:00","campo_loteria_sigla":"RJ14","campo_loteria_grupo":2},{"campo_loteria_ident":7,"campo_loteria_descricao":"PTV-16:00","campo_loteria_horario":"15:55:00","campo_loteria_sigla":"RJ16","campo_loteria_grupo":2},{"campo_loteria_ident":4,"campo_loteria_descricao":"PTN-18:00","campo_loteria_horario":"17:55:00","campo_loteria_sigla":"RJ18","campo_loteria_grupo":2},{"campo_loteria_ident":5,"campo_loteria_descricao":"CRJ-21:05","campo_loteria_horario":"21:00:00","campo_loteria_sigla":"RJ21","campo_loteria_grupo":2}]},{"campo_nome_grupo_loteria":"L-Goiás","campo_loterias":[{"campo_loteria_ident":106,"campo_loteria_descricao":"LK-07:20","campo_loteria_horario":"07:10:00","campo_loteria_sigla":"LK07","campo_loteria_grupo":4},{"campo_loteria_ident":107,"campo_loteria_descricao":"LK-09:20","campo_loteria_horario":"09:10:00","campo_loteria_sigla":"LK09","campo_loteria_grupo":4},{"campo_loteria_ident":13,"campo_loteria_descricao":"LK-11:20","campo_loteria_horario":"11:10:00","campo_loteria_sigla":"LK11","campo_loteria_grupo":4},{"campo_loteria_ident":14,"campo_loteria_descricao":"LK-14:20","campo_loteria_horario":"14:10:00","campo_loteria_sigla":"LK14","campo_loteria_grupo":4},{"campo_loteria_ident":15,"campo_loteria_descricao":"LK-16:20","campo_loteria_horario":"16:10:00","campo_loteria_sigla":"LK16","campo_loteria_grupo":4},{"campo_loteria_ident":16,"campo_loteria_descricao":"LK-18:20","campo_loteria_horario":"18:10:00","campo_loteria_sigla":"LK18","campo_loteria_grupo":4},{"campo_loteria_ident":17,"campo_loteria_descricao":"LK-21:20","campo_loteria_horario":"21:10:00","campo_loteria_sigla":"LK21","campo_loteria_grupo":4},{"campo_loteria_ident":108,"campo_loteria_descricao":"LK-23:20","campo_loteria_horario":"23:10:00","campo_loteria_sigla":"LK23","campo_loteria_grupo":4}]},{"campo_nome_grupo_loteria":"L-Nacional","campo_loterias":[{"campo_loteria_ident":66,"campo_loteria_descricao":"LN-02:00","campo_loteria_horario":"01:50:00","campo_loteria_sigla":"LN02","campo_loteria_grupo":5},{"campo_loteria_ident":27,"campo_loteria_descricao":"LN-08:00","campo_loteria_horario":"07:50:00","campo_loteria_sigla":"LN08","campo_loteria_grupo":5},{"campo_loteria_ident":18,"campo_loteria_descricao":"LN-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"LN10","campo_loteria_grupo":5},{"campo_loteria_ident":19,"campo_loteria_descricao":"LN-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"LN12","campo_loteria_grupo":5},{"campo_loteria_ident":20,"campo_loteria_descricao":"LN-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"LN15","campo_loteria_grupo":5},{"campo_loteria_ident":21,"campo_loteria_descricao":"LN-17:00","campo_loteria_horario":"16:50:00","campo_loteria_sigla":"LN17","campo_loteria_grupo":5},{"campo_loteria_ident":22,"campo_loteria_descricao":"LN-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"LN20","campo_loteria_grupo":5},{"campo_loteria_ident":23,"campo_loteria_descricao":"LN-23:00","campo_loteria_horario":"22:50:00","campo_loteria_sigla":"LN23","campo_loteria_grupo":5}]},{"campo_nome_grupo_loteria":"L-Bahia","campo_loterias":[{"campo_loteria_ident":68,"campo_loteria_descricao":"BA-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"BA10","campo_loteria_grupo":13},{"campo_loteria_ident":69,"campo_loteria_descricao":"BA-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"BA12","campo_loteria_grupo":13},{"campo_loteria_ident":70,"campo_loteria_descricao":"BA-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"BA15","campo_loteria_grupo":13},{"campo_loteria_ident":71,"campo_loteria_descricao":"BA-19:00","campo_loteria_horario":"18:50:00","campo_loteria_sigla":"BA19 ","campo_loteria_grupo":13},{"campo_loteria_ident":72,"campo_loteria_descricao":"BA-21:00","campo_loteria_horario":"20:50:00","campo_loteria_sigla":"BA21","campo_loteria_grupo":13}]},{"campo_nome_grupo_loteria":"L-Bahia Maluca","campo_loterias":[{"campo_loteria_ident":73,"campo_loteria_descricao":"MBA-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"MBA10","campo_loteria_grupo":14},{"campo_loteria_ident":74,"campo_loteria_descricao":"MBA-12:00","campo_loteria_horario":"11:50:00","campo_loteria_sigla":"MBA12","campo_loteria_grupo":14},{"campo_loteria_ident":75,"campo_loteria_descricao":"MBA-15:00","campo_loteria_horario":"14:50:00","campo_loteria_sigla":"MBA15","campo_loteria_grupo":14},{"campo_loteria_ident":76,"campo_loteria_descricao":"MBA-19:00","campo_loteria_horario":"18:50:00","campo_loteria_sigla":"MBA19 ","campo_loteria_grupo":14},{"campo_loteria_ident":77,"campo_loteria_descricao":"MBA-21:00","campo_loteria_horario":"20:50:00","campo_loteria_sigla":"MBA21","campo_loteria_grupo":14}]},{"campo_nome_grupo_loteria":"L-São Paulo","campo_loterias":[{"campo_loteria_ident":78,"campo_loteria_descricao":"SP-10:00","campo_loteria_horario":"09:50:00","campo_loteria_sigla":"SP10","campo_loteria_grupo":6},{"campo_loteria_ident":79,"campo_loteria_descricao":"SP-13:00","campo_loteria_horario":"12:50:00","campo_loteria_sigla":"SP13","campo_loteria_grupo":6},{"campo_loteria_ident":80,"campo_loteria_descricao":"SP-15:20","campo_loteria_horario":"15:00:00","campo_loteria_sigla":"SP15","campo_loteria_grupo":6},{"campo_loteria_ident":109,"campo_loteria_descricao":"SP-17:20","campo_loteria_horario":"17:00:00","campo_loteria_sigla":"SP17","campo_loteria_grupo":6},{"campo_loteria_ident":85,"campo_loteria_descricao":"SP-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"SP20","campo_loteria_grupo":6}]},{"campo_nome_grupo_loteria":"L-ParaTodos - PB","campo_loterias":[{"campo_loteria_ident":110,"campo_loteria_descricao":"PB-09:45","campo_loteria_horario":"09:35:00","campo_loteria_sigla":"PB09","campo_loteria_grupo":15},{"campo_loteria_ident":115,"campo_loteria_descricao":"PB-20:00","campo_loteria_horario":"19:50:00","campo_loteria_sigla":"PB20","campo_loteria_grupo":15}]},{"campo_nome_grupo_loteria":"L-Lotep - PB","campo_loterias":[{"campo_loteria_ident":111,"campo_loteria_descricao":"PB-10:45","campo_loteria_horario":"10:35:00","campo_loteria_sigla":"PB10","campo_loteria_grupo":7},{"campo_loteria_ident":112,"campo_loteria_descricao":"PB-12:45","campo_loteria_horario":"12:35:00","campo_loteria_sigla":"PB12","campo_loteria_grupo":7},{"campo_loteria_ident":113,"campo_loteria_descricao":"PB-15:45","campo_loteria_horario":"15:35:00","campo_loteria_sigla":"PB15","campo_loteria_grupo":7},{"campo_loteria_ident":114,"campo_loteria_descricao":"PB-18:00","campo_loteria_horario":"17:50:00","campo_loteria_sigla":"PB18","campo_loteria_grupo":7}]},{"campo_nome_grupo_loteria":"L-Minas Gerais","campo_loterias":[{"campo_loteria_ident":81,"campo_loteria_descricao":"UNI-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"MG11","campo_loteria_grupo":9},{"campo_loteria_ident":35,"campo_loteria_descricao":"ALV-12:00","campo_loteria_horario":"11:35:00","campo_loteria_sigla":"MG12","campo_loteria_grupo":9},{"campo_loteria_ident":36,"campo_loteria_descricao":"DIA-15:00","campo_loteria_horario":"14:35:00","campo_loteria_sigla":"MG15","campo_loteria_grupo":9},{"campo_loteria_ident":38,"campo_loteria_descricao":"NOITE-19:00","campo_loteria_horario":"18:35:00","campo_loteria_sigla":"MG19","campo_loteria_grupo":9}]},{"campo_nome_grupo_loteria":"L-RSul","campo_loterias":[{"campo_loteria_ident":116,"campo_loteria_descricao":"RS-14:00","campo_loteria_horario":"13:50:00","campo_loteria_sigla":"RS14","campo_loteria_grupo":10},{"campo_loteria_ident":117,"campo_loteria_descricao":"RS-18:00","campo_loteria_horario":"17:50:00","campo_loteria_sigla":"RS18","campo_loteria_grupo":10}]},{"campo_nome_grupo_loteria":"L-Lotece - CE","campo_loterias":[{"campo_loteria_ident":118,"campo_loteria_descricao":"CE-11:00","campo_loteria_horario":"10:55:00","campo_loteria_sigla":"CE11","campo_loteria_grupo":8},{"campo_loteria_ident":119,"campo_loteria_descricao":"CE-14:00","campo_loteria_horario":"13:55:00","campo_loteria_sigla":"CE14","campo_loteria_grupo":8},{"campo_loteria_ident":120,"campo_loteria_descricao":"CE-19:00","campo_loteria_horario":"18:55:00","campo_loteria_sigla":"CE19","campo_loteria_grupo":8}]}]';

    $data = json_decode($json, true);

    foreach ($data as $grupo) {
        foreach ($grupo['campo_loterias'] as $loteria) {
            if ($loteria['campo_loteria_ident'] === $identificador) {
                return $loteria['campo_loteria_grupo'];
            }
        }
    }

    return null; // Se não encontrar nenhum correspondente
}
function passouHorario($horario)
{
    $horario_para_timestamp = strtotime($horario);
    $agora_timestamp = time(); // Obtém o timestamp atual

    if ($horario_para_timestamp < $agora_timestamp) {
        return true;
    } else {
        return false;
    }
}
function check($data, $loteria, $loterian, $palpite, $tipo, $colocacao)
{
    $lt = obterGrupoPorIdentificador($loteria);
    $consulta = checkResult($data, $lt, $loterian);
    $json = json_encode($consulta);
    $premios = getPremios($json);
    $resultados = selecionarPremios($premios, $colocacao);
    if (strpos($palpite, ",")) {
        $palpite = explode(",", $palpite);
    }
    switch ($tipo) {
        case 'G':
            return verifica_grupo($resultados, $palpite);
            break;
        case 'M':
            return verifica_milhar($resultados, $palpite);
            break;
        case 'MC':
            return verifica_milhar_centena($resultados, $palpite);
            break;
        case 'C':
            return verifica_centena($resultados, $palpite);
            break;
        case 'DZ':
            return verifica_dezena($resultados, $palpite);
            break;
        case 'TDZ':
            return verifica_terno_dezena($resultados, $palpite);
            break;
        case 'DDZ':
            return verifica_duque_dezena($resultados, $palpite);
            break;
        case 'TG':
            return verifica_terno_grupo($resultados, $palpite);
            break;
        case 'DG':
            return verifica_duque_grupo($resultados, $palpite);
            break;
        case 'PAS':
            return verifica_passe($resultados, $palpite);
            break;
        case 'PVV':
            return verifica_passevv($resultados, $palpite);
            break;
        case 'QG5':
            return verifica_quina_grupo($resultados, $palpite);
            break;
        case 'QG':
            return verifica_quadra_grupo($resultados, $palpite);
            break;

        default:
            return verifica_grupo($resultados, $palpite);
            break;
    }
}
