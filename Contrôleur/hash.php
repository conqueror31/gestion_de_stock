<?php
function hashPassword($password) {
    // Utiliser password_hash pour hacher le mot de passe
    return password_hash($password, PASSWORD_DEFAULT);
}
function verifyPassword($password, $hash) {
    // Utiliser password_verify pour vérifier le mot de passe
    return password_verify($password, $hash);
}


?>