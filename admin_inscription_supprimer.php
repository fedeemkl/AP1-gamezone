<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

// 🔒 Protection admin
if (!isset($_SESSION['id']) || $_SESSION['type'] != 1) {
    header('Location: connexion.php');
    exit;
}

$tournoi_id = $_GET['tournoi_id'] ?? '';
$joueur_id  = $_GET['joueur_id'] ?? '';

if ($tournoi_id === '' || $joueur_id === '') {
    header('Location: tournois.php');
    exit;
}

$sql = "DELETE FROM {$prefixe}inscrire
        WHERE tournoi_id = :tournoi_id AND joueur_id = :joueur_id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':tournoi_id' => $tournoi_id,
    ':joueur_id'  => $joueur_id
]);

header('Location: admin_inscrits.php?tournoi_id=' . $tournoi_id);
exit;