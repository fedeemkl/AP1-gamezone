<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

// Protection admin
if (!isset($_SESSION['id']) || $_SESSION['type'] != 1) {
    header('Location: connexion.php');
    exit;
}

$id = $_GET['id'] ?? null;
$tournoi = ['nom' => '', 'date' => '', 'jeu_id' => ''];
$erreur = '';

// Mode modification : charger le tournoi
if ($id !== null) {
    $sql = "SELECT * FROM {$prefixe}tournoi WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $tournoi = $stmt->fetch();

    if (!$tournoi) {
        header('Location: tournois.php');
        exit;
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom    = trim($_POST['nom'] ?? '');
    $date   = $_POST['date'] ?? '';
    $jeu_id = $_POST['jeu_id'] ?? '';

    if ($nom === '' || $date === '' || $jeu_id === '') {
        $erreur = 'Tous les champs sont obligatoires.';
    } else {
        if ($id !== null) {
            // Modification
            $sql = "UPDATE {$prefixe}tournoi
                    SET nom = :nom, date = :date, jeu_id = :jeu_id
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom'    => $nom,
                ':date'   => $date,
                ':jeu_id' => $jeu_id,
                ':id'     => $id
            ]);
        } else {
            // Création
            $sql = "INSERT INTO {$prefixe}tournoi (nom, date, jeu_id)
                    VALUES (:nom, :date, :jeu_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom'    => $nom,
                ':date'   => $date,
                ':jeu_id' => $jeu_id
            ]);
        }

        header('Location: tournois.php');
        exit;
    }
}

// Récupérer les jeux
$sql = "SELECT id, nom FROM {$prefixe}jeu ORDER BY nom";
$jeux = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Modifier' : 'Créer' ?> un tournoi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1><?= $id ? 'Modifier' : 'Créer' ?> un tournoi</h1>

    <?php if ($erreur): ?>
        <p style="color:red;"><?= $erreur ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nom du tournoi :</label>
        <input type="text" name="nom" required
               value="<?= htmlspecialchars($tournoi['nom']) ?>">

        <label>Date :</label>
        <input type="date" name="date" required
               value="<?= htmlspecialchars($tournoi['date']) ?>">

        <label>Jeu :</label>
        <select name="jeu_id" required>
            <option value="">-- Choisir un jeu --</option>
            <?php foreach ($jeux as $jeu): ?>
                <option value="<?= $jeu['id'] ?>"
                    <?= $jeu['id'] == $tournoi['jeu_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($jeu['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"><?= $id ? 'Modifier' : 'Créer' ?></button>
    </form>

    <p><a href="tournois.php">Retour aux tournois</a></p>

</body>
</html>