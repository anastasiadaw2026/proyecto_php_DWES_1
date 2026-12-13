<?php
include_once "model/Usuario.php";

class Auth {

    public function getCurrentUserName() : ?string {
        return $_SESSION['user'] ?? null;
    }

    public function validateUserAllowed(?string $user, string $action) : bool {

        $ret = false;

        /*
        la lista de permisos por rol va en un array bidimensional asociativo, donde
        la clave primaria es el rol y la clave secundaria es la lista de páginas del rol
        quien se acaba de unir el invitado proque paar mi es mas facil administrarlo así que con nada
        */
        $permisos = [
            'todo' => ['showActionNotDefinedError', 'showMethodError', 'login', 'logout'],
            'invitado' => ['main', 'perfil', 'guardarPerfil'],
            'cliente' => ['main', 'perfil', 'guardarPerfil', 'subirAvatar',
                          'pedido', 'comprobarOfertas', 'finalizarPedido', 'mejoresClientes'],
            'administrador' => ['main', 'perfil', 'guardarPerfil', 'subirAvatar',
                                'pedido', 'comprobarOfertas', 'finalizarPedido', 'mejoresClientes',
                                'carta', 'anadirPlato', 'guardarCarta']
        ];

        if (in_array($action, $permisos["todo"])) {
            return true;
        }


        $rol = 'invitado';
        if(isset($user)) {
            try {
                $u = new Usuario();
                $userInfo = $u->getUserInfo($user);
                if(isset($userInfo['rol']) && isset($permisos[$userInfo['rol']])) {
                    $rol = $userInfo['rol'];
                }
            } catch (Throwable $e) {
                $rol = 'invitado';
            }
        }

        if(in_array($action, $permisos[$rol])) {
            $ret = true;
        }
        return $ret;
    }

    public function checkPermissions(array $params) : bool {
        $user = $params['user'] ?? '';
        $pass = $params['pass'] ?? '';

        $u = new Usuario();
        return $u->validateUserPass($user, $pass);
    }
}
?>
