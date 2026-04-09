<?php
require_once 'includes.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - DeviNet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">

    <?php renderHeader(); ?>

    <main class="main-content">
        <div class="outer-box border-blue">
            <div class="form-main-title">Créer un compte d'utilisateur</div>
            <hr class="separator">

            <fieldset class="main-fieldset">
                <legend>Formulaire d'inscription</legend>

                <form action="traitement-inscription.php" method="post">
                    <div class="form-row">
                        <label for="nom_utilisateur">Nom d'utilisateur</label>
                        <input type="text" name="nom_utilisateur" id="nom_utilisateur" onkeyup="checkUsernameAjax()">
                    </div>

                    <div id="ajax-message" class="message-error"></div>

                    <div class="form-row">
                        <label for="mot_de_passe">Mot de passe</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe">
                    </div>

                    <div class="form-row">
                        <label for="confirmer_mot_de_passe">Confirmer mot de passe</label>
                        <input type="password" name="confirmer_mot_de_passe" id="confirmer_mot_de_passe">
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
                        <button type="submit" class="btn-blue">S'INSCRIRE</button>
                        <button type="button" class="btn-gray" onclick="window.location.href='index.php'">SE CONNECTER</button>
                    </div>
                </form>
            </fieldset>
        </div>
    </main>

    <?php renderFooter(); ?>

</div>

<script>
function checkUsernameAjax() {
    const username = document.getElementById("nom_utilisateur").value;
    const ajaxMessage = document.getElementById("ajax-message");

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "check-username.php?nom_utilisateur=" + encodeURIComponent(username), true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            ajaxMessage.innerHTML = xhr.responseText;
        }
    };

    xhr.send();
}
</script>
</body>
</html>