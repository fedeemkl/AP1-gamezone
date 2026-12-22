<?php
session_start();

// Si déjà connecté, pas besoin de s'inscrire
if (isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// Messages d'erreur selon le code dans l'URL
$messages = [
    'champs' => 'Tous les champs sont obligatoires.',
    'email'  => 'Email invalide.',
    'mdp'    => 'Les mots de passe ne correspondent pas.',
    'court'  => 'Le mot de passe doit faire au moins 6 caractères.',
    'existe' => 'Cet email est déjà utilisé.',
];
$code = $_GET['erreur'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - GameZone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Créer un compte</h1>

    <?php if (isset($messages[$code])): ?>
        <p style="color:red;"><?= $messages[$code] ?></p>
    <?php endif; ?>

    <form action="traitement_inscription.php" method="POST">
        <label>Nom :</label>
        <input type="text" name="nom" required><br><br>

        <label>Prénom :</label>
        <input type="text" name="prenom" required><br><br>

        <label>Email :</label>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe :</label>
        <input type="password" name="mdp" required minlength="6"><br><br>

        <label>Confirmer le mot de passe :</label>
        <input type="password" name="mdp2" required minlength="6"><br><br>

        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
    <p><a href="index.php">Retour à l'accueil</a></p>

</body>
</html>