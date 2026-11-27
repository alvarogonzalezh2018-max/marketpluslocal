<?php
function conectar(): PDO
{
    $host = getenv('DB_HOST') ?: 'localhost';
    $db = getenv('DB_NAME') ?: 'cca92205_marketplus_db';
    $user = getenv('DB_USER') ?: 'marketplus';
    $pass = getenv('DB_PASSWORD');

    if ($pass === false || $pass === '') {
        throw new RuntimeException('La variable de entorno DB_PASSWORD no está configurada.');
    }

    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    return $pdo;
}

/*
Implementacion anterior; la contrasena se retiro para no conservar credenciales
en el codigo fuente:
function conectar(){
    $host = 'localhost';
    $db   = 'cca92205_marketplus_db';
    $user = 'cca92205_marketplus';
    $pass = '[retirada]';
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
*/
?>