<?php
include '../config/db_connect.php' ;
$session_start = true;  // this tells the header.php that the session has already started and doesn't need to start it again
session_start();


//this function is for accepting or rejecting an invitation, 
//when accepting change the accept value in the database to 1, so that the invite will be sent to home.php
//when rejecting, delete the invitation from the database
$invite_id = $_SESSION["id"];
if (isset($_POST['submit'])){
    $event_id = $_POST['id'];
    if ($_POST['submit'] == "No")  {
        $sql = "DELETE FROM `Groups` WHERE EventID = '$event_id' AND inviteID = '$invite_id'";
        mysqli_query($conn, $sql);
    }
    if ($_POST['submit'] == "Yes"){
        $sql = "UPDATE `Groups` SET accept = '1' WHERE EventID = '$event_id' AND inviteID = '$invite_id'";
        mysqli_query($conn, $sql);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Ikwilnietbowlen.nl</title>
    <link rel="stylesheet" href="../styles/see_invite_page.css" />
    <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">
</head>

<body>
    <?php include '../templates/header.php'; ?>
    <div class="main-container">
        <div class="main-left-container">
            <h1>Uitnodigen</h1>
            <p>Zie je uitnodigen in een opslag!</p>
            <div id="buttons">
            <button type="button" onclick="location.href='home.php'">Ga Terug</button>
        </div>
        </div>
        <div class="main-right-container">
            <h2>Dit zijn jouw uitnodigen</h2>
            <div class="invites-container">
                <?php include '../scripts/uitnodigingen_plans.php'; ?>
            </div>
        </div>
    </div>
    </div>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>

</html>