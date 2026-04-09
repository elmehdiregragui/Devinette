<?php
require_once 'includes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nom_utilisateur = cleanInput($_POST['nom_utilisateur'] ?? '');
$mot_de_passe = $_POST['mot_de_passe'] ?? '';

if ($nom_utilisateur === '' || $mot_de_passe === '') {
    $_SESSION['message_error'] = "Veuillez remplir tous les champs.";
    header('Location: index.php');
    exit;
}

try {
    $pdo = getDatabaseConnection();

    $sql = "SELECT * FROM compte_utilisateur WHERE nom_utilisateur = :nom_utilisateur";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom_utilisateur' => $nom_utilisateur
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
        $_SESSION['nom_utilisateur'] = $user['nom_utilisateur'];

        if (!isset($_SESSION['score_bon'])) {
            $_SESSION['score_bon'] = 0;
        }

        if (!isset($_SESSION['score_total'])) {
            $_SESSION['score_total'] = 0;
        }

        header('Location: form-jeu.php');
        exit;
    } else {
        $_SESSION['message_error'] = "Le nom d'utilisateur ou le mot de passe est incorrect.";
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['message_error'] = "Erreur de connexion : " . $e->getMessage();
    header('Location: index.php');
    exit;
} finally {
    $pdo = null;
}
?>