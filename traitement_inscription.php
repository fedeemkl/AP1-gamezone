<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

// Sécurité : uniquement en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inscription.php');
    exit;
}

// Récupérer et nettoyer
$nom    = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email  = trim($_POST['email'] ?? '');
$mdp    = $_POST['mdp'] ?? '';
$mdp2   = $_POST['mdp2'] ?? '';

// Vérifications
if ($nom === '' || $prenom === '' || $email === '' || $mdp === '') {
    header('Location: inscription.php?erreur=Champs+vides');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: inscription.php?erreur=Email+invalide');
    exit;
}

if ($mdp !== $mdp2) {
    header('Location: inscription.php?erreur=Mots+de+passe+diff%C3%A9rents');
    exit;
}

if (strlen($mdp) < 6) {
    header('Location: inscription.php?erreur=Mot+de+passe+trop+court');
    exit;
}

// Vérifier que l'email n'existe pas déjà
$sql = "SELECT id FROM {$prefixe}joueur WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute([':email' => $email]);

if ($stmt->fetch()) {
    header('Location: inscription.php?erreur=Email+d%C3%A9j%C3%A0+utilis%C3%A9');
    exit;
}

// Hasher le mot de passe
$hash = password_hash($mdp, PASSWORD_DEFAULT);

// Insérer le joueur
$sql = "INSERT INTO {$prefixe}joueur (nom, prenom, email, mdp, type)
        VALUES (:nom, :prenom, :email, :mdp, 0)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nom'    => $nom,
    ':prenom' => $prenom,
    ':email'  => $email,
    ':mdp'    => $hash
]);

// Rediriger vers connexion
header('Location: connexion.php?inscription=ok');
exit;