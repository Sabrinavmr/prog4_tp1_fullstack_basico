<?php #conexion.php
# Datos de conexión a la base de datos
$host = "localhost"; #Servidor de base de datos
$usuario = "root"; #Usuario de la base de datos
$password = ""; #Contraseña de la base de datos
$base_datos = "utn_db"; #Nombre de la base de datos

# Crear conexión a la base de datos
$conn = new mysqli($host, $usuario, $password, $base_datos);

# Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: ". $conn->connect_error); #Si hay un error de conexión, se muestra un mensaje y se detiene la ejecución
}



