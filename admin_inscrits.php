<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

// 🔒 Protection admin
if (!isset($_SESSION['id']) || $_SESSION['type'] != 1) {
    header('Location: connexion.php');
    exit;
}

$tournoi_id = $_GET['tournoi_id'] ?? '';

if ($tournoi_id === '') {
    header('Location: tournois.php');
    exit;
}

// Récupérer le tournoi
$sql = "SELECT t.nom, t.date, j.nom AS jeu
        FROM {$prefixe}tournoi t
        INNER JOIN {$prefixe}jeu j ON t.jeu_id = j.id
        WHERE t.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $tournoi_id]);
$tournoi = $stmt->fetch();

if (!$tournoi) {
    header('Location: tournois.php');
    exit;
}

// Récupérer les inscrits
$sql = "SELECT j.id, j.nom, j.prenom, j.email
        FROM {$prefixe}inscrire i
        INNER JOIN {$prefixe}joueur j ON i.joueur_id = j.id
        WHERE i.tournoi_id = :id
        ORDER BY j.nom, j.prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $tournoi_id]);
$inscrits = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscrits - <?= htmlspecialchars($tournoi['nom']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Inscrits au tournoi "<?= htmlspecialchars($tournoi['nom']) ?>"</h1>
    <p>Jeu : <?= htmlspecialchars($tournoi['jeu']) ?> — Date : <?= htmlspecialchars($tournoi['date']) ?></p>

    <?php if (empty($inscrits)): ?>
        <p>Aucun joueur inscrit pour le moment.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php foreach ($inscrits as $j): ?>
                <tr>
                    <td><?= htmlspecialchars($j['nom']) ?></td>
                    <td><?= htmlspecialchars($j['prenom']) ?></td>
                    <td><?= htmlspecialchars($j['email']) ?></td>
                    <td>
                        <a href="admin_inscription_supprimer.php?tournoi_id=<?= $tournoi_id ?>&joueur_id=<?= $j['id'] ?>"
                           onclick="return confirm('Supprimer cette inscription ?');">
                            Supprimer
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p><a href="tournois.php">Retour aux tournois</a></p>

</body>
</html>