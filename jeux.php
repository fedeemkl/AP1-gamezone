<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

$estAdmin = isset($_SESSION['id']) && $_SESSION['type'] == 1;

$requete = "SELECT id, nom, description, logo, note FROM {$prefixe}jeu";
$resultat = $pdo->query($requete);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GameZone - Les jeux</title>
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

    <h1>Les jeux disponibles</h1>

    <?php if (isset($_GET['ajoute'])): ?>
        <p style="color:green;">Jeu ajouté avec succès !</p>
    <?php endif; ?>

    <?php if ($estAdmin): ?>
        <p><a href="admin_jeu_ajouter.php" class="btn">+ Ajouter un jeu</a></p>
    <?php endif; ?>

    <?php if (empty($resultat)): ?>
        <p>Aucun jeu disponible pour le moment.</p>
    <?php else: ?>
        <?php foreach ($resultat as $jeu): ?>
            <div class="jeu">
                <h2><?= htmlspecialchars($jeu['nom']) ?></h2>

                <?php if (!empty($jeu['description'])): ?>
                    <p><?= htmlspecialchars($jeu['description']) ?></p>
                <?php else: ?>
                    <p><em>Pas de description</em></p>
                <?php endif; ?>

                <?php if (!empty($jeu['logo'])): ?>
                    <img src="images/jeux/<?= htmlspecialchars($jeu['logo']) ?>"
                         alt="Logo de <?= htmlspecialchars($jeu['nom']) ?>"
                         width="150">
                <?php else: ?>
                    <p><em>Pas de logo</em></p>
                <?php endif; ?>

                <?php
                $couleur = 'black';
                if ($jeu['note'] == 0) {
                    $couleur = 'red';
                }
                if ($jeu['note'] == 5) {
                    $couleur = 'green';
                }
                ?>
                <p style="color:<?= $couleur ?>;">
                    Note : <?= $jeu['note'] ?>/5
                </p>

                <?php if ($estAdmin): ?>
                    <p><a href="admin_jeu_modifier.php?id=<?= $jeu['id'] ?>" class="btn">Modifier</a></p>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <p><a href="index.php">Retour</a></p>

</body>
</html>