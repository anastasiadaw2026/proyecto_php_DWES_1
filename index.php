<?php
include "controlador/Controller.php";

//$action = $_GET['action'] ?? 'main';
if (!isset($_GET['action'])) {
	$action = "main";
} else if (empty($_GET['action'])) {
	$action = "showActionNotDefinedError";
} else {
	$action = $_GET['action'];
}

$controller = new Controller();
if(method_exists($controller, $action)) {

    $reflection = new ReflectionMethod($controller, $action);
    if (!$reflection->isPublic()) {
	    $controller->showMethodError($action);
    } else {
        //middleware
	    $controller->$action();
    }
} else {
	$controller->showMethodError($action);
}
?>