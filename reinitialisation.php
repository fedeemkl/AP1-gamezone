<?php
session_start();
$prefixe = 'ap3_';
require_once 'data/conf.php';

$token = $_GET['token'] ?? '';

if ($token === '') {
    die("Lien invalide.");
}

// Vérifier le token
$sql = "SELECT * FROM {$prefixe}reset_password
        WHERE token = :token AND utilise = 0 AND expiration > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute([':token' => $token]);
$reset = $stmt->fetch();

if (!$reset) {
    die("Lien invalide, expiré ou déjà utilisé.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Choisir un nouveau mot de passe</h1>

    <?php if (isset($_GET['erreur'])): ?>
        <p style="color:red;">Les mots de passe ne correspondent pas ou sont trop courts.</p>
    <?php endif; ?>

    <form action="traitement_reinitialisation.php" method="POST">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <label>Nouveau mot de passe :</label>
        <input type="password" name="mdp" required minlength="6"><br><br>

        <label>Confirmer :</label>
        <input type="password" name="mdp2" required minlength="6"><br><br>

        <button type="submit">Changer le mot de passe</button>
    </form>

</body>
</html>