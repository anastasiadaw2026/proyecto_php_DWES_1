<?php

include_once "model/Usuario.php";
include_once "model/Menu.php";
include_once "model/Pedido.php";

class Controller {
    private ?string $userName;
    private array $params;
    private ?array $userInfo; // datos del usuario conectado (null si nadie está conectado)

    function __construct(?string $currentUserName, array $params=[]) {
        $this->userName = $currentUserName;
        $this->params = $params;
        $this->userInfo = $this->cargarUserInfo();
    }

    // busca en usuarios.json los datos del usuario de la sesión
    private function cargarUserInfo() : ?array {
        $ret = null;
        if ($this->userName !== null) {
            try {
                $u = new Usuario();
                $info = $u->getUserInfo($this->userName);
                if (!empty($info)) {
                    $ret = $info;
                }
            } catch (Throwable $e) {
                $ret = null;
            }
        }
        return $ret;
    }

    // devuelve un texto limpio de lo que llega del formulario (si no es texto devuelve '')
    private function texto(mixed $valor) : string {
        return is_string($valor) ? trim($valor) : '';
    }

    // página de error "de verdad" (solo para errores del sistema o acceso no permitido)
    private function paginaError(string $errorInfo) : void {
        $userInfo = $this->userInfo;
        $statusMsg = '';
        $errorMsg = '';
        include ('templates/t_error.php');
    }

    // ---------------- INICIO ----------------

    public function main() : void {
        $userInfo = $this->userInfo;
        $statusMsg = '';
        $errorMsg = '';
        include ('templates/t_landing.php');
    }

    public function showActionNotDefinedError() : void {
        $this->paginaError('Acción no definida');
    }

    public function showMethodError(string $methodName='') : void {
        $this->paginaError('Acción no encontrada');
    }

    public function userNotAllowed() : void {
        $this->paginaError('No tienes permiso para entrar en esta página. Conéctate con un usuario válido.');
    }

    public function login() : void {
        $statusMsg = '';
        $errorMsg = '';

        if(empty($this->params['user']) || empty($this->params['pass'])) {
            $errorMsg = 'Escribe el usuario y la contraseña';
        } else {
            $user = $this->params['user'];
            $pass = $this->params['pass'];
            try {
                $u = new Usuario();
                if(is_string($user) && is_string($pass) && $u->validateUserPass($user, $pass)) {
                    unset($_SESSION['pedido']);
                    $_SESSION['user'] = $user;
                    $this->userName = $user;
                    $this->userInfo = $this->cargarUserInfo();
                    $statusMsg = "Usuario \"$user\" conectado";
                } else {
                    $errorMsg = 'Usuario o contraseña incorrectos';
                }
            } catch (Throwable $e) {
                $errorMsg = $e->getMessage();
            }
        }
        $userInfo = $this->userInfo;
        include ('templates/t_landing.php');
    }

    public function logout() : void {
        $nombre = $this->userName;
        unset($_SESSION['user']);
        unset($_SESSION['pedido']);
        $this->userName = null;
        $this->userInfo = null;

        $userInfo = null;
        $errorMsg = '';
        $statusMsg = "Usuario \"$nombre\" desconectado";
        include ('templates/t_landing.php');
    }


    private function paginaPerfil(array $datosForm, string $statusMsg, string $errorMsg) : void {
        $userInfo = $this->userInfo;
        $esNuevo = ($this->userInfo === null);
        $paises = [];
        $avatares = [];
        try {
            $u = new Usuario();
            $paises = $u->getPaises();
            $avatares = $esNuevo ? $u->getAvataresDefecto() : $u->getAvatares();
        } catch (Throwable $e) {
            $errorMsg = $e->getMessage();
        }
        // si el avatar actual es uno subido por el usuario, también se muestra para elegirlo
        if (!empty($datosForm['avatar']) && !in_array($datosForm['avatar'], $avatares)) {
            $avatares[] = $datosForm['avatar'];
        }
        include ('templates/t_perfil.php');
    }

    // datos que se ponen en el formulario: los guardados del usuario conectado o vacíos
    private function datosPerfilActuales() : array {
        $datosForm = [
            'username' => '', 'password' => '', 'nombre' => '',
            'pais' => '', 'telefono' => '', 'correo' => '', 'avatar' => 'default.svg'
        ];
        if ($this->userInfo !== null) {
            foreach ($this->userInfo as $campo => $valor) {
                $datosForm[$campo] = $valor;
            }
        }
        return $datosForm;
    }

    public function perfil() : void {
        $this->paginaPerfil($this->datosPerfilActuales(), '', '');
    }

    // Sube un avatar propio. Es el único formulario que va por POST (los ficheros
    // no se pueden enviar por GET); aquí solo se usa $_FILES.
    public function subirAvatar() : void {
        $statusMsg = '';
        $errorMsg = '';
        try {
            if (!isset($_FILES['avatar_subido']) || $_FILES['avatar_subido']['error'] == UPLOAD_ERR_NO_FILE) {
                throw new Exception('No has elegido ninguna imagen');
            }
            $u = new Usuario();
            $usuario = $this->userName ?? '';
            $nombre = $u->subirAvatar($_FILES['avatar_subido'], $usuario);
            $u->cambiarAvatar($usuario, $nombre);
            $this->userInfo = $this->cargarUserInfo();
            $statusMsg = 'Avatar subido y guardado';
        } catch (Throwable $e) {
            $errorMsg = $e->getMessage();
        }
        $this->paginaPerfil($this->datosPerfilActuales(), $statusMsg, $errorMsg);
    }

    public function guardarPerfil() : void {
        $statusMsg = '';
        $errorMsg = '';
        $esNuevo = ($this->userInfo === null);


        $datos = [
            'username' => $esNuevo ? $this->texto($this->params['username'] ?? '') : $this->userName,
            'password' => $this->texto($this->params['password'] ?? ''),
            'nombre' => $this->texto($this->params['nombre'] ?? ''),
            'pais' => $this->texto($this->params['pais'] ?? ''),
            'telefono' => $this->texto($this->params['telefono'] ?? ''),
            'correo' => $this->texto($this->params['correo'] ?? ''),
            'avatar' => $this->texto($this->params['avatar'] ?? '')
        ];
        // avatar que ya tenía guardado (si lo tenía)
        $avatarActual = $esNuevo ? 'default.svg' : ($this->userInfo['avatar'] ?? 'default.svg');
        if ($datos['avatar'] == '') {
            $datos['avatar'] = $avatarActual;
        }

        try {
            $u = new Usuario();
            $errores = $u->validarDatos($datos, $esNuevo);

            // el avatar elegido tiene que ser uno del sistema o el que ya tenía
            if (!in_array($datos['avatar'], $u->getAvatares()) && $datos['avatar'] != $avatarActual) {
                $errores[] = 'El avatar elegido no es válido';
            }

            if (!empty($errores)) {
                foreach ($errores as $e) {
                    $errorMsg .= $e . "\n";
                }
            } else {
                $u->crearActualizar($datos);

                if ($esNuevo) {
                    // se crea y se conecta el usuario nuevo
                    $_SESSION['user'] = $datos['username'];
                    $this->userName = $datos['username'];
                    $statusMsg = "Usuario \"{$datos['username']}\" creado y conectado";
                } else {
                    $statusMsg = 'Datos del perfil guardados correctamente';
                }
                $this->userInfo = $this->cargarUserInfo();
            }
        } catch (Throwable $e) {
            $errorMsg = $e->getMessage();
        }

        $this->paginaPerfil($datos, $statusMsg, $errorMsg);
    }


    // Muestra el formulario del pedido. $cantidades = lo que hay en cada campo.
    private function paginaPedido(string $statusMsg, string $errorMsg, ?array $cantidades=null) : void {
        $userInfo = $this->userInfo;
        $secciones = [];

        // si hay un pedido comprobado en la sesión, se recupera
        $resumen = $_SESSION['pedido'] ?? [];
        if ($cantidades === null) {
            $cantidades = $resumen['cantidades'] ?? [];
        }

        try {
            $m = new Menu();
            $secciones = $m->getSecciones();
        } catch (Throwable $e) {
            $this->paginaError($e->getMessage());
            return;
        }
        include ('templates/t_pedido.php');
    }

    public function pedido() : void {
        $this->paginaPedido('', '');
    }

    public function comprobarOfertas() : void {
        $statusMsg = '';
        $errorMsg = '';
        $cantidades = $this->params['cantidad'] ?? [];
        if (!is_array($cantidades)) {
            $cantidades = [];
        }

        try {
            $m = new Menu();
            $secciones = $m->getSecciones();
            $p = new Pedido();
            $errores = $p->validarCantidades($cantidades, $secciones);

            if (!empty($errores)) {
                foreach ($errores as $e) {
                    $errorMsg .= $e . "\n";
                }
            } else {
                $p->cargar($cantidades, $secciones);
                $p->comprobarOfertas();
                $_SESSION['pedido'] = $p->getDatos();
                $statusMsg = 'Ofertas comprobadas. Ya puedes finalizar el pedido.';
            }
        } catch (Throwable $e) {
            $errorMsg = $e->getMessage();
        }
        // la página se queda como está: mismas cantidades, con el aviso arriba
        $this->paginaPedido($statusMsg, $errorMsg, $cantidades);
    }

    public function finalizarPedido() : void {
        $statusMsg = '';
        $errorMsg = '';
        $userInfo = $this->userInfo;

        try {
            if (!isset($_SESSION['pedido'])) {
                throw new Exception('Primero tienes que comprobar las ofertas del pedido.');
            }
            $u = new Usuario();
            $usuario = $this->userName ?? '';
            if (!$u->tieneContacto($usuario)) {
                throw new Exception('Tu usuario no tiene información de contacto. Completa tu perfil antes de finalizar el pedido.');
            }

            // se usan los últimos datos comprobados, sin volver a calcular
            $p = new Pedido();
            $p->setDatos($_SESSION['pedido']);
            $p->setUsuario($usuario);
            $p->guardar();
            unset($_SESSION['pedido']); // ya no se puede recuperar

            $factura = [
                'usuario' => $usuario,
                'nombre' => $this->userInfo['nombre'] ?? '',
                'fecha' => $p->getFecha(),
                'lineas' => $p->getLineas(),
                'ofertas' => $p->getOfertas(),
                'total' => $p->getTotal()
            ];
            include ('templates/t_factura.php');
            return;
        } catch (Throwable $e) {
            $errorMsg = $e->getMessage();
        }
        $this->paginaPedido('', $errorMsg);
    }


    private function paginaCarta(array $platos, array $marcados, string $statusMsg, string $errorMsg) : void {
        $userInfo = $this->userInfo;
        $tipos = ['Nigiri', 'Maki', 'Temaki', 'Sashimi', 'Otros platos', 'Bebidas'];
        include ('templates/t_carta.php');
    }

    // valor de un campo de la fila $i de la tabla (los campos llegan como tipo[0], nombre[0]...)
    private function campoFila(string $campo, mixed $i) : string {
        $ret = '';
        $columna = $this->params[$campo] ?? [];
        if (is_array($columna) && isset($columna[$i])) {
            $ret = $this->texto($columna[$i]);
        }
        return $ret;
    }

    // lee las filas de la tabla que ha enviado el formulario
    private function filasCarta() : array {
        $filas = [];
        $nombres = $this->params['nombre'] ?? [];
        if (!is_array($nombres)) {
            $nombres = [];
        }
        foreach ($nombres as $i => $n) {
            $filas[] = [
                'tipo' => $this->campoFila('tipo', $i),
                'nombre' => $this->campoFila('nombre', $i),
                'precio' => $this->campoFila('precio', $i),
                'imagen' => $this->campoFila('imagen', $i),
                'alergenos' => $this->campoFila('alergenos', $i)
            ];
        }
        return $filas;
    }

    // filas marcadas con la casilla "Eliminar": [3 => true, 5 => true]
    private function marcadosCarta() : array {
        $marcados = [];
        $enviado = $this->params['eliminar'] ?? [];
        if (is_array($enviado)) {
            foreach ($enviado as $i => $valor) {
                $marcados[$i] = true;
            }
        }
        return $marcados;
    }

    public function carta() : void {
        try {
            $m = new Menu();
            $this->paginaCarta($m->getPlatos(), [], '', '');
        } catch (Throwable $e) {
            $this->paginaError($e->getMessage());
        }
    }

    public function guardarCarta() : void {
        $statusMsg = '';
        $errorMsg = '';
        $filas = $this->filasCarta();
        $marcados = $this->marcadosCarta();
        $platos = $filas;

        try {
            $m = new Menu();
            $m->setPlatos($filas);

            // se eliminan las marcadas, de la última a la primera para que no cambien los índices
            $total = 0;
            foreach ($filas as $f) {
                $total++;
            }
            for ($i = $total - 1; $i >= 0; $i--) {
                if (isset($marcados[$i])) {
                    $m->eliminar($i);
                }
            }

            $m->guardar(); // si falta algo lanza una excepción
            $platos = $m->getPlatos();
            $marcados = [];
            $statusMsg = 'Carta guardada correctamente';
        } catch (Throwable $e) {
            $errorMsg = $e->getMessage();
        }
        $this->paginaCarta($platos, $marcados, $statusMsg, $errorMsg);
    }

    public function anadirPlato() : void {
        $filas = $this->filasCarta();
        $filas[] = ['tipo' => '', 'nombre' => '', 'precio' => '', 'imagen' => '', 'alergenos' => ''];
        $this->paginaCarta($filas, $this->marcadosCarta(), 'Plato añadido. Rellénalo y pulsa Guardar.', '');
    }


    public function mejoresClientes() : void {
        $userInfo = $this->userInfo;
        $statusMsg = '';
        $errorMsg = '';
        $ranking = [];

        try {
            $p = new Pedido();
            $u = new Usuario();
            $ranking = $p->mejoresClientes();
            // añadimos el nombre completo de cada cliente
            foreach ($ranking as $i => $r) {
                $info = $u->getUserInfo($r['usuario']);
                $ranking[$i]['nombre'] = !empty($info['nombre']) ? $info['nombre'] : '';
            }
        } catch (Throwable $e) {
            $errorMsg = $e->getMessage();
        }
        include ('templates/t_mejores.php');
    }
}
