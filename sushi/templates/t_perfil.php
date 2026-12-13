<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Perfil";

    if(!isset($datosForm) || !is_array($datosForm)) {
        $datosForm = [];
    }
    if(!isset($paises) || !is_array($paises)) {
        $paises = [];
    }
    if(!isset($avatares) || !is_array($avatares)) {
        $avatares = [];
    }

    foreach (['username', 'password', 'nombre', 'pais', 'telefono', 'correo', 'avatar'] as $campo) {
        if (!isset($datosForm[$campo])) {
            $datosForm[$campo] = ($campo == 'avatar') ? 'default.svg' : '';
        }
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
<?php if ($esNuevo) { ?>
<?= $view->titulo('Crear usuario nuevo') ?>
<?php } else { ?>
<?= $view->titulo('Mis datos') ?>
<?php } ?>
<?= $view->divStart('', 'col-md-8 col-lg-6') ?>
<?= $view->formStart('novalidate') ?>
<?= $view->campo('Nombre de usuario', 'username', $datosForm['username'], 'text', $esNuevo ? '' : 'disabled') ?>
<?= $view->campo('Contraseña', 'password', $datosForm['password'], 'text') ?>
<?= $view->campo('Nombre completo', 'nombre', $datosForm['nombre']) ?>
<?= $view->selectCampo('País', $paises, 'pais', $datosForm['pais']) ?>
<?= $view->campo('Teléfono', 'telefono', $datosForm['telefono']) ?>
<?= $view->campo('Correo electrónico', 'correo', $datosForm['correo']) ?>
<?= $view->avatares($avatares, $datosForm['avatar']) ?>
<?= $view->boton('Confirmar datos', 'btn-danger', 'guardarPerfil') ?>
<?= $view->formEnd() ?>
<?php if (!$esNuevo) { ?>
<?= $view->titulo('Subir un avatar propio') ?>
<?= $view->formSubida() ?>
<?= $view->campoArchivo('Imagen (jpg, png, gif o webp, máx. 2 MB)', 'avatar_subido') ?>
<?= $view->boton('Subir avatar', 'btn-outline-danger', 'subirAvatar') ?>
<?= $view->formEnd() ?>
<?php } ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>
