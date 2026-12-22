<?php
require_once 'mailer.php';

$nom = $_POST['nom'];
$email = $_POST['email'];

$objet = "confirmation d'inscription";
$message = "Bonjour $nom,\n\n";
$message = "Votre inscription a bien été enregistrée. \n\n";

$message = "Merci.";

envoiMail($email, $objet, $message);

echo "L'e-mail a été envoyé !";
?>