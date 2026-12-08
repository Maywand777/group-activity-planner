<?php
session_start();
include '../config/db_connect.php';
include '../config/google_maps_api.php';

// start making the query to insert the planning into the database
$planQuery = "INSERT INTO `Plannings` (`planningTitle`, `hostID`, `blockOneID`";

// get the blocks from the session and add them to the array and query
$blocks = array();
array_push($blocks, $_SESSION['blok_one']);
if (isset($_SESSION['blok_two'])) {
    array_push($blocks, $_SESSION['blok_two']);
    $planQuery .= ", `blockTwoID`";
    if (isset($_SESSION['blok_three'])) {
        array_push($blocks, $_SESSION['blok_three']);
        $planQuery .= ", `blockThreeID`";
    }
}
$blockIDs = array();

foreach ($blocks as $block) {
    foreach ($block as $place_id) {
        // get the places from the blocks and add them to the database if they don't exist yet
        $actQuery = "SELECT * FROM Activities WHERE activityID = '$place_id';";
        $actResult = mysqli_query($conn, $actQuery);
        if (mysqli_num_rows($actResult) == 0) {
            // using google places api to get the name of the place
            $data = get_place_details($API_KEY, $place_id);
            $name = $data['result']['name'];
            $sql = "INSERT INTO `Activities` (`activityID`, `name`) VALUES ('$place_id', '$name')";
            mysqli_query($conn, $sql);
        }
    }

    // add the blocks to the query
    $blockQuery = "INSERT INTO `blocks` (`activityOneID`";
    $blockSize = count($block);
    if ($blockSize > 1) {
        $blockQuery .= ", `activityTwoID`";
        if ($blockSize > 2) {
            $blockQuery .= ", `activityThreeID`";
            if ($blockSize > 3) {
                $blockQuery .= ", `activityFourID`";
                if ($blockSize > 4) {
                    $blockQuery .= ", `activityFiveID`";
                }
            }
        }
    }
    $blockQuery .= ") VALUES ('";
    $blockQuery .= "" . implode("', '", $block);
    $blockQuery .= "')";

    // add the blocks to the database
    if (mysqli_query($conn, $blockQuery)) {
        $blockID = mysqli_insert_id($conn);
        array_push($blockIDs, $blockID);
    }
}

$planningTitle = $_SESSION['title'];
$hostID = $_SESSION['id'];

// finalise the planning query
$planQuery .= ") VALUES ('$planningTitle', '$hostID', '";
$planQuery .= "" . implode("', '", $blockIDs);
$planQuery .= "')";

if (mysqli_query($conn, $planQuery)) {
    // add the planning to the database and get the id
    $planID = mysqli_insert_id($conn);
    // set planID to the session to be used on CreationP4.php
    $_SESSION['planID'] = $planID;
    $usernames = $_GET['usernames'];
    $usernamesAr = explode(',', $usernames);
    foreach ($usernamesAr as $username) {
        $userquery = "SELECT userID FROM Users WHERE userName = '$username'";
        $result = mysqli_query($conn, $userquery);
        if (mysqli_num_rows($result) > 0) {
            // put each valid user from the user array in the group
            $row = mysqli_fetch_array($result);
            $userID = $row['userID'];
            $inviteQuery = "INSERT INTO `Groups` (`EventID`, `InviteID`) VALUES ('$planID', '$userID')";
            mysqli_query($conn, $inviteQuery);
        }
    }
    // set the host to accepted
    $hostQuery = "UPDATE `Groups` SET `Accept` = '1' WHERE `Groups`.`EventID` = '$planID' AND `Groups`.`InviteID` = '$hostID'";

    // unset all the session variables
    mysqli_query($conn, $hostQuery);
    unset($_SESSION['blok_one']);
    unset($_SESSION['blok_two']);
    unset($_SESSION['blok_three']);
    unset($_SESSION['data']);
    unset($_SESSION['images:0']);
    unset($_SESSION['images:1']);
    unset($_SESSION['images:2']);
    unset($_SESSION['title']);
}