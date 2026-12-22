<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit;
}
if ($_SESSION['type'] != 1) {
    header('Location: index.php');
    exit;
}

$sql = "SELECT nom, prenom, email FROM {$prefixe}joueur";
$resultat = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GameZone - Joueurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <a href="index.php">Accueil</a> |
        <a href="jeux.php">Jeux</a> |
        <a href="tournois.php">Tournois</a> |
        Bonjour <strong><?= htmlspecialchars($_SESSION['nom']) ?></strong> |
        <a href="joueurs.php">Joueurs</a> |
        <a href="deconnexion.php">Déconnexion</a>
    </nav>
    <hr>

    <h1>Liste des joueurs</h1>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
        </tr>
        <?php foreach ($resultat as $joueur): ?>
            <tr>
                <td><?= htmlspecialchars($joueur['nom']) ?></td>
                <td><?= htmlspecialchars($joueur['prenom']) ?></td>
                <td><?= htmlspecialchars($joueur['email']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>