<?php
    function getData(string $nFichero) {
        $datos_fichero = [];
        $fichero = @fopen($nFichero, "r");
        if ($fichero) {
            while (($datos_linea = fgetcsv($fichero, separator:"\t", escape:"\\")) != false) {
                $datos_fichero[] = $datos_linea;
            }
        }
        // echo "<pre>";
        // print_r($datos_fichero);
        // echo "</pre>";
        return $datos_fichero;
    }

    // persistencia _> no es temporal, los datos que deben estar toda al vida del programa, no sesiones, no cookie(son temporales)
    // un modelo por unidad lógica

    