<?php

namespace app\controllers;

use app\framework\classes\Auth;
use Sonata\GoogleAuthenticator\GoogleAuthenticator;

class TwofactoryController
{
    public function index()
    {
        Auth::check("auth");
        Auth::check("admin");
        if (1 == 0){
            $this->genqr();
        } else {
            $g = new GoogleAuthenticator();
            
        $secret = 'RVD22IGO75XRUKJO';
            view('verificar_home', ['title' => 'Página de Verificação', 'code' => $g->getCode($secret)]);
        }
    }
    public function genqr(){
        Auth::check("auth");
        Auth::check("admin");
        $user = $_SESSION['user'];
        $g = new GoogleAuthenticator();
        $secret = 'RVD22IGO75XRUKJO';
        $qrcode = '<img src="'.$g->getURL($user->usuario, 'lunnydev.com', $secret).'" />';
        view('qrcode_home', ['title' => 'Página de Verificação', 'qrcode' => $qrcode]);
    }

    public function verificar(){
        Auth::check("auth");
        Auth::check("admin");
        $g = new GoogleAuthenticator();
        $code = $_POST["codigo"];
        $secret = 'RVD22IGO75XRUKJO';
        if($g->checkCode($secret, $code)){
            $_SESSION['google'] = true;
            return redirect("/admin");
        }
        else{
            $_SESSION['flashmsg'] = array('type' => "error", 'text' => 'Codigo incorreto, verifique e tente novamente!');
            
           return redirect("/verificar");
        }
    }
}
