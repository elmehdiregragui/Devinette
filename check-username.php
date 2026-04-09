<?php
require_once 'includes.php';

$nom_utilisateur = cleanInput($_GET['nom_utilisateur'] ?? '');

if ($nom_utilisateur === '') {
    echo "";
    exit;
}

if (usernameExists($nom_utilisateur)) {
    echo "Ce nom d'utilisateur existe déjà.";
} else {
    echo "";
}
?>