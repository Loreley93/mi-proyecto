<?php
// --- 1. CONEXIÓN A LA BASE DE DATOS ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registro_usuarios";

// Crear la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar si hay errores de conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// --- 2. OBTENER DATOS DEL FORMULARIO ---
$nombre_completo = $_POST['name'];
$numero_telefono = $_POST['phone'];
$servicio = $_POST['service'];
$fecha = $_POST['date'];
$hora = $_POST['time'];

// --- 3. VALIDACIONES BÁSICAS ---
if (empty($nombre_completo) || empty($numero_telefono) || empty($servicio) || empty($fecha) || empty($hora)) {
    die("Error: Todos los campos son obligatorios. <a href='agenda.html'>Volver</a>");
}

// --- 4. INSERTAR DATOS EN LA BASE DE DATOS ---
$sql_insert = "INSERT INTO reservas (nombre, telefono, servicio, fecha, hora) VALUES (?, ?, ?, ?, ?)";

// Preparar la sentencia
$stmt_insert = $conn->prepare($sql_insert);

// Verifica si la sentencia se preparó correctamente.
if ($stmt_insert === false) {
    die("Error al preparar la consulta de inserción: " . $conn->error);
}

$stmt_insert->bind_param("sssss", $nombre_completo, $numero_telefono, $servicio, $fecha, $hora);

// Ejecutar la sentencia y verificar el resultado
if ($stmt_insert->execute()) {
    echo "¡Cita agendada exitosamente! Nos pondremos en contacto contigo. <a href='index.html'>Volver</a>";
} else {
    // Si hay un error, lo mostramos.
    echo "Error: " . $stmt_insert->error;
}

// --- 5. CERRAR CONEXIONES ---
$stmt_insert->close();
$conn->close();

?>