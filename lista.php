<?php


ini_set('display_errors', 1);
#Habilita la visualización de errores en el navegador para facilitar la depuración

error_reporting(E_ALL);
#Configura el nivel de reporte de errores para mostrar todos los errores, advertencias y avisos

include("conexion.php");

// Obtener acción = BUSCAR
//Te permite hacer distintas funciones en un mismo archivo

$action = $_GET['action'] ?? "";

// Verificar acción
if ($action == "BUSCAR") {

    $usuario = $_GET['usuario'] ?? "";

    if ($usuario != "") {
        $sql = "SELECT id, usuario, bloqueado, apellido, nombre 
                FROM usuarios_utn 
                WHERE usuario LIKE '%$usuario%'";
    } else {
        $sql = "SELECT id, usuario, bloqueado, apellido, nombre 
                FROM usuarios_utn";
    }

    // Ejecutar consulta
    $resultado = $conn->query($sql);
    $usuario = $conn->real_escape_string($usuario);

    $usuarios = [];

    while ($fila = $resultado->fetch_assoc()) {
        $usuarios[] = $fila;
    }

    echo json_encode($usuarios);
}


//nueva funcion : bloquear usuario
if ($action == "BLOQUEAR") {

    $id = $_GET['id'] ?? ""; // Obtener el ID del usuario a bloquear o desbloquear
    $estado = $_GET['estado'] ?? ""; // Obtener el nuevo estado (1 para bloquear, 0 para desbloquear)

    if ($id == "" || $estado == "") { // Verificar que se hayan proporcionado ambos parámetros
        echo json_encode([ //
            "respuesta" => "ERROR",
            "mje" => "Faltan datos"
        ]);
        exit;
    }

    $sql = "UPDATE usuarios_utn 
            SET bloqueado='$estado' 
            WHERE id=$id";
    //construye una consulta SQL para actualizar el estado de bloqueo del usuario con el ID especificado
   
   
    if ($conn->query($sql)) { // Ejecuta la consulta y verifica si se ejecutó correctamente
        echo json_encode([
            "respuesta" => "OK",
            "mje" => "Estado actualizado" // Devuelve una respuesta JSON indicando que la actualización fue exitosa
        ]);
    } else {
        echo json_encode([
            "respuesta" => "ERROR",
            "mje" => "Error al actualizar" // Devuelve una respuesta JSON indicando que hubo un error al intentar actualizar el estado
        ]);
    }
}


$conn->close();
?>

