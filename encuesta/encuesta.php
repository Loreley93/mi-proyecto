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
$satisfaccion = $_POST['rating'];
$gusto = isset($_POST['gustos']) ? implode(", ", $_POST['gustos']) : "";
$sugerencia = $_POST['comments'];

// --- 3. VALIDACIÓN BÁSICA ---
if (empty($satisfaccion) || empty($sugerencia)) {
    die("Error: Por favor, completa todos los campos obligatorios. <a href='encuesta.html'>Volver</a>");
}

// --- 4. INSERTAR DATOS EN LA BASE DE DATOS ---
$sql_insert = "INSERT INTO encuestas (satisfaccion, gusto, sugerencia) VALUES (?, ?, ?)";

// Preparar la sentencia
$stmt_insert = $conn->prepare($sql_insert);

// Verificar si la sentencia se preparó correctamente.
if ($stmt_insert === false) {
    die("Error al preparar la consulta de inserción: " . $conn->error);
}

$stmt_insert->bind_param("iss", $satisfaccion, $gusto, $sugerencia);

// Ejecutar la sentencia y verificar el resultado
if ($stmt_insert->execute()) {
    echo "¡Gracias por tu opinión! Nos ayuda a mejorar. <a href='index.html'>Volver a la página principal</a>";
} else {
    echo "Error: " . $stmt_insert->error;
}

// --- 5. CERRAR CONEXIONES ---
$stmt_insert->close();
$conn->close();

?>