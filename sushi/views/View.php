<?php

// Aquí está TODO el html. Los controladores y modelos no tienen etiquetas html.
class View {
    protected string $restaurante;
    protected string $initials;
    protected string $date;
    protected string $version;
    protected string $bs_css;
    protected string $bs_js;

    function __construct() {
        $this->restaurante = 'Chuchi';
        $this->initials = 'AH';
        $this->date = '13.12.2026';
        $this->version = '1.6';
        $this->bs_css = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css";
        $this->bs_js = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js";
    }


    function ticket(int $importe) : string {
        return sprintf("%'#7.2F€", $importe / 100);
    }

    function htmlStart(string $lang) : string {
        return "<html lang='$lang'>";
    }

    function htmlEnd() : string {
        return "
</html>";
    }

    function head(string $title) : string {
        return "
    <head>
        <meta charset=\"utf-8\">
        <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
        <link href=\"{$this->bs_css}\" rel=\"stylesheet\">
        <link href=\"css/estilo.css\" rel=\"stylesheet\">
        <title>{$this->restaurante} - {$title}</title>
    </head>
        ";
    }

    function bodyStart() : string {
        return "
    <body>";
    }

    function bodyEnd() : string {
        return "
        <script src=\"{$this->bs_js}\"></script>
    </body>";
    }

    // ruta al avatar, si no se usa el de por defecto
    function avatar(string $nombre) : string {
        $ruta = 'img/avatares/' . $nombre;
        if ($nombre == '' || !file_exists($ruta)) {
            $ruta = 'img/avatares/default.svg';
        }
        return $ruta;
    }


    function header(string $title, ?array $userInfo=null) : string {
        $conectado = ($userInfo !== null);
        $rol = $conectado ? ($userInfo['rol'] ?? 'cliente') : 'invitado';

        $ret = "
        <header class=\"banner text-center py-3\">
            <h1 class=\"fw-bold display-5 mb-0\">{$this->restaurante}</h1>
            <p class=\"mb-0\">{$title}</p>
        </header>
        <nav class=\"navbar navbar-dark bg-dark px-3\">
            <ul class=\"nav\">";

        // [texto, accion, activa?]
        $opciones = [
            ['Inicio', 'main', true],
            ['Perfil', 'perfil', true],
            ['Generar pedido', 'pedido', $conectado],
            ['Mejores clientes', 'mejoresClientes', $conectado],
            ['Gestión de carta', 'carta', ($rol == 'administrador')]
            
        ];
        foreach ($opciones as $op) {
            $clase = 'nav-link';
            if (!$op[2]) {
                $clase .= ' link-dark disabled';
            }
            $ret .= "
                <li class=\"nav-item\"><a class=\"$clase link-light \" href=\"index.php?action={$op[1]}\">{$op[0]}</a></li>";
        }
        $ret .= "
            </ul>";

        if ($conectado) {
            $nombre = !empty($userInfo['nombre']) ? $userInfo['nombre'] : $userInfo['username'];
            $avatar = $this->avatar($userInfo['avatar'] ?? '');
            $nombre = htmlspecialchars($nombre);
            $ret .= "
            <div class=\"d-flex align-items-center gap-2 text-white\">
                <img src=\"{$avatar}\" class=\"avatar-mini\" alt=\"avatar\">
                <span>{$nombre}</span>
                <form method=\"get\" class=\"m-0\">
                    <button type=\"submit\" name=\"action\" value=\"logout\" class=\"btn btn-outline-light btn-sm\">Desconectar</button>
                </form>
            </div>";
        } else {
            $ret .= "
            <form method=\"get\" class=\"d-flex gap-2 m-0\">
                <input class=\"form-control form-control-sm\" type=\"text\" name=\"user\" placeholder=\"Usuario\">
                <input class=\"form-control form-control-sm\" type=\"password\" name=\"pass\" placeholder=\"Contraseña\">
                <button type=\"submit\" name=\"action\" value=\"login\" class=\"btn btn-danger btn-sm\">Conectar</button>
            </form>";
        }
        $ret .= "
        </nav>";
        return $ret;
    }

    function mainStart(string $class='') : string {
        $realClass = (!empty($class)) ? " class='$class'" : '';
        return "
        <main{$realClass}>";
    }

    function mainEnd() : string {
        return "
        </main>";
    }

    function divStart(string $content='', string $class='') : string {
        $realClass = (!empty($class)) ? " class='$class'" : '';
        return "
            <div{$realClass}>
            $content
            ";
    }

    function divEnd() : string {
        return "
            </div>";
    }

    function titulo(string $texto) : string {
        $texto = htmlspecialchars($texto);
        return "
            <h2 class='fw-medium h4 mt-4 mb-3'>{$texto}</h2>";
    }

    function parrafo(string $texto, string $class='') : string {
        $texto = htmlspecialchars($texto);
        $realClass = (!empty($class)) ? " class='$class'" : '';
        return "
            <p{$realClass}>{$texto}</p>";
    }


    function alertas(?string $statusMsg, ?string $errorMsg) : string {
        $phtml = '';
        if (!empty($errorMsg)) {
            $phtml .= "
            <div class='alert alert-danger' role='alert'>" . nl2br(htmlspecialchars($errorMsg)) . "</div>";
        }
        if (!empty($statusMsg)) {
            $phtml .= "
            <div class='alert alert-success' role='alert'>" . nl2br(htmlspecialchars($statusMsg)) . "</div>";
        }
        return $phtml;
    }


    // $extra son atributos sueltos, por ejemplo: novalidate
    function formStart(string $extra='') : string {
        return "
            <form method='get' $extra>";
    }


    function formSubida() : string {
        return "
            <form method='post' enctype='multipart/form-data'>";
    }

    function formEnd() : string {
        return "
            </form>";
    }

    function campo(string $label, string $name, string $valor='', string $tipo='text', string $extra='') : string {
        $valor = htmlspecialchars($valor);
        return "
                <div class='mb-3'>
                    <label class='form-label' for='$name'>$label</label>
                    <input class='form-control' type='$tipo' id='$name' name='$name' value='{$valor}' $extra>
                </div>";
    }

    function campoArchivo(string $label, string $name) : string {
        return "
                <div class='mb-3'>
                    <label class='form-label' for='$name'>$label</label>
                    <input class='form-control' type='file' id='$name' name='$name' accept='image/*'>
                </div>";
    }

    function select(array $data_as_key_value, string $name, string $selected='') : string {
        $phtml = "
                <select name='$name' id='$name' class='form-select'>
                    <option value=''>-- Selecciona --</option>";
        foreach($data_as_key_value as $k => $v) {
            $marca = ((string) $k === $selected) ? ' selected' : '';
            $phtml .= "
                    <option value='{$k}'$marca>{$v}</option>";
        }
        $phtml .= "
                </select>";
        return $phtml;
    }

    function selectCampo(string $label, array $data_as_key_value, string $name, string $selected='') : string {
        return "
                <div class='mb-3'>
                    <label class='form-label' for='$name'>$label</label>
                    " . $this->select($data_as_key_value, $name, $selected) . "
                </div>";
    }

    // Avatares para elegir (radio) con su imagen
    function avatares(array $lista, string $actual) : string {
        $phtml = "
                <div class='mb-3'>
                    <label class='form-label d-block'>Avatar</label>
                    <div class='d-flex flex-wrap gap-3'>";
        foreach ($lista as $a) {
            $marca = ($a == $actual) ? ' checked' : '';
            $ruta = $this->avatar($a);
            $phtml .= "
                        <label class='text-center'>
                            <img src='{$ruta}' class='avatar-opcion' alt='avatar'><br>
                            <input type='radio' name='avatar' value='{$a}'$marca>
                        </label>";
        }
        $phtml .= "
                    </div>
                </div>";
        return $phtml;
    }

    function boton(string $label, string $class, string $accion) : string {
        return "
                <button type='submit' class='btn $class' name='action' value='$accion'>$label</button>";
    }

    function actionButton(string $label, string $actionName) : string {
        return "
                <button class='btn btn-outline-danger' type='submit' name='action' value='$actionName'>$label</button>";
    }

    public function actionHref(string $text, string $actionName, bool $btn=false) : string {
        $class = $btn ? 'btn btn-outline-dark' : '';
        $href = "index.php?action={$actionName}";
        return $this->href($text, $href, $class);
    }

    public function href(string $text, string $href, string $class='link') : string {
        if(empty($href)) {
            $href = $text;
        }
        $phtml = "<a";
        if(!empty($class)) {
            $phtml .= " class='$class'";
        }
        $phtml .= " href=\"$href\">{$text}</a>";
        return $phtml;
    }


 
    function imagenEstilo(string $tipo) : string {
        $imagenes = [
            'Nigiri' => 'nigiri.svg',
            'Maki' => 'maki.svg',
            'Temaki' => 'temaki.svg',
            'Sashimi' => 'sashimi.svg',
            'Otros platos' => 'otros_platos.svg',
            'Bebidas' => 'bebidas.svg'
        ];
        $fichero = $imagenes[$tipo] ?? 'otros_platos.svg';
        return 'img/estilos/' . $fichero;
    }

    function imagenPlato(string $tipo, string $imagen) : string {
        $ruta = $this->imagenEstilo($tipo);
        if ($imagen != '') {
            if (file_exists('img/platos/' . $imagen)) {
                $ruta = 'img/platos/' . $imagen;
            }
        }
        return $ruta;
    }

    // iconos de alegenos
    function alergenos(array $lista) : string {
        $phtml = '';
        foreach ($lista as $a) {
            $nombre = str_replace('_', ' ', $a);
            $fichero = rawurlencode("ale_{$a}.png");
            $phtml .= "<img src='img/alergenos/{$fichero}' class='img-alergeno me-1' alt='{$nombre}' title='{$nombre}'>";
        }
        return $phtml;
    }

    function infoOfertas() : string {
        return "
            <div class='alert alert-info'>
                <strong>Ofertas:</strong> 2 piezas de <em>cada</em> sabor de nigiri o 8 piezas de <em>cada</em> sabor de maki
                forman una bandeja con un 25% de descuento. Las piezas de sushi se piden en parejas
                (máximo 24 por sabor) y el sashimi de una en una (máximo 24 por sabor).
            </div>";
    }

    // Una sección del pedido (Nigiri, Maki...) con una tarjeta por plato
    function seccionPedido(string $tipo, array $platos, array $cantidades) : string {
        $paso = in_array($tipo, ['Nigiri', 'Maki', 'Temaki']) ? 2 : 1;
        $porPieza = in_array($tipo, ['Nigiri', 'Maki', 'Temaki', 'Sashimi']) ? ' / pieza' : '';

        $imgEstilo = $this->imagenEstilo($tipo);
        $phtml = "
            <section class='mb-4'>
                <div class='d-flex align-items-center gap-3 border-bottom pb-2 mb-3'>
                    <img src='{$imgEstilo}' class='img-estilo' alt='{$tipo}'>
                    <h2 class='h3 mb-0'>{$tipo}</h2>
                </div>
                <div class='row row-cols-1 row-cols-md-3 row-cols-lg-4 g-3'>";
        foreach ($platos as $p) {
            $id = $p['id'];
            $valor = htmlspecialchars((string) ($cantidades[$id] ?? 0));
            $img = $this->imagenPlato($tipo, $p['imagen']);
            $precio = number_format($p['precio_num'] / 100, 2, ',', '.');
            $phtml .= "
                    <div class='col'>
                        <div class='card h-100'>
                            <img src='{$img}' class='card-img-top img-plato' alt='{$p['nombre']}'>
                            <div class='card-body'>
                                <h3 class='h6 card-title'>{$p['nombre']}</h3>
                                <p class='mb-1'>{$precio} €{$porPieza}</p>
                                <p class='mb-2'>" . $this->alergenos($p['lista_alergenos']) . "</p>
                                <input class='form-control' type='number' min='0' max='24' step='$paso' name='cantidad[$id]' value='{$valor}'>
                            </div>
                        </div>
                    </div>";
        }
        $phtml .= "
                </div>
            </section>";
        return $phtml;
    }


    function botonesPedido(bool $puedeFinalizar) : string {
        $phtml = "
            <div class='d-flex gap-2 my-4'>";
        $phtml .= $this->boton('Comprobar ofertas', 'btn-primary', 'comprobarOfertas'); 
        if ($puedeFinalizar) {
            $phtml .= $this->boton('Finalizar pedido', 'btn-success', 'finalizarPedido');
        }
        $phtml .= "
            </div>";
        return $phtml;
    }


    function tablaPedido(array $lineas, array $ofertas, int $total) : string {
        $phtml = "
            <table class='table table-striped align-middle'>
                <thead>
                    <tr><th>Concepto</th><th class='text-end'>Cantidad</th><th class='text-end'>Precio</th><th class='text-end'>Importe</th></tr>
                </thead>
                <tbody>";
        foreach ($lineas as $l) {
            $phtml .= "
                    <tr>
                        <td>{$l['concepto']}</td>
                        <td class='text-end'>{$l['cantidad']}</td>
                        <td class='ticket'>{$this->ticket($l['precio'])}</td>
                        <td class='ticket'>{$this->ticket($l['importe'])}</td>
                    </tr>";
        }
        foreach ($ofertas as $o) {
            $phtml .= "
                    <tr class='table-warning'>
                        <td>{$o['concepto']}</td>
                        <td class='text-end'>{$o['cantidad']}</td>
                        <td></td>
                        <td class='ticket'>-{$this->ticket($o['importe'])}</td>
                    </tr>";
        }
        $phtml .= "
                </tbody>
                <tfoot>
                    <tr class='fw-bold'>
                        <td colspan='3' class='text-end'>TOTAL</td>
                        <td class='ticket'>{$this->ticket($total)}</td>
                    </tr>
                </tfoot>
            </table>";
        return $phtml;
    }



    function botonesCarta() : string {
        return "
            <div class='d-flex gap-2 mb-3'>"
            . $this->boton('Guardar', 'btn-success', 'guardarCarta')
            . $this->boton('Añadir plato', 'btn-outline-primary', 'anadirPlato')
            . "
            </div>";
    }


    function tablaCarta(array $platos, array $tipos, array $marcados=[]) : string {
        $phtml = "
            <table class='table table-striped align-middle'>
                <thead>
                    <tr><th>#</th><th>Tipo</th><th>Nombre</th><th>Precio (€)</th><th>Imagen</th><th>Alérgenos</th><th>Eliminar</th></tr>
                </thead>
                <tbody>";
        foreach ($platos as $i => $p) {
            $num = $i + 1;
            $opciones = '';
            foreach ($tipos as $t) {
                $marca = ($t == $p['tipo']) ? ' selected' : '';
                $opciones .= "<option value='{$t}'$marca>{$t}</option>";
            }
            $check = isset($marcados[$i]) ? ' checked' : '';
            $nombre = $p['nombre'];
            $precio = $p['precio'];
            $imagen = $p['imagen'];
            $alergenos = $p['alergenos'];
            $phtml .= "
                    <tr>
                        <td>$num</td>
                        <td><select class='form-select' name='tipo[$i]'><option value=''>--</option>$opciones</select></td>
                        <td><input class='form-control' type='text' name='nombre[$i]' value='{$nombre}'></td>
                        <td><input class='form-control' type='text' name='precio[$i]' value='{$precio}'></td>
                        <td><input class='form-control' type='text' name='imagen[$i]' value='{$imagen}'></td>
                        <td><input class='form-control' type='text' name='alergenos[$i]' value='{$alergenos}'></td>
                        <td class='text-center'><input class='form-check-input' type='checkbox' name='eliminar[$i]' value='1'$check></td>
                    </tr>";
        }
        $phtml .= "
                </tbody>
            </table>";
        return $phtml;
    }



    function tabla(array $cabeceras, array $filas, int $colTicket=-1) : string {
        $phtml = "
            <table class='table table-striped'>
                <thead>
                    <tr>";
        foreach ($cabeceras as $c) {
            $phtml .= "<th>{$c}</th>";
        }
        $phtml .= "</tr>
                </thead>
                <tbody>";
        foreach ($filas as $fila) {
            $phtml .= "
                    <tr>";
            foreach ($fila as $n => $celda) {
                $clase = ($n == $colTicket) ? " class='ticket'" : '';
                $celda = htmlspecialchars((string) $celda);
                $phtml .= "<td$clase>{$celda}</td>";
            }
            $phtml .= "</tr>";
        }
        $phtml .= "
                </tbody>
            </table>";
        return $phtml;
    }

    function footer() : string {
        return "
        <div class=\"b-example-divider\"></div>
        <footer class=\"d-flex flex-wrap justify-content-center align-items-center py-3 my-4 border-top\">
            <span class=\"text-muted\">&copy; {$this->date} {$this->initials}. Todos los derechos reservados. Versión {$this->version}</span>
        </footer>";
    }
}
