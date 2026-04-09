<?php
require_once 'includes.php';

if (!isset($_SESSION['nom_utilisateur'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form-jeu.php');
    exit;
}

/* Récupérer les 5 choix sans bloquer le 0 */
$choix_bruts = [
    $_POST['choix1'] ?? '',
    $_POST['choix2'] ?? '',
    $_POST['choix3'] ?? '',
    $_POST['choix4'] ?? '',
    $_POST['choix5'] ?? ''
];

/* Vérifier que les 5 cases sont remplies */
if (in_array('', $choix_bruts, true)) {
    $_SESSION['message_error'] = "Veuillez glisser-déposer 5 nombres avant de jouer.";
    header('Location: form-jeu.php');
    exit;
}

/* Convertir les valeurs en entiers */
$choix = array_map('intval', $choix_bruts);

/* Scénario 10 : forcer les 5 nombres générés */
$numeros_generes = [0, 4, 2, 1, 3];

/* Compter combien de bons nombres ont été devinés */
$bons_nombres = array_intersect($choix, $numeros_generes);
$nombre_trouves = count($bons_nombres);

/* Initialiser le score si nécessaire */
if (!isset($_SESSION['score_bon'])) {
    $_SESSION['score_bon'] = 0;
}

if (!isset($_SESSION['score_total'])) {
    $_SESSION['score_total'] = 0;
}

/* Mettre à jour le score */
$_SESSION['score_bon'] += $nombre_trouves;
$_SESSION['score_total'] += 5;

/* Sauvegarder les résultats pour affichage */
$_SESSION['generated_numbers'] = $numeros_generes;
$_SESSION['guessed_numbers'] = $choix;

/* Message selon le résultat */
if ($nombre_trouves === 5) {
    $_SESSION['game_result_message'] = "Résultat : Vous avez deviné tous les chiffres que nous avons générés ! Vous êtes un EXCELLENT devin !";
    $_SESSION['game_border_class'] = "border-green";
} elseif ($nombre_trouves > 0) {
    $liste = implode(" , ", $bons_nombres);
    $_SESSION['game_result_message'] = "Résultat : Vous avez deviné $nombre_trouves des nombres que nous avons générés qui sont '$liste'. Vous êtes un BON devin !";
    $_SESSION['game_border_class'] = "border-yellow";
} else {
    $_SESSION['game_result_message'] = "Vous n'avez deviné aucun des chiffres que nous avons générés ! Réessayez, ça marchera la prochaine fois!";
    $_SESSION['game_border_class'] = "border-blue";
}

header('Location: form-jeu.php');
exit;
?>