<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';
require_once 'mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mot_de_passe_oublie.php');
    exit;
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: mot_de_passe_oublie.php');
    exit;
}

// Chercher le joueur
$sql = "SELECT id, nom, prenom FROM {$prefixe}joueur WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute([':email' => $email]);
$joueur = $stmt->fetch();

if ($joueur) {
    // Générer un token aléatoire (32 octets → 64 caractères hex)
    $token = bin2hex(random_bytes(32));

    // Expiration : dans 1 heure
    $expiration = date('Y-m-d H:i:s', strtotime('+1 hour'));

    // Insérer le token
    $sql = "INSERT INTO {$prefixe}reset_password (joueur_id, token, expiration)
            VALUES (:joueur_id, :token, :expiration)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':joueur_id'  => $joueur['id'],
        ':token'      => $token,
        ':expiration' => $expiration
    ]);

    // Construire le lien (adapte le chemin si besoin)
    $lien = "http://localhost/ap3/reinitialisation.php?token=" . urlencode($token);

    // Préparer et envoyer l'email
    $objet   = "Réinitialisation de votre mot de passe";
    $message = "Bonjour {$joueur['prenom']},\n\n";
    $message .= "Vous avez demandé à réinitialiser votre mot de passe.\n\n";
    $message .= "Cliquez sur ce lien (valable 1 heure) :\n";
    $message .= $lien . "\n\n";
    $message .= "Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.";

    envoiMail($email, $objet, $message);
}

// Toujours le même message
header('Location: mot_de_passe_oublie.php?envoye=1');
exit;