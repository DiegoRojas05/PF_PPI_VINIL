<?php
    date_default_timezone_set('America/Mexico_City');

    $host = 'db';
    $db   = 'zogo_vinil';
    $user = 'root';
    $pass = 'root_password';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $conn = new mysqli($host, $user, $pass, $db);
        $conn->set_charset('utf8mb4');
        $conn->query("SET time_zone = '-06:00'");
    } catch (mysqli_sql_exception $e) {
        die('Error de conexión a la base de datos: ' . $e->getMessage());
    }
?>