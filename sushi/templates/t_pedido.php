<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Generar pedido";

    if(!isset($secciones) || !is_array($secciones)) {
        $secciones = [];
    }
    if(!isset($cantidades) || !is_array($cantidades)) {
        $cantidades = [];
    }
    if(!isset($resumen) || !is_array($resumen)) {
        $resumen = [];
    }

    $filasOfertas = [];
    foreach ($resumen['ofertas'] ?? [] as $o) {
        $filasOfertas[] = [$o['concepto'], $o['cantidad'], '-' . $view->ticket($o['importe'])];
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
<?= $view->alertas($statusMsg, $errorMsg) ?>
<?= $view->infoOfertas() ?>
<?php if (!empty($resumen)) { ?>
<?= $view->titulo('Ofertas de tu pedido') ?>
<?php if (empty($filasOfertas)) { ?>
<?= $view->parrafo('No tienes ninguna oferta.') ?>
<?php } else { ?>
<?= $view->tabla(['Oferta', 'Cantidad', 'Descuento'], $filasOfertas, 2) ?>
<?php } ?>
<?php } ?>
<?= $view->formStart('novalidate') ?>
<?= $view->botonesPedido(!empty($resumen)) ?>
<?php foreach ($secciones as $tipo => $platos) { ?>
<?php if (!empty($platos)) { ?>
<?= $view->seccionPedido($tipo, $platos, $cantidades) ?>
<?php } ?>
<?php } ?>
<?= $view->formEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>
