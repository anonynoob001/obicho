<?php

namespace app\controllers;

use app\framework\classes\Auth;
use app\framework\classes\Cache;
use app\framework\database\Connection;

class PixController
{
    public function index()
    {

        Auth::check("auth");
        view('pagamento_home', ['title' => 'Página de Pagamento']);
    }
    public function gerarpix($plano)
    {

        Auth::check("auth");

        if (isset($_SESSION['naopago'])) {
            redirect("/pagamento");
            exit;
        }
        switch ($plano) {
            case '1':
                $this->gpix(20);
                break;
            case '2':
                $this->gpix(50);
                break;
            case '3':
                $this->gpix(150);
                break;
            case '4':
                $this->gpix(300);
                break;
            default:
                $this->gpix(20);
                break;
        }
    }
    
    public function gerarpixpost()
    {

        Auth::check("auth");

        if (isset($_SESSION['naopago'])) {
            redirect("/pagamento");
            exit;
        }
        if (isset($_POST['plano'])){
            $plano = intval($_POST['plano']) . "";
        } else {
            $plano = "1";
        }
        switch ($plano) {
            case '1':
                $this->gpix(20);
                break;
            case '2':
                $this->gpix(50);
                break;
            case '3':
                $this->gpix(100);
                break;
            case '4':
                $this->gpix(200);
                break;
            default:
                $this->gpix(20);
                break;
        }
    }
    public function teste()
    {

        Auth::check("auth");
        $preco = 3;
        if ($preco < 2){
            
            echo json_encode(array('success' => false, 'text' => 'Valor inferior ao mínimo que e R$ 2!'));
            exit;
        }
      echo  $response_dados = gerarPix($preco);
        $base64_qr_code = getStr($response_dados, '"base64_qr_code":"', '"');
        $copiacola = getStr($response_dados, '"qr_copiar_colar":"', '"');
        $txid = getStr($response_dados, '"txid":"', '"');
        $_SESSION['qrcodelink'] = $base64_qr_code;
        $_SESSION['copiaecola'] = $copiacola;
        $_SESSION['txid'] = $txid;
        $_SESSION['naopago'] = $txid;
        $_SESSION['valor'] = $preco;
        $uid = $_SESSION['user']->id;
        $datee = strtotime("now");
        $pdo = Connection::getConnection();

        $sql = $pdo->prepare("UPDATE `users` set `lastchave` = ? WHERE `users`.`id` = ?;");
        $sql->execute(array($txid, $uid));
        $stmt = $pdo->prepare("INSERT INTO `buys` (`iduser`, `codcompra`, `descricao`, `preco`, `valor`, `status`, `data`) VALUES (?, ?, ?, ?, ?, 'Aguardandando Pagamento', ?);");
        $stmt->execute(array($uid, $txid, "$preco creditos por $preco R$", $preco, $preco, $datee));
        echo json_encode(array("success"=> true, "qrcode" => $base64_qr_code, "copiaecola" => $copiacola, "txid" => $txid, "valor" => $preco));
    }
    public function personalizado()
    {

        Auth::check("auth");
		$valor = $_POST['valor'];
		$preco = filter_var($valor, FILTER_SANITIZE_NUMBER_FLOAT);
		if (!isset($_POST['valor'])){
		
            echo json_encode(array('success' => false, 'text' => 'Valor invalido tente novamente!'));
			exit;
		}
		if ($preco < 2){
			
            echo json_encode(array('success' => false, 'text' => 'Valor inferior ao mínimo que e R$ 2!'));
			exit;
		}
        $response_dados = gerarPix($preco);
        $base64_qr_code = getStr($response_dados, '"base64_qr_code":"', '"');
        $copiacola = getStr($response_dados, '"qr_copiar_colar":"', '"');
        $txid = getStr($response_dados, '"txid":"', '"');
        $_SESSION['qrcodelink'] = $base64_qr_code;
        $_SESSION['copiaecola'] = $copiacola;
        $_SESSION['txid'] = $txid;
        $_SESSION['naopago'] = $txid;
        $_SESSION['valor'] = $preco;
        $uid = $_SESSION['user']->id;
        $datee = strtotime("now");
        $pdo = Connection::getConnection();

        $sql = $pdo->prepare("UPDATE `users` set `lastchave` = ? WHERE `users`.`id` = ?;");
        $sql->execute(array($txid, $uid));
        $stmt = $pdo->prepare("INSERT INTO `buys` (`iduser`, `codcompra`, `descricao`, `preco`, `valor`, `status`, `data`) VALUES (?, ?, ?, ?, ?, 'Aguardandando Pagamento', ?);");
        $stmt->execute(array($uid, $txid, "$preco creditos por $preco R$", $preco, $preco, $datee));
        echo json_encode(array("success"=> true, "qrcode" => $base64_qr_code, "copiaecola" => $copiacola, "txid" => $txid, "valor" => $preco));
    }
    public function gpix($preco)
    {

        Auth::check("auth");
        $response_dados = gerarPix($preco);
        $base64_qr_code = getStr($response_dados, '"base64_qr_code":"', '"');
        $copiacola = getStr($response_dados, '"qr_copiar_colar":"', '"');
        $txid = getStr($response_dados, '"txid":"', '"');
        $_SESSION['qrcodelink'] = $base64_qr_code;
        $_SESSION['copiaecola'] = $copiacola;
        $_SESSION['txid'] = $txid;
        $_SESSION['naopago'] = $txid;
        $_SESSION['valor'] = $preco;
        $uid = $_SESSION['user']->id;
        $datee = strtotime("now");
        $pdo = Connection::getConnection();

        $sql = $pdo->prepare("UPDATE `users` set `lastchave` = ? WHERE `users`.`id` = ?;");
        $sql->execute(array($txid, $uid));
        $stmt = $pdo->prepare("INSERT INTO `buys` (`iduser`, `codcompra`, `descricao`, `preco`, `valor`, `status`, `data`) VALUES (?, ?, ?, ?, ?, 'Aguardandando Pagamento', ?);");
        $stmt->execute(array($uid, $txid, "$preco creditos por $preco R$", $preco, $preco, $datee));
        echo json_encode(array("qrcode" => $base64_qr_code, "copiaecola" => $copiacola, "txid" => $txid, "valor" => $preco));
    }
    public function consultar()
    {

        Auth::check("auth");
        $pdo = Connection::getConnection();
        $txid = $_SESSION["txid"];
		$txid = str_replace('"', "", $txid);
        $response_dados = consultarPix($txid);
        $status = getStr($response_dados, '"mensagem":"', '"');
        $_SESSION['pago'] = false;
        if (strpos($status, "Aguardando pagamento.") !== false) {
            echo "NAO PAGO";
        } else if (strpos($status, "Pagamento recebido") !== false) {

            $stmt = $pdo->prepare("SELECT * FROM `chaves` WHERE `chave` LIKE ?");
            $stmt->execute([$txid]);
            $chave = $stmt->fetch();
            if (!$chave) {
                    unset($_SESSION['naopago']);
                    $_SESSION['pago'] = true;
                    $valor = $_SESSION['valor'];
                    $stmt = $pdo->prepare("INSERT INTO chaves (`chave`, `valor`, `ativa`) VALUES (?, ?, '0')");
                    $stmt->execute(array($txid, $valor));

                    $usaurioname = $_SESSION["user"]->usuario;
                    $hcompra = time();
                    $action = "O usuario $usaurioname recarregou $valor R$ - $txid";
                    $sqsqllllll = $pdo->prepare("INSERT INTO `historico` (`acao`, `horario`) VALUES (:acao, :horario);");
                    $sqsqllllll->bindParam(":acao", $action);
                    $sqsqllllll->bindParam(":horario", $hcompra);
                    $sqsqllllll->execute();
                    $stmt = $pdo->prepare("UPDATE `buys` SET `status` = 'Pago' WHERE `buys`.`codcompra` = ?;");
                    $stmt->execute([$txid]);
                 
                    echo "PAGO";
            } else {

                echo "PAGO";
            }
        }
    }
    public static function consultarchave()
    {

        Auth::check("auth");

         $txid = $_SESSION['user']->lastchave;
		 $txid = str_replace('"', "", $txid);
        $pdo = Connection::getConnection();
        $response_dados = consultarPix($txid);

        $status = getStr($response_dados, '"mensagem":"', '"');
		$valor = getStr($response_dados, '"valor":', '}');

        $_SESSION['pago'] = false;
        if (strpos($status, "Aguardando pagamento.") !== false) {
            return redirect("/dashboard");
        } else if (strpos($status, "Pagamento recebido") !== false) {
            $pago = (isset($_SESSION['pago'])) ? $_SESSION['pago'] : null;
            if ($pago == null || $pago == false) {
                unset($_SESSION['naopago']);
                $_SESSION['pago'] = true;

                $stmt = $pdo->prepare("SELECT * FROM `bonus` WHERE `id` LIKE ?");
                $stmt->execute([1]);
                $config = $stmt->fetch();
                if ($config->ativo == 1 || $config->ativo == "1") {
                    $valorr = $valor;
                    $porcent = $config->porcentagem;
                    $totalporcent = 100;
                    $total = $porcent / $totalporcent;

                    $resultado = $total * $valorr;
                    $creditos = $valorr + $resultado;
                } else {
                    $creditos = $valor;
                }

                if (isset($_SESSION['user']->ref)) {
                    if ($_SESSION['user']->ref !== "0" && $_SESSION['user']->ref !== "" && $_SESSION['user']->ref !== 0) {
                        $cvalor = $creditos / 100 * 30;
                        $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ? WHERE `users`.`refcode` = ?;");
                        $resultado = $sql->execute(array($cvalor, $_SESSION['user']->ref));
                    }
                }
                $sql = $pdo->prepare("INSERT INTO `giftcard`(`valor`, `gift`) VALUES (?, ?)");
                $sql->execute(array($creditos, $txid));
                $usaurioname = $_SESSION["user"]->usuario;
                $hcompra = time();
                $action = "O usuario $usaurioname recarregou $valor R$ - $txid";
                $sqsqllllll = $pdo->prepare("INSERT INTO `historico` (`acao`, `horario`) VALUES (:acao, :horario);");
                $sqsqllllll->bindParam(":acao", $action);
                $sqsqllllll->bindParam(":horario", $hcompra);
                $sqsqllllll->execute();
                $stmt = $pdo->prepare("UPDATE `buys` SET `status` = 'Concluido' WHERE `buys`.`codcompra` = ?;");
                $stmt->execute([$txid]);
                if ($stmt) {

                    $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Pagamento confirmado, resgate seu giftcard: ' . $txid . ', Valor: ' . $creditos . '!');
                    return redirect("/dashboard");
                } else {
                    return redirect("/dashboard");
                }
            } else {
                return redirect("/dashboard");
            }
        } else {
            return redirect("/dashboard");
        }
    }
    public static function consultarpagamento($id)
    {

        Auth::check("auth");
        $pdo = Connection::getConnection();
        $idu = $_SESSION['user']->id;
        $stmt = $pdo->prepare("SELECT * FROM `buys` WHERE `id` LIKE ? and iduser = ?");
        $stmt->execute(array($id, $idu));
        $pagamento = $stmt->fetch();
         $txid = $pagamento->codcompra;
		 $txid = str_replace('"', "", $txid);
        if ($pagamento->status !== "Concluido") {
            $response_dados = consultarPix($txid);
            $status = getStr($response_dados, '"mensagem":"', '"');
            $valor = getStr($response_dados, '"valor":', '}');

            if (strpos($status, "Aguardando pagamento.") !== false) {
                $_SESSION['flashmsg'] = array('type' => "warning", 'text' => 'Não foi possivel confirmar seu pagamento, status: Aguardando Pagamento!');
                return redirect("/recargas");
            } else if (strpos($status, "Pagamento recebido") !== false) {
                unset($_SESSION['naopago']);
                $_SESSION['pago'] = true;

                $stmt = $pdo->prepare("SELECT * FROM `bonus` WHERE `id` LIKE ?");
                $stmt->execute([1]);
                $config = $stmt->fetch();
                if ($config->ativo == 1 || $config->ativo == "1") {
                    $valorr = $valor;
                    $porcent = $config->porcentagem;
                    $totalporcent = 100;
                    $total = $porcent / $totalporcent;

                    $resultado = $total * $valorr;
                    $creditos = $valorr + $resultado;
                } else {
                    $creditos = $valor;
                }
                $stmt = $pdo->prepare("SELECT * FROM `giftcard` WHERE `gift` LIKE ?");
                $stmt->execute([$txid]);
                $gift = $stmt->fetch();
                $stmt = $pdo->prepare("SELECT * FROM `chaves` WHERE `chave` LIKE ?");
                $stmt->execute([$txid]);
                $chave = $stmt->fetch();
                if (!$gift && !$chave) {

                if (isset($_SESSION['user']->ref)) {
                    if ($_SESSION['user']->ref !== "0" && $_SESSION['user']->ref !== "" && $_SESSION['user']->ref !== 0) {
                        $cvalor = $creditos / 100 * 30;
                        $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ? WHERE `users`.`refcode` = ?;");
                        $resultado = $sql->execute(array($cvalor, $_SESSION['user']->ref));
                    }
                }

                    if ($_SESSION['user']->recharges == 0 || $_SESSION['user']->recharges == "0") {
                        if ($creditos <= 100){
                        $creditos = $creditos * 2;
                        }
                        $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ?, `lastchave` = '0', `recharges` = recharges + 1, `recharges_amount` = recharges_amount + ? WHERE `users`.`id` = ?;");
                        $resultado = $sql->execute(array($creditos, $creditos, $idu));
                        
                    } else {
                        
                        $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ?, `lastchave` = '0', `recharges` = recharges + 1, `recharges_amount` = recharges_amount + ? WHERE `users`.`id` = ?;");
                        $resultado = $sql->execute(array($creditos, $creditos, $idu));
                    }
                    $usaurioname = $_SESSION["user"]->usuario;
                    $_SESSION["user"]->credits = $_SESSION["user"]->credits + $creditos;
                    $hcompra = time();
                    $action = "O usuario $usaurioname recarregou $valor R$ - $txid creditos já adicionados";
                    $sqsqllllll = $pdo->prepare("INSERT INTO `historico` (`acao`, `horario`) VALUES (:acao, :horario);");
                    $sqsqllllll->bindParam(":acao", $action);
                    $sqsqllllll->bindParam(":horario", $hcompra);
                    $sqsqllllll->execute();
                    $stmt = $pdo->prepare("UPDATE `buys` SET `status` = 'Concluido' WHERE `buys`.`codcompra` = ?;");
                    $stmt->execute([$txid]);
                    if ($stmt) {

                        $_SESSION['flashmsg'] = array('type' => "success", 'text' => 'Pagamento confirmado, seus creditos foram adicionas Valor: ' . $creditos . '!');
                        return redirect("/recargas");
                    } else {

                        $_SESSION['flashmsg'] = array('type' => "warning", 'text' => 'Não foi possivel confirmar seu pagamento, ocorreu um erro inteiro!');
                        return redirect("/recargas");
                    }
                } else {

                    $stmt = $pdo->prepare("UPDATE `buys` SET `status` = 'Concluido' WHERE `buys`.`codcompra` = ?;");
                    $stmt->execute([$txid]);
                    $_SESSION['flashmsg'] = array('type' => "warning", 'text' => 'Pagamento confirmado, mais seus creditos já foram ativados!');
                    return redirect("/recargas");
                }
            } else {

                $_SESSION['flashmsg'] = array('type' => "warning", 'text' => 'Não foi possivel confirmar seu pagamento, status: ' . $status . '!');
                return redirect("/recargas");
            }
        } else {

            $_SESSION['flashmsg'] = array('type' => "warning", 'text' => 'Pagamento confirmado, mais seus creditos já foram ativados!');
            return redirect("/recargas");
        }
    }
    public function check()
    {

        Auth::check("auth");
        $pdo = Connection::getConnection();
        $chaveativacao = $_SESSION['txid'];
        $stmt = $pdo->prepare("SELECT * FROM `chaves` WHERE chave = ?");
        $stmt->execute([$chaveativacao]);
        $row = $stmt->fetch();
        if (isset($row->valor)) {
            $creditos = $row->valor;
            $preco = $row->valor;
            $userid = $_SESSION['user']->id;
            $ativa = $row->ativa;
            $stmt = $pdo->prepare("SELECT * FROM `bonus` WHERE `id` LIKE ?");
            $stmt->execute([1]);
            $config = $stmt->fetch();
            if ($config->ativo == 1 || $config->ativo == "1") {
                $valorr = $preco;
                $porcent = $config->porcentagem;
                $totalporcent = 100;
                $total = $porcent / $totalporcent;

                $resultado = $total * $valorr;
                $creditos = $valorr + $resultado;
            }

            if ($ativa == 0 || $ativa == "0") {
                $sql = $pdo->prepare("UPDATE `chaves` SET `ativa` = '1' WHERE chave = ?");
                $resultado = $sql->execute([$chaveativacao]);
                $dataa = date('Y/d/m h:i:s');
                
                if ($_SESSION['user']->recharges == 0 || $_SESSION['user']->recharges == "0") {
                    if ($creditos <= 100){
                    $creditos = $creditos * 2;
                    }
                    $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ?, `lastchave` = '0', `recharges` = recharges + 1, `recharges_amount` = recharges_amount + ? WHERE `users`.`id` = ?;");
                    $resultado = $sql->execute(array($creditos, $creditos, $userid));
                    
                } else {
                    
                    $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ?, `lastchave` = '0', `recharges` = recharges + 1, `recharges_amount` = recharges_amount + ? WHERE `users`.`id` = ?;");
                    $resultado = $sql->execute(array($creditos, $creditos, $userid));
                }
                if (isset($_SESSION['user']->ref)) {
                    if ($_SESSION['user']->ref !== "0" && $_SESSION['user']->ref !== "" && $_SESSION['user']->ref !== 0) {
                        $cvalor = $creditos / 100 * 30;
                        $sql = $pdo->prepare("UPDATE `users` set `credits` = credits + ? WHERE `users`.`refcode` = ?;");
                        $resultado = $sql->execute(array($cvalor, $_SESSION['user']->ref));
                    }
                }

                if ($sql) {
                        
                    $stmt = $pdo->prepare("UPDATE `buys` SET `status` = 'Concluido' WHERE `buys`.`codcompra` = ?;");
                    $stmt->execute([$chaveativacao]);
                    $usaurioname = $_SESSION["user"]->usuario;
                    $hcompra = time();
                    $action = "O usuario $usaurioname ativou uma chave de creditos $creditos R$ - $chaveativacao";
                    $sqsqllllll = $pdo->prepare("INSERT INTO `historico` (`acao`, `horario`) VALUES (:acao, :horario);");
                    $sqsqllllll->bindParam(":acao", $action);
                    $sqsqllllll->bindParam(":horario", $hcompra);
                    $sqsqllllll->execute();
                    $user = $_SESSION['user'];
                    $user->credits = $user->credits + $creditos;
                    $_SESSION['user'] = $user;
                    echo "sucesso";
                } else {
                    echo 'Não foi possivel ativar essa chave!';
                }
            } else {
                echo 'Não foi possivel ativar essa chave, ela já foi usada!';
            }
        } else {
            echo  'Não foi possivel ativar essa chave, está chave não existe!';
        }
    }
    public function retirar(){
        Auth::check("auth");
        $pdo = Connection::getConnection();
        $userid = $_SESSION['user']->id;
        $creditos = $_POST['valor'];
        $creditos = filter_var($creditos, FILTER_SANITIZE_NUMBER_FLOAT);
        if ($_SESSION['user']->credits < $creditos){
            echo json_encode(array('success' => false, 'text' => 'Valor superior ao seu saldo!'));
            exit;
            }
            if ($_SESSION['user']->credits >= 20){
                echo json_encode(array('success' => false, 'text' => 'Você so pode sacar valores a cima de R$ 20!'));
                exit;
                }
            
            $sql = $pdo->prepare("UPDATE `users` set `credits` = credits - ? WHERE `users`.`id` = ?;");
            $sql->execute(array($creditos, $userid));
            $usaurioname = $_SESSION["user"]->usuario;
            $status = 0;
            $hcompra = time();
            $action = "O usuario $usaurioname efetuou uma retirada de $creditos R$";
            $sqsqllllll = $pdo->prepare("INSERT INTO `historico` (`acao`, `horario`) VALUES (:acao, :horario);");
            $sqsqllllll->bindParam(":acao", $action);
            $sqsqllllll->bindParam(":horario", $hcompra);
            $sqsqllllll->execute();
            $sqsqllllll = $pdo->prepare("INSERT INTO `retiradas` (`valor`, `usuario`, `status`, `chave`, `horario`) VALUES (:valor, :usuario, :status, :chave, :horario);");
            $sqsqllllll->bindParam(":valor", $creditos);
            $sqsqllllll->bindParam(":usuario", $usaurioname);
            $sqsqllllll->bindParam(":status", $status);
            $sqsqllllll->bindParam(":chave", $_SESSION['user']->cpf);
            $sqsqllllll->bindParam(":horario", $hcompra);
            $sqsqllllll->execute();
            $user = $_SESSION['user'];
            $user->credits = $user->credits - $creditos;
            $_SESSION['user'] = $user;
            
            echo json_encode(array('success' => true, 'text' => 'Seu saque foi efetuado!'));
            exit;
    }
    public function historico($tipo, $pagina){
        
        Auth::check("auth");
        $pdo = Connection::getConnection();
        $usaurioname = $_SESSION["user"]->usuario;
        $userid = $_SESSION["user"]->id;
        // Verifica se a solicitação é para depósitos ou saques
        if ($tipo === 'deposito') {
            $query = "SELECT * FROM buys where iduser = $userid LIMIT 10 OFFSET " . ($pagina - 1) * 10;
        } else {
            $query = "SELECT * FROM retiradas where usuario = '$usaurioname' LIMIT 10 OFFSET " . ($pagina - 1) * 10;
        }

        $result = $pdo->query($query);

        if ($result->rowCount() > 0) {
            $data = $result->fetchAll();
            echo json_encode($data);
        } else {
            echo json_encode([]);
        }

    }
    public function cancelar()
    {

        Auth::check("auth");
        $pdo = Connection::getConnection();
        $datee = strtotime("now");
        $txid = $_SESSION['txid'];
		$txid = str_replace('"', "", $txid);
        unset($_SESSION['naopago']);
        unset($_SESSION['txid']);
        unset($_SESSION['qrcodelink']);
        $stmt = $pdo->prepare("UPDATE buys SET status = 'Cancelado' where codcompra = ?");
        $stmt->execute([$txid]);
        return redirect("/recarregar");
    }

    
    public function concluirsaque($id)
    {

        Auth::check("auth");
        $pdo = Connection::getConnection();
      
        $stmt = $pdo->prepare("UPDATE retiradas SET status = 'Concluída' where id = ?");
        $stmt->execute([$id]);
        echo "true";
    }

    
    
    public function negarsaque($id)
    {

        Auth::check("auth");
        $pdo = Connection::getConnection();
      
        $stmt = $pdo->prepare("UPDATE retiradas SET status = 'Negada' where id = ?");
        $stmt->execute([$id]);
        echo "true";
    }
}
