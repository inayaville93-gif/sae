<?php

$dsn = getenv('DB_DSN') ?: 'pgsql:dbname=boggle';   
$user = getenv('DB_USER') ?: null;
$pass = getenv('DB_PASS') ?: null;

$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      // en cas d'erreur SQL
]);