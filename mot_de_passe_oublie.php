<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié - GameZone</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Mot de passe oublié</h1>

    <?php if (isset($_GET['envoye'])): ?>
        <p style="color:green;">
            Si un compte existe avec cet email, un lien de réinitialisation a été envoyé.
        </p>
    <?php endif; ?>

    <form action="traitement_mdp_oublie.php" method="POST">
        <label>Votre email :</label>
        <input type="email" name="email" required><br><br>
        <button type="submit">Envoyer le lien</button>
    </form>

    <p><a href="connexion.php">Retour à la connexion</a></p>

</body>
</html>