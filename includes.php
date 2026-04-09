<?php
/* ===================================== */
/* FICHIER : includes.php                */
/* Fonctions communes                    */
/* ===================================== */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'database.php';

/* Initialiser la base dès qu'on ouvre l'application */
initializeDatabase();

/* Afficher le header */
function renderHeader()
{
    echo '
    <header class="site-header">
        <span class="site-title">DeviNet</span>
        <span class="site-subtitle">Jeu de devinettes</span>
    </header>
    ';
}

/* Afficher le footer */
function renderFooter()
{
    echo '
    <footer class="site-footer">
        ©2026 Tous droits réservés.
    </footer>
    ';
}

/* Nettoyer une donnée */
function cleanInput($data)
{
    return htmlspecialchars(trim($data));
}

/* Vérifier si un username existe */
function usernameExists($nom_utilisateur)
{
    try {
        $pdo = getDatabaseConnection();

        $sql = "SELECT id FROM compte_utilisateur WHERE nom_utilisateur = :nom_utilisateur";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom_utilisateur' => $nom_utilisateur
        ]);

        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    } finally {
        $pdo = null;
    }
}
?>