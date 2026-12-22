<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

if (!isset($_SESSION['id']) || $_SESSION['type'] != 1) {
    header('Location: connexion.php');
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM {$prefixe}jeu WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$jeu = $stmt->fetch();

if (!$jeu) {
    header('Location: jeux.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $note        = $_POST['note'] ?? '';

    if ($nom === '') {
        $erreur = 'Le nom est obligatoire.';
    } elseif ($note < 0 || $note > 5) {
        $erreur = 'La note doit être entre 0 et 5.';
    } else {
        $sql = "UPDATE {$prefixe}jeu
                SET nom = :nom, description = :description, note = :note
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'         => $nom,
            ':description' => $description,
            ':note'        => $note,
            ':id'          => $id
        ]);

        header('Location: jeux.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un jeu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Modifier le jeu "<?= $jeu['nom'] ?>"</h1>

    <?php if ($erreur != ''): ?>
        <p style="color:red;"><?= $erreur ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nom du jeu :</label>
        <input type="text" name="nom" required value="<?= $jeu['nom'] ?>">

        <label>Description :</label>
        <textarea name="description" rows="4"><?= $jeu['description'] ?></textarea>

        <label>Note (0 à 5) :</label>
        <input type="number" name="note" min="0" max="5" required value="<?= $jeu['note'] ?>">

        <button type="submit">Modifier</button>
    </form>

    <p><a href="jeux.php">Retour aux jeux</a></p>

</body>
</html>