<?php
$dsn = "mysql:host=localhost;dbname=apostas;charset=utf8";
$user = "root";
$pass = "";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // **Define o fuso horário da sessão do MySQL**
    $pdo->exec("SET time_zone = '-03:00'");
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
