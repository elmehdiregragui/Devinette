<?php
require_once 'includes.php';

/* Vérifier que le formulaire est soumis */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form-inscription.php');
    exit;
}

/* Récupérer les données */
$nom_utilisateur = cleanInput($_POST['nom_utilisateur'] ?? '');
$mot_de_passe = $_POST['mot_de_passe'] ?? '';
$confirmer_mot_de_passe = $_POST['confirmer_mot_de_passe'] ?? '';

/* Validation */
if ($nom_utilisateur === '' || $mot_de_passe === '' || $confirmer_mot_de_passe === '') {
    $_SESSION['message_error'] = "Veuillez remplir tous les champs.";
    header('Location: form-inscription.php');
    exit;
}

if ($mot_de_passe !== $confirmer_mot_de_passe) {
    $_SESSION['message_error'] = "Vous avez saisi 2 mots de passe différents.";
    header('Location: form-inscription.php');
    exit;
}

if (usernameExists($nom_utilisateur)) {
    $_SESSION['message_error'] = "Ce nom d'utilisateur existe déjà.";
    header('Location: form-inscription.php');
    exit;
}

/* Insertion dans la base */
try {
    $pdo = getDatabaseConnection();

    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $sql = "INSERT INTO compte_utilisateur(nom_utilisateur, mot_de_passe)
            VALUES(:nom_utilisateur, :mot_de_passe)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom_utilisateur' => $nom_utilisateur,
        ':mot_de_passe' => $mot_de_passe_hash
    ]);

    session_start();
$_SESSION['username'] = $username;

header("Location: form-jeu.php");
exit();
} catch (PDOException $e) {
    $_SESSION['message_error'] = "Erreur lors de l'inscription : " . $e->getMessage();
    header('Location: form-inscription.php');
    exit;
} finally {
    $pdo = null;
}
?>