<!DOCTYPE html>
<html>

<?php

include '../config/db_connect.php';

function getInvitees() {    // displays all invitees based on the planningID stored in the session
    global $conn;
    $planID   = $_SESSION['planID'];
    $query    = "SELECT inviteID FROM `Groups` WHERE EventID = '$planID'";
    $result   = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $usID = $row['inviteID'];
        $query       = "SELECT * FROM Users WHERE userID = '$usID'";
        $resultUs    = mysqli_query($conn, $query);
        $participant = mysqli_fetch_assoc($resultUs);
        echo "<div class='invite-item-container'>";
        echo "    <img class='Image' src='" . $participant['userImage'] . "'>";
        echo "    <r1 class='invite-name'>" . $participant['userName'] . "</r1>";
        echo "</div>";
    }
}
?>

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
    <div class="container" id="verstuurd">
        <h1>Uitnodiging verstuurd</h1>
        <r1>
            Je vrienden vinden de uitnodiging terug bij de uitnodigins pagina.
        </r1>
        <div class="invites-container-home">
             <?php getInvitees();?>
        </div>
    </div>
    <div><a class="next-button" href="home.php">terug naar overzicht</a></div>
    <?php include "../templates/footer.php"; ?>
    </body>

</html>