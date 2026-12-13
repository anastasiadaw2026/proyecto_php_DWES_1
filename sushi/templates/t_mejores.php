<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Mejores clientes";

    if(!isset($ranking) || !is_array($ranking)) {
        $ranking = [];
    }

    if(!is_null($statusMsg) && !is_string($statusMsg)) {
        $statusMsg = null;
    }
    if(!is_null($errorMsg) && !is_string($errorMsg)) {
        $errorMsg = null;
    }
    if(!is_null($userInfo) && !is_array($userInfo)) {
        $userInfo = null;
    }

    // filas: psocion, cliente, pedidos, total
    $filas = [];
    $pos = 1;
    foreach ($ranking as $r) {
        $cliente = $r['usuario'];
        if (!empty($r['nombre'])) {
            $cliente .= ' (' . $r['nombre'] . ')';
        }
        $filas[] = [$pos, $cliente, $r['pedidos'], $view->ticket($r['total'])];
        $pos++;
    }
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title, $userInfo) ?>
<?= $view->mainStart('container my-4') ?>
<?= $view->alertas($statusMsg, $errorMsg) ?>
<?= $view->titulo('Clientes ordenados por gasto total') ?>
<?php if (empty($filas)) { ?>
<?= $view->parrafo('Todavía no hay pedidos.') ?>
<?php } else { ?>
<?= $view->tabla(['Posición', 'Cliente', 'Pedidos', 'Total gastado'], $filas, 3) ?>
<?php } ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>
