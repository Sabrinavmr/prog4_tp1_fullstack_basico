<?php
include("conexion.php");

// Obtener parámetros desde la URL
$user = $_GET['user'] ?? "";
$pass = $_GET['pass'] ?? "";

// Validar datos
if ($user == "" || $pass == "") {
    echo json_encode([
        "respuesta" => "ERROR",
        "mje" => "Faltan datos"
    ]);
    exit;
}

// Consulta SQL
$sql = "SELECT * FROM usuarios_utn 
        WHERE usuario='$user' 
        AND clave='$pass'";

$resultado = $conn->query($sql);

// Procesar resultado
if ($resultado && $resultado->num_rows > 0) {
    echo json_encode([
        "respuesta" => "OK",
        "mje" => "Ingreso válido. Usuario $user"
    ]);
} else {
    echo json_encode([
        "respuesta" => "ERROR",
        "mje" => "Ingreso inválido"
    ]);
}

// Cerrar conexión
$conn->close();
?>