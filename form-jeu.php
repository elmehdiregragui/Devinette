<?php
require_once 'includes.php';

if (!isset($_SESSION['nom_utilisateur'])) {
    header('Location: index.php');
    exit;
}

$numeros = range(0, 12);
$borderClass = $_SESSION['game_border_class'] ?? 'border-yellow';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Jeu - DeviNet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">

    <?php renderHeader(); ?>

    <main class="main-content">
        <div class="outer-box <?php echo $borderClass; ?> game-box">

            <div class="game-top-info">
                <div class="info-chip" id="clockBox">Heure de Montréal</div>
                <div class="info-chip">Utilisateur : <?php echo $_SESSION['nom_utilisateur']; ?></div>
                <div class="info-chip">Score : <?php echo $_SESSION['score_bon'] . '/' . $_SESSION['score_total']; ?></div>
            </div>

            <hr class="separator">

            <fieldset class="main-fieldset">
                <legend>Formulaire de jeu</legend>

                <?php if (isset($_SESSION['generated_numbers']) && isset($_SESSION['guessed_numbers']) && isset($_SESSION['game_result_message'])): ?>
                    <div class="game-message">
                        <div>Nous avons généré les 5 nombres : <?php echo implode(" , ", $_SESSION['generated_numbers']); ?></div>
                        <div>Vous avez deviné les 5 nombres : <?php echo implode(" , ", $_SESSION['guessed_numbers']); ?></div>
                        <div><?php echo $_SESSION['game_result_message']; ?></div>
                    </div>
                <?php endif; ?>

                <?php
                if (isset($_SESSION['message_error'])) {
                    echo '<div class="message-error">' . $_SESSION['message_error'] . '</div>';
                    unset($_SESSION['message_error']);
                }
                ?>

                <div class="game-instruction">
                    Le système va générer 5 nombres allant de 0 à 12. Devinez-les!
                </div>

                <div class="number-bank" id="numberBank">
                    <?php foreach ($numeros as $numero): ?>
                        <div class="draggable-number" draggable="true" data-value="<?php echo $numero; ?>">
                            <?php echo $numero; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="drop-instruction">
                    Pour jouer, glissez-déposez 5 des nombres ci-dessus dans les 5 boîtes ci-dessous pour deviner à l'avance les nombres qui seront générés!
                </div>

                <form action="traitement-jeu.php" method="post">
                    <div class="drop-zone-row">
                        <div class="drop-zone" data-input="choix1"></div>
                        <div class="drop-zone" data-input="choix2"></div>
                        <div class="drop-zone" data-input="choix3"></div>
                        <div class="drop-zone" data-input="choix4"></div>
                        <div class="drop-zone" data-input="choix5"></div>
                    </div>

                    <input type="hidden" name="choix1" id="choix1">
                    <input type="hidden" name="choix2" id="choix2">
                    <input type="hidden" name="choix3" id="choix3">
                    <input type="hidden" name="choix4" id="choix4">
                    <input type="hidden" name="choix5" id="choix5">

                    <div class="small-btn-row">
                        <button type="submit" class="small-btn-blue">JOUER</button>
                        <button type="button" class="small-btn-gray" onclick="window.location.href='logout.php'">SE DÉCONNECTER</button>
                    </div>
                </form>
            </fieldset>
        </div>
    </main>

    <?php renderFooter(); ?>

</div>

<script>
function updateClock() {
    const now = new Date();

    const options = {
        timeZone: "America/Montreal",
        weekday: "long",
        year: "numeric",
        month: "long",
        day: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: true
    };

    let text = now.toLocaleString("fr-CA", options);
    document.getElementById("clockBox").textContent = text;
}
setInterval(updateClock, 1000);
updateClock();

let draggedElement = null;

document.querySelectorAll('.draggable-number').forEach(item => {
    item.addEventListener('dragstart', function () {
        draggedElement = this;
    });
});

document.querySelectorAll('.drop-zone').forEach(zone => {
    zone.addEventListener('dragover', function (e) {
        e.preventDefault();
    });

    zone.addEventListener('drop', function (e) {
        e.preventDefault();

        if (!draggedElement) return;
        if (this.children.length > 0) return;

        this.appendChild(draggedElement);

        const inputId = this.getAttribute('data-input');
        document.getElementById(inputId).value = draggedElement.getAttribute('data-value');
    });
});
</script>
</body>
</html>