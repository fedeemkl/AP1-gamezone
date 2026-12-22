<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

$estAdmin = isset($_SESSION['id']) && $_SESSION['type'] == 1;

$sql = "SELECT t.id, t.nom, t.date, j.nom AS jeu
        FROM {$prefixe}tournoi t
        INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
        ORDER BY t.date";
$resultat = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tournois - GameZone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav>
        <a href="index.php">Accueil</a> |
        <a href="jeux.php">Jeux</a> |
        <a href="tournois.php">Tournois</a> |
        <?php if (isset($_SESSION['id'])): ?>
            Bonjour <strong><?= htmlspecialchars($_SESSION['nom']) ?></strong> |
            <?php if ($estAdmin): ?>
                <a href="joueurs.php">Joueurs</a> |
            <?php endif; ?>
            <a href="deconnexion.php">Déconnexion</a>
        <?php else: ?>
            <a href="connexion.php">Connexion</a> |
            <a href="inscription.php">Inscription</a>
        <?php endif; ?>
    </nav>
    <hr>

    <h1>Liste des tournois</h1>

    <?php if (isset($_GET['inscrit'])): ?>
        <p style="color:green;">Inscription réussie !</p>
    <?php endif; ?>

    <?php if (isset($_GET['deja'])): ?>
        <p style="color:orange;">Vous êtes déjà inscrit à ce tournoi.</p>
    <?php endif; ?>

    <?php if ($estAdmin): ?>
        <p><a href="admin_tournois_form.php" class="btn">+ Créer un tournoi</a></p>
    <?php endif; ?>

    <table border="1" cellpadding="8">
        <tr>
            <th>Nom</th>
            <th>Jeu</th>
            <th>Date</th>
            <th>Action</th>
            <?php if ($estAdmin): ?>
                <th>Admin</th>
            <?php endif; ?>
        </tr>
        <?php foreach ($resultat as $tournoi): ?>
            <tr>
                <td><?= htmlspecialchars($tournoi['nom']) ?></td>
                <td><?= htmlspecialchars($tournoi['jeu']) ?></td>
                <td><?= htmlspecialchars($tournoi['date']) ?></td>
                <td>
                    <?php if (isset($_SESSION['id'])): ?>
                        <a href="inscrire.php?tournoi_id=<?= $tournoi['id'] ?>">
                            S'inscrire
                        </a>
                    <?php else: ?>
                        <a href="connexion.php">Connectez-vous pour vous inscrire</a>
                    <?php endif; ?>
                </td>
                <?php if ($estAdmin): ?>
                    <td>
                        <a href="admin_inscrits.php?tournoi_id=<?= $tournoi['id'] ?>">Inscrits</a> |
                        <a href="admin_tournois_form.php?id=<?= $tournoi['id'] ?>">Modifier</a> |
                        <a href="admin_tournois_supprimer.php?id=<?= $tournoi['id'] ?>"
                           onclick="return confirm('Supprimer ce tournoi ?');">Supprimer</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>