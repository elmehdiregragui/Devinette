<?php
/* ===================================== */
/* FICHIER : database.php                */
/* Gestion de la base de données MySQL   */
/* ===================================== */

/* Paramètres de connexion MySQL */
define('DB_HOST', 'localhost');
define('DB_NAME', 'jeu_devinette');
define('DB_USER', 'root');
define('DB_PASS', '');

/* Fonction pour créer la base de données si elle n'existe pas */
function createDatabaseIfNotExists()
{
    try {
        /* Connexion sans choisir une base au début */
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";charset=utf8mb4",
            DB_USER,
            DB_PASS
        );

        /* Activer les exceptions PDO */
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        /* Création de la base de données */
        $sql = "CREATE DATABASE IF NOT EXISTS jeu_devinette
                CHARACTER SET utf8mb4
                COLLATE utf8mb4_general_ci";

        $pdo->exec($sql);
    } catch (PDOException $e) {
        die("Erreur lors de la création de la base de données : " . $e->getMessage());
    } finally {
        $pdo = null;
    }
}

/* Fonction pour se connecter à la base de données */
function getDatabaseConnection()
{
    try {
        /* Créer la base si elle n'existe pas encore */
        createDatabaseIfNotExists();

        /* Connexion à la base */
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS
        );

        /* Mode exception */
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
}

/* Fonction pour créer la table utilisateur */
function createTableIfNotExists()
{
    try {
        $pdo = getDatabaseConnection();

        $sql = "CREATE TABLE IF NOT EXISTS compte_utilisateur(
                    id INT(10) PRIMARY KEY AUTO_INCREMENT,
                    nom_utilisateur VARCHAR(190) NOT NULL UNIQUE,
                    mot_de_passe VARCHAR(190) NOT NULL
                ) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";

        $pdo->exec($sql);
    } catch (PDOException $e) {
        die("Erreur lors de la création de la table : " . $e->getMessage());
    } finally {
        $pdo = null;
    }
}

/* Fonction pour insérer les comptes de test s'ils n'existent pas */
function insertDummyUsersIfNotExists()
{
    try {
        $pdo = getDatabaseConnection();

        $users = [
            [
                'nom_utilisateur' => 'sonic12345',
                'mot_de_passe' => '$2y$10$AMyb4cbGSWSvEcQxt91ZVu5r5OV7/3mMZl7tn8wnZrJ1ddidYfVYW'
            ],
            [
                'nom_utilisateur' => 'asterix2023',
                'mot_de_passe' => '$2y$10$Lpd3JsgFW9.x2ft6Qo9h..xmtm82lmSuv/vaQKs9xPJ4rhKlMJAF.'
            ],
            [
                'nom_utilisateur' => 'pokemon527',
                'mot_de_passe' => '$2y$10$FRAyAIK6.TYEEmbOHF4JfeiBCdWFHcqRTILM7nF/7CPjE3dNEWj3W'
            ]
        ];

        foreach ($users as $user) {
            $checkSql = "SELECT id FROM compte_utilisateur WHERE nom_utilisateur = :nom_utilisateur";
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([
                ':nom_utilisateur' => $user['nom_utilisateur']
            ]);

            if ($checkStmt->rowCount() === 0) {
                $insertSql = "INSERT INTO compte_utilisateur(nom_utilisateur, mot_de_passe)
                              VALUES(:nom_utilisateur, :mot_de_passe)";
                $insertStmt = $pdo->prepare($insertSql);
                $insertStmt->execute([
                    ':nom_utilisateur' => $user['nom_utilisateur'],
                    ':mot_de_passe' => $user['mot_de_passe']
                ]);
            }
        }
    } catch (PDOException $e) {
        die("Erreur lors de l'insertion des données de test : " . $e->getMessage());
    } finally {
        $pdo = null;
    }
}

/* Fonction globale d'initialisation */
function initializeDatabase()
{
    createDatabaseIfNotExists();
    createTableIfNotExists();
    insertDummyUsersIfNotExists();
}
?>