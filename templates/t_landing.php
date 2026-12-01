<?php
    include_once ('vista/View.php');
    $view = new View();
    $title = "Bienvenido/a";
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<!-- entiendo que después para no hacer dos plantillas habra que indicarle de alguna manera solo el header -->
<?= $view->header($title) ?>
<?= $view->formStart() ?>
<?= $view->input("user") ?>
<?= $view->input("password", "text") ?>
<?= $view->actionButton("Conectar", "connect") ?>
<?= $view->formEnd() ?>
<?= $view->headerEnd() ?>
<?= $view->headerEnd() ?>
<?= $view->navStart() ?>
<?= $view->actionHref("Inicio", "main") ?>
<?= $view->actionHref("Perfil", "perfil") ?>
<?= $view->actionHref("Generar pedido", "pedido") ?>
<?= $view->actionHref("Gestión de carta", "carta") ?>
<?= $view->actionHref("Mejores clientes", "mejoresCLientes") ?>
<?= $view->navEnd() ?>
<?= $view->mainStart('container') ?>
<?= $view->mainEnd() // container ?>
<?= $view->divStart("Bienvenido. Por favor inicia sesión o crea un usuario") ?>
<?= $view->divEnd() ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>