<?php

include '../config/db_connect.php';

$id = $_SESSION["id"];

function inEvents($id) {    // returns an array that contains all planning IDs that the user is invited to
    global $conn;
    $inEvents = array();
    $query = "SELECT * FROM `Groups`";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_array($result)) {    // inEvents becomes an array that contains all planning IDs that the user is invited to
        if ($row['inviteID'] == $id and $row['Accept'] == 1) {
            array_push($inEvents, $row['EventID']);
        }
    }
    return $inEvents;
}

function blockCount($row) { // returns the amount of blocks in a planning
    $count = 0;
    if ($row['blockOneID'] != 0) {
        $count++;
    }
    if ($row['blockTwoID'] != 0) {
        $count++;
    }
    if ($row['blockThreeID'] != 0) {
        $count++;
    }
    return $count;
}

function groupProfilePic($eventID) {    // displays the profile pictures of the users that are invited to a planning
    global $conn;
    $query = "SELECT * FROM `Groups` WHERE EventID = '$eventID'";
    $result = mysqli_query($conn, $query);
    $profPic = array();
    while ($row = mysqli_fetch_array($result)) {
        if ($row['inviteID'] != NULL) {
            $query = "SELECT * FROM Users WHERE userID = '$row[inviteID]'";
            $resultUser = mysqli_query($conn, $query);
            $rowUser = mysqli_fetch_array($resultUser);
            array_push($profPic, $rowUser['userImage']);
        }
    }
    if (count($profPic) > 4) {
        $count = count($profPic) - 3;
        $profPic = array_slice($profPic, 0, 3);
        foreach ($profPic as $pic) {
            echo '<img class="profile-image" alt="profielfoto" src="'.$pic.'" alt="profile image" />';
        }
        echo '<div class="group-counter-container">';
        echo '	<p>'.$count.'+</p>';
        echo '</div>';
    } else {
        foreach ($profPic as $pic) {
            echo '<img class="profile-image" src="'.$pic.'" alt="profile image" />';
        }
    }
}