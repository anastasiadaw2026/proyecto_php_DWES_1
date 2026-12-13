<?php

// Clase madre de todos los modelos (Usuario, Menu y Pedido heredan de aquí)
class Modelo {
    protected string $error = '';

    // Estos dos métodos los tienen que redefinir las clases hijas
    public function leer() : void {
        throw new Exception("El método leer() hay que redefinirlo en la clase hija");
    }

    public function guardar() : bool {
        throw new Exception("El método guardar() hay que redefinirlo en la clase hija");
    }

    public function getError() : string {
        return $this->error;
    }

    // Comprueba que el texto no está vacío y que TODOS sus caracteres están en $permitidos
    protected function soloCaracteres(string $texto, string $permitidos) : bool {
        if ($texto == '') {
            return false;
        }
        $ok = true;
        for ($i = 0; $i < strlen($texto); $i++) {
            if (strpos($permitidos, $texto[$i]) === false) {
                $ok = false;
            }
        }
        return $ok;
    }

    // Quita acentos y pasa a minúsculas (para comparar textos)
    protected function quitarAcentos(string $texto) : string {
        $texto = strtolower($texto);
        $cambios = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
                    'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n'];
        return strtr($texto, $cambios);
    }
}
