<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

// Protection admin
if (!isset($_SESSION['id']) || $_SESSION['type'] != 1) {
    header('Location: connexion.php');
    exit;
}

$id = $_GET['id'] ?? '';

if ($id === '') {
    header('Location: tournois.php');
    exit;
}

// 1. Supprimer les inscriptions liées
$sql = "DELETE FROM {$prefixe}inscrire WHERE tournoi_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

// 2. Supprimer le tournoi
$sql = "DELETE FROM {$prefixe}tournoi WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header('Location: tournois.php');
exit;