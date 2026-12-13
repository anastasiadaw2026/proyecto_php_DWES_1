<?php
include_once "model/Modelo.php";

class Pedido extends Modelo {
    private string $fichero = 'data/pedidos.csv';
    private string $usuario = '';
    private string $fecha = '';
    private array $cantidades = [];   
    private array $items = [];        
    private array $lineas = [];       
    private array $ofertas = [];      
    private int $total = 0;
    private array $historico = [];    

    private int $maximo = 24;
    private array $tiposPares = ['Nigiri', 'Maki', 'Temaki'];
    private array $piezasBandeja = ['Nigiri' => 2, 'Maki' => 8];
    private int $descuento = 25;

    public function setUsuario(string $usuario) : void {
        $this->usuario = $usuario;
    }

    public function getLineas() : array {
        return $this->lineas;
    }

    public function getOfertas() : array {
        return $this->ofertas;
    }

    public function getTotal() : int {
        return $this->total;
    }

    public function getFecha() : string {
        return $this->fecha;
    }

    // Comprueba las cantidades del formulario. Devuelve la lista de errores
    public function validarCantidades(array $cantidades, array $secciones) : array {
        $errores = [];
        $hayAlgo = false;

        foreach ($secciones as $tipo => $platos) {
            foreach ($platos as $p) {
                $valor = $cantidades[$p['id']] ?? '0';
                if (!is_string($valor)) {
                    $errores[] = "$tipo {$p['nombre']}: cantidad no válida";
                    continue;
                }
                $valor = trim($valor);
                if ($valor == '') {
                    $valor = '0';
                }
                if (!$this->soloCaracteres($valor, '0123456789')) {
                    $errores[] = "$tipo {$p['nombre']}: la cantidad tiene que ser un número entero";
                    continue;
                }
                $n = (int) $valor;
                if ($n > $this->maximo) {
                    $errores[] = "$tipo {$p['nombre']}: no se pueden pedir más de {$this->maximo} piezas";
                } else if (in_array($tipo, $this->tiposPares) && ($n % 2 != 0)) {
                    $errores[] = "$tipo {$p['nombre']}: solo se puede pedir en parejas (cantidades pares)";
                }
                if ($n > 0) {
                    $hayAlgo = true;
                }
            }
        }
        if (!$hayAlgo && empty($errores)) {
            $errores[] = "El pedido está vacío, elige al menos un producto";
        }
        return $errores;
    }

    // Construye las líneas del pedido a partir de las cantidades (ya validadas)
    public function cargar(array $cantidades, array $secciones) : void {
        $this->cantidades = [];
        $this->items = [];
        $this->lineas = [];
        $this->ofertas = [];
        $this->total = 0;

        foreach ($secciones as $tipo => $platos) {
            foreach ($platos as $p) {
                $valor = trim((string) ($cantidades[$p['id']] ?? '0'));
                $n = ($valor == '') ? 0 : (int) $valor;
                $this->cantidades[$p['id']] = $n;
                $this->items[] = [
                    'tipo' => $tipo,
                    'nombre' => $p['nombre'],
                    'precio' => $p['precio_num'],
                    'cantidad' => $n
                ];
                if ($n > 0) {
                    $this->lineas[] = [
                        'concepto' => $tipo . ' - ' . $p['nombre'],
                        'cantidad' => $n,
                        'precio' => $p['precio_num'],
                        'importe' => $n * $p['precio_num']
                    ];
                }
            }
        }
        $this->calcularTotal();
    }

    public function calcularTotal() : void {
        $this->total = 0;
        foreach ($this->lineas as $l) {
            $this->total += $l['importe'];
        }
        foreach ($this->ofertas as $o) {
            $this->total -= $o['importe'];
        }
    }

    public function comprobarOfertas() : void {
        $this->ofertas = [];

        foreach ($this->piezasBandeja as $tipo => $piezas) {
            $bandejas = -1; 
            $precioBandeja = 0;
            foreach ($this->items as $it) {
                if ($it['tipo'] == $tipo) {
                    $b = (int) ($it['cantidad'] / $piezas);
                    if ($bandejas == -1 || $b < $bandejas) {
                        $bandejas = $b;
                    }
                    $precioBandeja += $it['precio'] * $piezas;
                }
            }
            if ($bandejas > 0) {
                $this->ofertas[] = [
                    'concepto' => 'Bandeja de ' . strtolower($tipo) . ' (-25%)',
                    'cantidad' => $bandejas,
                    'importe' => (int) round($bandejas * $precioBandeja * $this->descuento / 100)
                ];
            }
        }
        $this->calcularTotal();
    }

    // Para guardar el pedido en la sesión
    public function getDatos() : array {
        return [
            'cantidades' => $this->cantidades,
            'lineas' => $this->lineas,
            'ofertas' => $this->ofertas,
            'total' => $this->total
        ];
    }

    public function setDatos(array $datos) : void {
        if (!isset($datos['lineas']) || !isset($datos['ofertas']) || !isset($datos['total'])) {
            throw new Exception("Los datos del pedido guardado no son correctos");
        }
        $this->cantidades = $datos['cantidades'] ?? [];
        $this->lineas = $datos['lineas'];
        $this->ofertas = $datos['ofertas'];
        $this->total = (int) $datos['total'];
    }

    // Añade el pedido al final de pedidos.csv
    public function guardar() : bool {
        if ($this->usuario == '') {
            throw new Exception("El pedido no tiene usuario");
        }
        $this->fecha = date('Y-m-d H:i:s');
        $f = @fopen($this->fichero, 'a');
        if (!$f) {
            throw new Exception("No se puede escribir en {$this->fichero} (permisos)");
        }
        $fila = [$this->usuario, $this->fecha, sprintf('%.2F', $this->total / 100)];
        fputcsv($f, $fila, ',', '"', '\\');
        fclose($f);
        return true;
    }

    // Lee todos los pedidos de pedidos.csv
    public function leer() : void {
        $this->historico = [];
        if (!file_exists($this->fichero)) {
            return; // todavía no hay pedidos
        }
        $f = fopen($this->fichero, 'r');
        while (($fila = fgetcsv($f, 0, ',', '"', '\\')) !== false) {
            if (isset($fila[2])) {
                $this->historico[] = [
                    'usuario' => $fila[0],
                    'fecha' => $fila[1],
                    'total' => (int) round((float) $fila[2] * 100)
                ];
            }
        }
        fclose($f);
    }

    public function getHistorico() : array {
        $this->leer();
        return $this->historico;
    }

    // Agrupa por usuario, suma los importes y ordena de mayor a menor
    public function mejoresClientes() : array {
        $this->leer();
        $totales = [];
        $numPedidos = [];
        foreach ($this->historico as $p) {
            $u = $p['usuario'];
            if (!isset($totales[$u])) {
                $totales[$u] = 0;
                $numPedidos[$u] = 0;
            }
            $totales[$u] += $p['total'];
            $numPedidos[$u]++;
        }

        $ranking = [];
        $n = 0;
        foreach ($totales as $u => $t) {
            $ranking[$n] = ['usuario' => $u, 'pedidos' => $numPedidos[$u], 'total' => $t];
            $n++;
        }


        arsort($totales);

        $ranking = [];
        foreach ($totales as $u => $t) {
            $ranking[] = ['usuario' => $u, 'pedidos' => $numPedidos[$u], 'total' => $t];
        }
        return array_slice($ranking, 0, 5);
    }
}
