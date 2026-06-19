<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=projetphp;charset=utf8', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $e) {
    die('Erreur de connexion Wamp : ' . $e->getMessage());
}