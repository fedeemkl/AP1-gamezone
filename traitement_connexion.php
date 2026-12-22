<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: connexion.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$mdp   = $_POST['mdp'] ?? '';

if ($email === '' || $mdp === '') {
    header('Location: connexion.php?erreur=1');
    exit;
}

$sql = "SELECT * FROM {$prefixe}joueur WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute([':email' => $email]);
$joueur = $stmt->fetch();

if ($joueur && password_verify($mdp, $joueur['mdp'])) {
    $_SESSION['id']     = $joueur['id'];
    $_SESSION['type']   = $joueur['type'];
    $_SESSION['nom']    = $joueur['nom'];
    $_SESSION['prenom'] = $joueur['prenom'];

    header('Location: index.php');
    exit;
}

header('Location: connexion.php?erreur=1');
exit;