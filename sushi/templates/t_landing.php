<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Bienvenido/a";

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
<?= $view->divStart('', 'p-4 bg-white border rounded') ?>
<?php if (isset($userInfo)) { ?>
<?= $view->titulo('¡Hola de nuevo, ' . (!empty($userInfo['nombre']) ? $userInfo['nombre'] : $userInfo['username']) . '!') ?>
<?= $view->parrafo('Elige una opción del menú de arriba para hacer un pedido o consultar tu información.') ?>
<?php } else { ?>
<?= $view->titulo('¡Bienvenido/a a Chuchi!') ?>
<?= $view->parrafo('Sushi por encargo, hecho al momento. Conéctate arriba con tu usuario y contraseña para hacer tu pedido, o entra en Perfil para crear un usuario nuevo.') ?>
<?php } ?>
<?= $view->divEnd() // bienvenida ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>
