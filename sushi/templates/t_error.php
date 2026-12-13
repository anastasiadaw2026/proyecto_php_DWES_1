<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Error";

    $errorInfo = $errorInfo ?? 'error desconocido';

    if(!is_null($statusMsg) && !is_string($statusMsg)) {
        $statusMsg = null;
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
<?= $view->alertas($statusMsg, "Error: $errorInfo") ?>
<?= $view->actionHref('Volver al inicio', 'main', true) ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>
