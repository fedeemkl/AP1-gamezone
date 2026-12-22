<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GameZone - Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <a href="index.php">Accueil</a> |
        <a href="jeux.php">Jeux</a> |
        <a href="tournois.php">Tournois</a> |
        <?php if (isset($_SESSION['id'])): ?>
            Bonjour <strong><?= htmlspecialchars($_SESSION['nom']) ?></strong> |
            <?php if ($_SESSION['type'] == 1): ?>
                <a href="joueurs.php">Joueurs</a> |
            <?php endif; ?>
            <a href="deconnexion.php">Déconnexion</a>
        <?php else: ?>
            <a href="connexion.php">Connexion</a> |
            <a href="inscription.php">Inscription</a>
        <?php endif; ?>
    </nav>
    <hr>

    <h1>Bienvenue sur GameZone</h1>
    <p>Consultez les <a href="tournois.php">tournois disponibles</a> et inscrivez-vous !</p>

</body>
</html>