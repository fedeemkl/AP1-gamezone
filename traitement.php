<?php
$prefixe = 'ap3_';
require_once 'data/conf.php';
require_once 'mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nom    = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email  = trim($_POST['email'] ?? '');
$jeu_id = $_POST['jeu_id'] ?? '';

if ($nom === '' || $prenom === '' || $email === '' || $jeu_id === '') {
    die('Tous les champs sont obligatoires.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Email invalide.');
}

$sql = "INSERT INTO {$prefixe}joueur (nom, prenom, email, jeu_id)
        VALUES (:nom, :prenom, :email, :jeu_id)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nom'    => $nom,
    ':prenom' => $prenom,
    ':email'  => $email,
    ':jeu_id' => $jeu_id
]);

$objet   = "Confirmation d'inscription";
$message = "Bonjour $prenom,\n\n";
$message .= "Votre inscription a bien été enregistrée.\n\n";
$message .= "Merci.";

envoiMail($email, $objet, $message);

header('Location: joueurs.php');
exit;