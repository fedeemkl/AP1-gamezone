<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['token'] ?? '';
$mdp   = $_POST['mdp'] ?? '';
$mdp2  = $_POST['mdp2'] ?? '';

// Vérifications
if ($token === '' || $mdp === '' || $mdp !== $mdp2 || strlen($mdp) < 6) {
    header('Location: reinitialisation.php?token=' . urlencode($token) . '&erreur=1');
    exit;
}

// Revérifier le token (il a pu expirer entre-temps)
$sql = "SELECT * FROM {$prefixe}reset_password
        WHERE token = :token AND utilise = 0 AND expiration > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute([':token' => $token]);
$reset = $stmt->fetch();

if (!$reset) {
    die("Lien invalide, expiré ou déjà utilisé.");
}

// Hasher le nouveau mdp
$hash = password_hash($mdp, PASSWORD_DEFAULT);

// Mettre à jour le joueur
$sql = "UPDATE {$prefixe}joueur SET mdp = :mdp WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':mdp' => $hash,
    ':id'  => $reset['joueur_id']
]);

// Invalider le token
$sql = "UPDATE {$prefixe}reset_password SET utilise = 1 WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $reset['id']]);

// Redirection
header('Location: connexion.php?reset=ok');
exit;