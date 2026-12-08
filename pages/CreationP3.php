<!DOCTYPE html>
<html>

<head>
    <title>Nieuw Plan Maken</title>
    <link rel="stylesheet" href="../styles/opmaak.css">
    <link rel="stylesheet" href="../styles/CreaP3.css">
    <link rel="stylesheet" href="../styles/planning_page_2.css" />
    <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">

</head>

<?php include '../templates/header.php'; ?>
</div>
<div>
    <div class="container">
        <div class="tekstvak">
            <h1 id="big">Tijd om uit te nodigen!</h1>
            <r1>Nodig je vrienden uit, doormiddel van hun email or gebruikersnaam.</r1>
        </div>
        <div>
            <input type="text" list="fontstyle" id="invitees" class="tekstvak" value="" name="people"
                onchange="twoFunc(this.value)" onkeyup="resultHint(this.value)" />
            <datalist id="fontstyle"></datalist>
        </div>
    </div>
    <div class="container" id="uitgenodigd">
        <h1>Uitgenodigd</h1>
        <div class="invites-container-home" id="invNames"></div>
    </div>
</div>
<div>
    <button type="button" class="next-button" name="verstuur" onclick="plan_sub()">Verstuur</button>
</div>
<?php include "../templates/footer.php"; ?>

<script src="../scripts/CreationP3.js"></script>
<script>
    var user = "<?php echo $_SESSION['username']; ?>"
    addToList(user) // adds the user to the list of invitees, so that the user is always invited to their own event
</script>
</body>

</html>