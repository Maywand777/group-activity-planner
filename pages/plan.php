<!DOCTYPE html>
<html>

<head>
    <title>Nieuw Plan Maken</title>
    <link rel="stylesheet" href="../styles/opmaak.css">
    <link rel="stylesheet" href="../styles/plan.css" />
</head>

<body>
    <?php include '../templates/header.php'; ?>
    <div class="input_container">
        <form method='POST' action="CreationP2.php">
            <div class="location">
                <h1>Typ jouw begin locatie</h1>
                <p>Op basis van deze locatie worden er leuke plekken getoond in de buurt.</p>
                <input type="text" id="InputLocation" class="tekstvak" name="location"
                    placeholder="Voorbeeld: Amsterdam Centraal">
            </div>
            <div class="title">
                <h1>Geef jouw activiteit een naam</h1>
                <input type="text" id="InputTitle" class="tekstvak" name="title" placeholder="Voorbeeld: Chillen" required>
                <br>
                <input type="submit" value='Volgende' class="next-button"/>
            </div>
        </form>
    </div>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>

</html>