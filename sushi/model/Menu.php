<?php
include_once "model/Modelo.php";

/*
 Lee y guarda data/menu.csv
 Formato (una línea por plato, separado por tabuladores):
    tipo    nombre    precio    imagen    "alergenos, separados, por comas"

 */
class Menu extends Modelo {
    private array $platos = [];
    private string $fichero = 'data/menu.csv';
    private string $separador = "\t";
    private bool $tieneCabecera = true;
    private array $cabecera = ['tipo', 'nombre', 'precio', 'imagen', 'alergenos'];
    private array $tipos = ['Nigiri', 'Maki', 'Temaki', 'Sashimi', 'Otros platos', 'Bebidas'];

    public function __construct() {
        $this->leer();
    }

    public function getTipos() : array {
        return $this->tipos;
    }

    public function leer() : void {
        if (!file_exists($this->fichero)) {
            throw new Exception("No se encuentra el fichero {$this->fichero}");
        }
        $f = fopen($this->fichero, 'r');
        $this->platos = [];
        $this->tieneCabecera = true;
        $n = 0;
        while (($campos = fgetcsv($f, 0, $this->separador, '"', '\\')) !== false) {
            if (!isset($campos[1])) {
                continue;
            }
            if ($n == 0) {
                // si la primera línea ya tiene un precio, no es cabecera
                $precio = str_replace(',', '.', $campos[2] ?? '');
                if (!is_numeric($precio)) {
                    $this->cabecera = $campos;
                    $n++;
                    continue;
                }
                $this->tieneCabecera = false;
            }
            $n++;
            $tipo = trim($campos[0]);
            if ($tipo == '') {
                $tipo = 'Otros platos';
            }
            $this->platos[] = [
                'tipo' => $tipo,
                'nombre' => trim($campos[1]),
                'precio' => trim($campos[2] ?? ''),
                'imagen' => trim($campos[3] ?? ''),
                'alergenos' => trim($campos[4] ?? '')
            ];
        }
        fclose($f);
    }

    // Escribe los platos si estan complewtos
    public function guardar() : bool {
        foreach ($this->platos as $i => $p) {
            $fallo = $this->validarPlato($p);
            if ($fallo != '') {
                $num = $i + 1;
                throw new Exception("Falta información en el plato $num: $fallo. No se ha guardado nada.");
            }
        }
        $f = @fopen($this->fichero, 'w');
        if (!$f) {
            throw new Exception("No se puede escribir en {$this->fichero} (permisos)");
        }
        if ($this->tieneCabecera) {
            fputcsv($f, $this->cabecera, $this->separador, '"', '\\');
        }
        foreach ($this->platos as $p) {
            fputcsv($f, [$p['tipo'], $p['nombre'], $p['precio'], $p['imagen'], $p['alergenos']], $this->separador, '"', '\\');
        }
        fclose($f);
        return true;
    }

    // comprobando cada plato si tieene de todo y si no manda error
    public function validarPlato(array $plato) : string {
        $ret = '';
        if ($plato['tipo'] == '') {
            $ret = 'falta el tipo';
        } else if ($plato['nombre'] == '') {
            $ret = 'falta el nombre';
        } else if ($plato['precio'] == '') {
            $ret = "falta el precio de '{$plato['nombre']}'";
        } else if (!is_numeric(str_replace(',', '.', $plato['precio'])) || $this->precioNumero($plato['precio']) <= 0) {
            $ret = "el precio de '{$plato['nombre']}' no es un número válido";
        }
        return $ret;
    }

    public function precioNumero(string $precio) : int {
        return (int) round((float) str_replace(',', '.', $precio) * 100);
    }

    public function getPlatos() : array {
        return $this->platos;
    }

    public function setPlatos(array $platos) : void {
        $this->platos = [];
        foreach ($platos as $p) {
            $this->anadir($p);
        }
    }

    public function anadir(array $plato) : void {
        $this->platos[] = [
            'tipo' => trim($plato['tipo'] ?? ''),
            'nombre' => trim($plato['nombre'] ?? ''),
            'precio' => trim($plato['precio'] ?? ''),
            'imagen' => trim($plato['imagen'] ?? ''),
            'alergenos' => trim($plato['alergenos'] ?? '')
        ];
    }

    public function modificar(int $pos, array $plato) : void {
        if (!isset($this->platos[$pos])) {
            throw new Exception("El plato número $pos no existe");
        }
        $this->platos[$pos] = [
            'tipo' => trim($plato['tipo'] ?? ''),
            'nombre' => trim($plato['nombre'] ?? ''),
            'precio' => trim($plato['precio'] ?? ''),
            'imagen' => trim($plato['imagen'] ?? ''),
            'alergenos' => trim($plato['alergenos'] ?? '')
        ];
    }

    public function eliminar(int $pos) : void {
        if (!isset($this->platos[$pos])) {
            throw new Exception("El plato número $pos no existe");
        }

        $nuevos = [];
        foreach ($this->platos as $i => $p) {
            if ($i != $pos) {
                $nuevos[] = $p;
            }
        }
        $this->platos = $nuevos;
    }

    // Lista de alérgenos de un plato: los del csv + los que se añaden por reglas
    public function getAlergenos(array $plato) : array {
        $lista = [];
        $texto = str_replace(['|', ';', '/'], ',', $plato['alergenos']);
        $crudo = explode(',', $texto);
        foreach ($crudo as $a) {
            $a = trim($a);
            $limpio = $this->quitarAcentos($a);
            if ($a != '' && $limpio != 'ninguno' && $limpio != 'ninguna' && $limpio != '-') {
                $lista[] = str_replace(' ', '_', $limpio);
            }
        }

        $nombre = $this->quitarAcentos($plato['nombre']);
        $extra = [];

        if (in_array($plato['tipo'], ['Nigiri', 'Maki', 'Temaki', 'Sashimi'])) {
            $extra[] = 'sulfitos';
        }
        foreach (['salmon', 'atun', 'anguila'] as $pez) {
            if (strpos($nombre, $pez) !== false && !in_array('pescado', $extra)) {
                $extra[] = 'pescado';
            }
        }
        foreach (['langostino', 'cangrejo'] as $crustaceo) {
            if (strpos($nombre, $crustaceo) !== false && !in_array('crustáceos', $extra)) {
                $extra[] = 'crustáceos';
            }
        }

        foreach ($extra as $e) {
            $repetido = false;
            foreach ($lista as $a) {
                if ($this->quitarAcentos($a) == $this->quitarAcentos($e)) {
                    $repetido = true;
                }
            }
            if (!$repetido) {
                $lista[] = $this->quitarAcentos($e);
            }
        }
        return $lista;
    }

    public function getSecciones() : array {
        $secciones = [];
        foreach ($this->tipos as $t) {
            $secciones[$t] = [];
        }
        foreach ($this->platos as $id => $p) {
            $plato = $p;
            $plato['id'] = $id;
            $plato['precio_num'] = $this->precioNumero($p['precio']);
            $plato['lista_alergenos'] = $this->getAlergenos($p);
            $secciones[$p['tipo']][] = $plato;
        }
        return $secciones;
    }
}
