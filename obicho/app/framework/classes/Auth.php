<?php
namespace app\framework\classes;

class Auth
{
    public static function check(string $type)
    {
        switch ($type) {
            case 'antiblock':
                if (checkantiblock($_SESSION['ref'])) {
                    return redirect('/login');
                }
            break;
            case 'auth':
                if (!isset($_SESSION['logged'])) {
                    return redirect('/');
                } else {
                    if ($_SESSION['user']->bloqueado == 1){
                        unset($_SESSION['user']);
                        return redirect('/');
                    }
                }
            break;
            case 'admin':
                if (!isset($_SESSION['adm'])) {
                    return redirect('/');
                }
            break;
            case 'google':
                if (!isset($_SESSION['google'])) {
                    return redirect('/verificar');
                }
            break;
            
            default:
                # code...
            break;
        }
    }
}
