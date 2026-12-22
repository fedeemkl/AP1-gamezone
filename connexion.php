<?php
session_start();
if (isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - GameZone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Connexion</h1>
    <?php if (isset($_GET['inscription'])): ?>
    <p style="color:green;">Compte créé avec succès ! Vous pouvez vous connecter.</p>
<?php endif; ?>

<?php if (isset($_GET['reset'])): ?>
    <p style="color:green;">Mot de passe modifié ! Vous pouvez vous connecter.</p>
<?php endif; ?>
    <?php if (isset($_GET['inscription'])): ?>
    <p style="color:green;">Compte créé avec succès ! Vous pouvez vous connecter.</p>
<?php endif; ?>

    <?php if (isset($_GET['erreur'])): ?>
        <p style="color:red;">Email ou mot de passe incorrect.</p>
    <?php endif; ?>

    <form action="traitement_connexion.php" method="POST">
        <label>Email :</label>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe :</label>
        <input type="password" name="mdp" required><br><br>

        <button type="submit">Se connecter</button>
    </form>
    <p><a href="mot_de_passe_oublie.php">Mot de passe oublié ?</a></p>

    <p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>