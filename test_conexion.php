<?php
#test_conexion.php

ini_set('display_errors', 1); #Habilita la visualización de errores
error_reporting(E_ALL); #Configura el nivel de reporte de errores para mostrar todos los errores


#Archivo de prueba para verificar la conexión a la base de datos
include("conexion.php");

#Si la conexión es exitosa, se muestra un mensaje indicando que la conexión fue exitosa
echo json_encode([
    "respuesta" => "OK",
    "mje" => "Conexion exitosa"
]);
?>