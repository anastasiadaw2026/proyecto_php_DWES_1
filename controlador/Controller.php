<?php
class Controller {
	public function main() : void {
        include ('templates/t_landing.php');
    }

	public function connect(): void {
		// aquí guardará la sesión y eso en la parte de modelo

		// por otro lado en la parte de vista puedo hacer que cambie el header
		include ('templates/t_loged_landing.php');
	}

	public function disconnect(): void {
		include ('templates/t_landing.php');
	}

	public function perfil() {

	}

	public function pedido() {
		
	}

	public function carta() {
		
	}

	public function mejoresClientes() {
		
	}

	public function showActionNotDefinedError() : void {
        $errorInfo = 'Action not defined';
        include ('templates/t_error.php');
    }

    public function showMethodError(string $methodName) : void {
        $errorInfo = 'method not found';
        include ('templates/t_error.php');
    }
}