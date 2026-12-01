<?php
    include_once ('vista/View.php');
    $view = new View();
    $title = "Bienvenido/a";
    $username = "user";
    $rol = "administrador"
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<!-- entiendo que después para no hacer dos plantillas habra que indicarle de alguna manera solo el header -->
<?= $view->header($title) ?>
<?= $view->formStart() ?>
<?= $view->divStart("{$username}({$rol})") ?>
<?= $view->divEnd() ?>
<?= $view->actionButton("Desconectar", "disconnect") ?>
<?= $view->formEnd() ?>
<?= $view->headerEnd() ?>
<?= $view->mainStart('container') ?>
<?= $view->mainEnd() // container ?>
<?= $view->divStart("Bienvenido. Por favor inicia sesión o crea un usuario") ?>
<?= $view->divEnd() ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>