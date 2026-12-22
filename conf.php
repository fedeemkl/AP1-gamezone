<?php
$prefixe = 'ap3_';

try {
    $pdo = new PDO('mysql:host=localhost;dbname=gamezone;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur BDD : ' . $e->getMessage());
}