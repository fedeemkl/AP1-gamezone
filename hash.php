<?php
$mdp = 'admin123';
$hash = password_hash($mdp, PASSWORD_DEFAULT);
echo "Hash : " . $hash . "<br>";
echo "Vérification : " . (password_verify($mdp, $hash) ? "OK ✅" : "KO ❌") . "<br>";