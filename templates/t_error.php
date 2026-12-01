<?php
    include_once ('vista/View.php');
    $view = new View();
    $title = "Error";
    $realMethodName = $methodName ?? '';
    $realErrorInfo = $errorInfo ?? 'unknown error';
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title) ?>
<?= $view->mainStart('container') ?>
<?= $view->divStart("Error: $realMethodName $realErrorInfo") ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>