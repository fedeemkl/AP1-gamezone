<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

//  1. VÉRIFICATION : utilisateur connecté obligatoire
if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit;
}

// 2. Récupérer le tournoi
$tournoi_id = $_GET['tournoi_id'] ?? '';

if ($tournoi_id === '') {
    header('Location: tournois.php');
    exit;
}

// 3. Vérifier que le tournoi existe
$sql = "SELECT id FROM {$prefixe}tournoi WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $tournoi_id]);

if (!$stmt->fetch()) {
    header('Location: tournois.php');
    exit;
}

// 4. Vérifier double inscription
$sql = "SELECT * FROM {$prefixe}inscrire
        WHERE joueur_id = :joueur_id AND tournoi_id = :tournoi_id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':joueur_id'  => $_SESSION['id'],
    ':tournoi_id' => $tournoi_id
]);

if ($stmt->fetch()) {
    header('Location: tournois.php?deja=1');
    exit;
}

// 5. Enregistrer l'inscription
$sql = "INSERT INTO {$prefixe}inscrire (joueur_id, tournoi_id)
        VALUES (:joueur_id, :tournoi_id)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':joueur_id'  => $_SESSION['id'],
    ':tournoi_id' => $tournoi_id
]);

header('Location: tournois.php?inscrit=1');
exit;