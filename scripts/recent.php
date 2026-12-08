<?php

include '../scripts/plans_functions.php';

$id = $_SESSION['id'];

$inEvents = inEvents($id);

if ($inEvents) {
    sort($inEvents);

    $recentCont = $inEvents[count($inEvents) - 1];

    $query = "SELECT * FROM `Groups` WHERE EventID = '$recentCont'";

    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_array($result)) { // for the most recent planning that the user is invited to, display the invited users
        if($row['inviteID'] != NULL && $row['inviteID'] != $id) {
            $query      = "SELECT * FROM Users WHERE userID = '$row[inviteID]'";
            $resultUser = mysqli_query($conn, $query);
            $rowUser    = mysqli_fetch_array($resultUser);
            echo '<div class="user"><img alt="profielfoto" class="userimg" src="' . $rowUser['userImage'] . '" />' . $rowUser['userName'] . '</div>';
        }
    }
}
?>
