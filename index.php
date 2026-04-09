<?php
require_once 'includes.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - DeviNet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">

    <?php renderHeader(); ?>

    <main class="main-content">
        <div class="outer-box border-red">
            <div class="form-main-title">Se connecter à son compte d'utilisateur</div>
            <hr class="separator">

            <fieldset class="main-fieldset">
                <legend>Formulaire d'inscription</legend>

                <form action="traitement-connexion.php" method="post">
                    <div class="form-row">
                        <label for="nom_utilisateur">Nom d'utilisateur</label>
                        <input type="text" name="nom_utilisateur" id="nom_utilisateur">
                    </div>

                    <div class="form-row">
                        <label for="mot_de_passe">Mot de passe</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe">
                    </div>

                    <?php
                    if (isset($_SESSION['message_error'])) {
                        echo '<div class="message-error">' . $_SESSION['message_error'] . '</div>';
                        unset($_SESSION['message_error']);
                    }

                    if (isset($_SESSION['message_success'])) {
                        echo '<div class="message-success">' . $_SESSION['message_success'] . '</div>';
                        unset($_SESSION['message_success']);
                    }
                    ?>

                    <div class="button-row">
                        <button type="submit" class="btn-blue">SE CONNECTER</button>
                        <button type="button" class="btn-gray" onclick="window.location.href='form-inscription.php'">S’INSCRIRE</button>
                    </div>
                </form>
            </fieldset>
        </div>
    </main>

    <?php renderFooter(); ?>

</div>
</body>
</html>