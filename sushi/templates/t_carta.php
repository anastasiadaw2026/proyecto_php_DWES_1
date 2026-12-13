<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Gestión de carta";

    if(!isset($platos) || !is_array($platos)) {
        $platos = [];
    }
    if(!isset($tipos) || !is_array($tipos)) {
        $tipos = [];
    }
    if(!isset($marcados) || !is_array($marcados)) {
        $marcados = [];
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
<?= $view->titulo('Carta del restaurante') ?>
<?= $view->formStart('novalidate') ?>
<?= $view->botonesCarta() ?>
<?= $view->tablaCarta($platos, $tipos, $marcados) ?>
<?= $view->formEnd() ?>
<?= $view->mainEnd() ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>
