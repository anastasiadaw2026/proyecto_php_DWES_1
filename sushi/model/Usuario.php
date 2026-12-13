<?php
include_once "model/Modelo.php";

class Usuario extends Modelo {
    private array $data = [];
    private string $fichero = 'data/usuarios.json';
    private string $ficheroPaises = 'data/paises.csv';
    private string $ficheroAvatares = 'data/avatares.txt';

    public function __construct() {
        $this->leer();
    }

    // Lee usuarios.json y lo guarda en una matriz
    public function leer() : void {
        if (!file_exists($this->fichero)) {
            throw new Exception("No se encuentra el fichero {$this->fichero}");
        }
        $texto = file_get_contents($this->fichero);
        $datos = json_decode($texto, true);
        if (!is_array($datos)) {
            throw new Exception("El fichero de usuarios no es un JSON válido");
        }
        $this->data = $datos;
    }

    // Escribe la matriz de usuarios en usuarios.json
    public function guardar() : bool {
        $texto = json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $bytes = @file_put_contents($this->fichero, $texto, LOCK_EX);
        if ($bytes === false) {
            throw new Exception("No se puede escribir en {$this->fichero} (permisos)");
        }
        return true;
    }

    // Devuelve ['ES' => 'España', ...] leyendo paises.csv
    public function getPaises() : array {
        $paises = [];
        if (!file_exists($this->ficheroPaises)) {
            throw new Exception("No se encuentra el fichero {$this->ficheroPaises}");
        }
        $f = fopen($this->ficheroPaises, 'r');
        while (($fila = fgetcsv($f, 0, ',', '"', '\\')) !== false) {
            if (isset($fila[1])) {
                $paises[trim($fila[0])] = trim($fila[1]);
            }
        }
        fclose($f);
        return $paises;
    }

    // Avatares que vienen con el sistema
    public function getAvataresDefecto() : array {
        return ['default.svg', 'avatar1.jpg', 'avatar2.jpg', 'avatar3.jpg', 'avatar4.jpg'];
    }

    // Los del sistema + los que han subido los usuarios (guardados en data/avatares.txt)
    public function getAvatares() : array {
        $lista = $this->getAvataresDefecto();
        if (file_exists($this->ficheroAvatares)) {
            $lineas = file($this->ficheroAvatares);
            foreach ($lineas as $l) {
                $l = trim($l);
                if ($l != ' ' && !in_array($l, $lista) && !empty($l)) {
                    $lista[] = $l;
                }
            }
        }
        return $lista;
    }

    public function validateUserPass(string $user, string $pass) : bool { //para login
        $ret = false;
        foreach ($this->data as $d) {
            if (($d['username'] == $user) && ($d['password'] == $pass)) {
                $ret = true;
                break;
            }
        }
        return $ret;
    }

    public function getUserInfo(string $user) : array { //para action
        $ret = [];
        foreach ($this->data as $d) {
            if ($d['username'] == $user) {
                $ret = $d;
                break;
            }
        }
        return $ret;
    }

    // Un usuario tiene contacto si rellenó nombre, país, teléfono y correo
    public function tieneContacto(string $user) : bool {
        $info = $this->getUserInfo($user);
        if (empty($info)) {
            return false;
        }
        $ret = true;
        foreach (['nombre', 'pais', 'telefono', 'correo'] as $campo) {
            if (empty($info[$campo])) {
                $ret = false;
            }
        }
        return $ret;
    }

    // Devuelve una lista con los errores de validación (vacía si todo está bien)
    public function validarDatos(array $datos, bool $esNuevo) : array {
        $errores = [];

        $letras = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        if (!$this->soloCaracteres($datos['username'], $letras . '_')) {
            $errores[] = "El nombre de usuario solo puede tener letras, números y guiones bajos";
        } else if ($esNuevo && !empty($this->getUserInfo($datos['username']))) {
            $errores[] = "El usuario '{$datos['username']}' ya existe";
        }

        if ($datos['password'] == '') {
            $errores[] = "La contraseña no puede estar vacía";
        }

        if ($datos['nombre'] == '') {
            $errores[] = "El nombre completo no puede estar vacío";
        }

        $paises = $this->getPaises();
        if (!isset($paises[$datos['pais']])) {
            $errores[] = "Tienes que seleccionar un país de la lista";
        }

        // 9 cifras empezando por 6, 7 o 9
        $tel = $datos['telefono'];
        if (strlen($tel) != 9 || !in_array($tel[0], ['6', '7', '9']) || !$this->soloCaracteres($tel, '0123456789')) {
            $errores[] = "El teléfono tiene que tener 9 cifras y empezar por 6, 7 o 9";
        }

        // forma x@y.z con letras, números, puntos o guiones bajos
        $correoOk = false;
        $partes = explode('@', $datos['correo']); // tiene que haber una sola @
        if (isset($partes[1]) && !isset($partes[2])) {
            $x = $partes[0];
            $dominio = $partes[1];
            $punto = strrpos($dominio, '.'); // posición del último punto (separa y de z)
            if ($punto !== false && $punto > 0 && $punto < strlen($dominio) - 1
                && $this->soloCaracteres($x, $letras . '._') && $this->soloCaracteres($dominio, $letras . '._')) {
                $correoOk = true;
            }
        }
        if (!$correoOk) {
            $errores[] = "El correo tiene que tener la forma x@y.z (solo letras, números, puntos o guiones bajos)";
        }

        return $errores;
    }

    // Crea el usuario si no existe o sustituye sus datos si ya existe
    public function crearActualizar(array $datos) : void {
        $encontrado = false;
        foreach ($this->data as $i => $d) {
            if ($d['username'] == $datos['username']) {
                $datos['rol'] = $d['rol'];
                $this->data[$i] = $datos;
                $encontrado = true;
                break;
            }
        }
        if (!$encontrado) {
            $datos['rol'] = 'cliente';
            $this->data[] = $datos;
        }
        $this->guardar();
    }

    // Cambia solo el avatar de un usuario y guarda el fichero
    public function cambiarAvatar(string $username, string $avatar) : void {
        foreach ($this->data as $i => $d) {
            if ($d['username'] == $username) {
                $this->data[$i]['avatar'] = $avatar;
            }
        }
        $this->guardar();
    }

    // eso es para subir la imagen con el nombre en este formato y ademas si no se sube lamza un error
    public function subirAvatar(array $fichero, string $username) : string {
    $nombre = $username . '_' . time() . '.png';

    if ($fichero['error'] != UPLOAD_ERR_OK || !copy($fichero['tmp_name'], 'img/avatares/' . $nombre)) {
        throw new Exception("No se ha podido subir la imagen");
    }
    file_put_contents($this->ficheroAvatares, $nombre . "\n", FILE_APPEND | LOCK_EX);
    return $nombre;
}
}
