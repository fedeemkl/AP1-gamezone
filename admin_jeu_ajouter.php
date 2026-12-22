<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

if (!isset($_SESSION['id']) || $_SESSION['type'] != 1) {
    header('Location: connexion.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $note        = $_POST['note'] ?? '';

    if ($nom === '') {
        $erreur = 'Le nom est obligatoire.';
    }
    elseif ($note === '' || $note < 0 || $note > 5) {
        $erreur = 'La note doit être entre 0 et 5.';
    }
    elseif (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
        $erreur = 'Erreur lors de l\'envoi du fichier.';
    }
    elseif ($_FILES['logo']['size'] > 2 * 1024 * 1024) {
        $erreur = 'L\'image est trop volumineuse (max 2 Mo).';
    }
    else {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $type = finfo_file($finfo, $_FILES['logo']['tmp_name']);
        finfo_close($finfo);

        $typesAutorises = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($typesAutorises[$type])) {
            $erreur = 'Format d\'image non autorisé (JPG, PNG ou WEBP uniquement).';
        } else {
            $extension  = $typesAutorises[$type];
            $nomFichier = uniqid('jeu_', true) . '.' . $extension;
            $chemin     = 'images/jeux/' . $nomFichier;

            if (!move_uploaded_file($_FILES['logo']['tmp_name'], $chemin)) {
                $erreur = 'Impossible d\'enregistrer l\'image.';
            } else {
                $sql = "INSERT INTO {$prefixe}jeu (nom, description, logo, note)
                        VALUES (:nom, :description, :logo, :note)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nom'         => $nom,
                    ':description' => $description,
                    ':logo'        => $nomFichier,
                    ':note'        => $note,
                ]);

                header('Location: jeux.php?ajoute=1');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un jeu - GameZone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Ajouter un jeu</h1>

    <?php if ($erreur): ?>
        <p style="color:red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Nom du jeu :</label>
        <input type="text" name="nom" required>

        <label>Description :</label>
        <textarea name="description" rows="4"></textarea>

        <label>Note (0 à 5) :</label>
        <input type="number" name="note" min="0" max="5" required>

        <label>Logo (JPG, PNG ou WEBP — max 2 Mo) :</label>
        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" required>

        <button type="submit">Ajouter le jeu</button>
    </form>

    <p><a href="jeux.php">Retour aux jeux</a></p>

</body>
</html>