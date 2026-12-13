<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Factura";

    if(!isset($factura) || !is_array($factura)) {
        $factura = ['usuario' => '', 'nombre' => '', 'fecha' => '', 'lineas' => [], 'ofertas' => [], 'total' => 0.0];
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
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title, $userInfo) ?>
<?= $view->mainStart('container my-4') ?>
<?= $view->alertas('Pedido finalizado. ¡Gracias por tu compra!', $errorMsg) ?>
<?= $view->titulo('Factura') ?>
<?= $view->parrafo('Cliente: ' . $factura['nombre'] . ' (' . $factura['usuario'] . ')') ?>
<?= $view->parrafo('Fecha: ' . $factura['fecha']) ?>
<?= $view->tablaPedido($factura['lineas'], $factura['ofertas'], $factura['total']) ?>
<?= $view->actionHref('Volver al inicio', 'main', true) ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>
