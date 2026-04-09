<?php
require_once 'includes.php';

/* Détruire la session */
session_unset();
session_destroy();

/* Redirection vers la connexion */
header('Location: index.php');
exit;
?>