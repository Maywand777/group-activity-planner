<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
    <link rel="stylesheet" href="../styles/see_invite_page.css">
    <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">
</head>

<?php include '../templates/header.php'; ?>
<div class="message" style="display: none">
    <p>Zit te laden</p>
</div>
<div class="main-container">
    <div class="main-left-container">
        <div id="buttons">
            <h1>Home</h1>
            <p>Regel je plannen of ontdek meer over je vrienden.</p>
            <button type="button" onclick="location.href='plan.php'">Plan!</button>
            <button type="button" onclick="location.href='see_invite_page.php'">Uitnodigingen</button>
            <button type="button" onclick="location.href='settings.php'">Instellingen</button>
        </div>
    </div>
    <div class="main-right-container">
        <div id="Vorige">
            <h2>Mensen waar je als laatste mee connected bent</h2>
            <div id="priorUsers">
                <?php include '../scripts/recent.php'; ?>
            </div>
        </div>


        <h2>Dit zijn jouw actieve planningen</h2>
        <div class="invites-container-home">
            <?php include '../scripts/home_plans.php'; ?>
        </div>
    </div>
</div>
</div>
<footer>
    <div class="footercolumn">
        <h2 class="footertitel">Made by:</h2>
        <p class="footertekst">
            • Achraf • Richard • Mikail<br />
            • Aylwin • Maywand • Joren
        </p>
    </div>
    <div class="footercolumn">
        <img class="footerlogo" src="../Images/j3.png" />
    </div>
</footer>
<script>
    var plans = document.getElementsByClassName("invite-item-containing");
    for (var i = 0; i < plans.length; i++) {
        plans[i].addEventListener('click', function () {
            document.querySelector(".message").style.display = "flex";
            var id = this.id;
            setTimeout(function () {
                window.location.href = "stemmen.php?plan=" + id;
            }, 100);
        });
    }
</script>
</body>

</html>