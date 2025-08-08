<?php 
function conectar() {
    $host = "localhost";
    $db = "gestorproyectos";
    $user = "root";
    $pass = "12345678"; // cambia si tienes contraseña

    try {
        return new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    } catch (PDOException $e) {
        die("Error DB: " . $e->getMessage());
    }
}

// ✅ Esto crea la conexión global
$pdo = conectar();
