<?php
$q = $_GET["q"];

include 'functions.php';
include '../config/db_connect.php';

function isValidInvitee($posInvitee) {  // checks if the invitee is a valid user
    global $conn;
    $posInvitee = mysqli_real_escape_string($conn, $posInvitee);
    $sql = "SELECT * FROM Users WHERE userName = '$posInvitee'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        return true;
    }
    return false;
}

function profilePic($invitee) { // returns the profile picture of the invitee
    global $conn;
    $invitee = mysqli_real_escape_string($conn, $invitee);
    $sql = "SELECT * FROM Users WHERE userName = '$invitee'";
    $result = mysqli_fetch_assoc(mysqli_query($conn, $sql));
    return $result['userImage'];
}

$inviteeArray = explode(",", $q);

foreach ($inviteeArray as $invitee) { // for each invitee, display the profile picture and name
    $invitee = test_input($invitee);
    if (isValidInvitee($invitee)) {
        echo "<div class='invite-item-container'>";
        echo "    <img class='Image' alt='profielfoto' src='".profilePic($invitee)."'>";
        echo "    <r1 class='invite-name'>" . $invitee . "</r1>";
        echo "</div>";
    }
}