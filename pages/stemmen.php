<?php
include '../config/db_connect.php';
include '../config/google_maps_api.php';
$session_start = true;
session_start();

if (!isset($_SESSION['id'])) {
    header('location: home.php');
    exit;
}
$id = $_SESSION['id'];

$querry = "SELECT * FROM `Groups` WHERE inviteID = $id";
$result = mysqli_query($conn, $querry);
$plans = array();
while ($row = mysqli_fetch_array($result)) {
    array_push($plans, $row['EventID']);
}

if (isset($_GET['plan'])) {
    if (in_array($_GET['plan'], $plans)) {
        $planningID = $_GET['plan'];
    } elseif (isset($_POST['vote'])) {
        $planningID = $_POST['planningID'];
    } else {
        header("location: home.php");
        exit;
    }

    // Retrieve title from planning.
    $titleQuery = "SELECT planningTitle FROM Plannings WHERE planningID = $planningID";
    $titleResult = mysqli_query($conn, $titleQuery);
    $title = mysqli_fetch_assoc($titleResult)['planningTitle'];

    // Retrieve blockIDs from planning.
    $blockOneIDQuery = "SELECT blockOneID FROM Plannings WHERE planningID = $planningID";
    $blockOneIDResult = mysqli_query($conn, $blockOneIDQuery);
    $blockOneID = mysqli_fetch_assoc($blockOneIDResult)['blockOneID'];

    $blockTwoIDQuery = "SELECT blockTwoID FROM Plannings WHERE planningID = $planningID";
    $blockTwoIDResult = mysqli_query($conn, $blockTwoIDQuery);
    $blockTwoID = mysqli_fetch_assoc($blockTwoIDResult)['blockTwoID'];

    $blockThreeIDQuery = "SELECT blockThreeID FROM Plannings WHERE planningID = $planningID";
    $blockThreeIDResult = mysqli_query($conn, $blockThreeIDQuery);
    $blockThreeID = mysqli_fetch_assoc($blockThreeIDResult)['blockThreeID'];

    // Retrieve activities and votes from blocks.
    if (!empty($blockOneID)) {
        $blockOneActivitiesQuery = "SELECT activityOneID, activityTwoID, activityThreeID, activityFourID, activityFiveID FROM blocks WHERE blockID = $blockOneID";
        $blockOneActivitiesResult = mysqli_query($conn, $blockOneActivitiesQuery);
        $blockOneActivities = mysqli_fetch_assoc($blockOneActivitiesResult);

        $blockOneVotesQuery = "SELECT votesOne, votesTwo, votesThree, votesFour, votesFive FROM blocks WHERE blockID = $blockOneID";
        $blockOneVotesResult = mysqli_query($conn, $blockOneVotesQuery);
        $blockOneVotes = mysqli_fetch_array($blockOneVotesResult);
    }

    if (!empty($blockTwoID)) {
        $blockTwoActivitiesQuery = "SELECT activityOneID, activityTwoID, activityThreeID, activityFourID, activityFiveID FROM blocks WHERE blockID = $blockTwoID";
        $blockTwoActivitiesResult = mysqli_query($conn, $blockTwoActivitiesQuery);
        $blockTwoActivities = mysqli_fetch_assoc($blockTwoActivitiesResult);

        $blockTwoVotesQuery = "SELECT votesOne, votesTwo, votesThree, votesFour, votesFive FROM blocks WHERE blockID = $blockTwoID";
        $blockTwoVotesResult = mysqli_query($conn, $blockTwoVotesQuery);
        $blockTwoVotes = mysqli_fetch_array($blockTwoVotesResult);
    }

    if (!empty($blockThreeID)) {
        $blockThreeActivitiesQuery = "SELECT activityOneID, activityTwoID, activityThreeID, activityFourID, activityFiveID FROM blocks WHERE blockID = $blockThreeID";
        $blockThreeActivitiesResult = mysqli_query($conn, $blockThreeActivitiesQuery);
        $blockThreeActivities = mysqli_fetch_assoc($blockThreeActivitiesResult);

        $blockThreeVotesQuery = "SELECT votesOne, votesTwo, votesThree, votesFour, votesFive FROM blocks WHERE blockID = $blockThreeID";
        $blockThreeVotesResult = mysqli_query($conn, $blockThreeVotesQuery);
        $blockThreeVotes = mysqli_fetch_array($blockThreeVotesResult);
    }
}

// Retrieve status from planning (either "stemmen" or "gesloten").
$statusQuery = "SELECT status FROM Plannings WHERE planningID = $planningID";
$statusResult = mysqli_query($conn, $statusQuery);
$status = mysqli_fetch_assoc($statusResult)['status'];

// Retrieve hostID from planning (to check later if user is host).
$hostIDQuery = "SELECT hostID FROM Plannings WHERE planningID = $planningID";
$hostIDResult = mysqli_query($conn, $hostIDQuery);
$hostID = mysqli_fetch_assoc($hostIDResult)['hostID'];

$isHostUser = $_SESSION["id"] == $hostID;
$userID = $_SESSION["id"];

$Message = false;
$MessageText = "";

// If user has voted, update the database if they haven't already voted for that block.
if (isset($_POST['vote'])) {
    $blockID = $_POST['blockID'];
    $voteID = $_POST['voteID'];
    $vote = $_POST['vote'];
    $hasVoted = $_POST['hasVoted'];
    $voteUpdate = 1;

    // The query if the user has already voted.
    $hasVotedQuey = "SELECT $hasVoted FROM `Groups` WHERE inviteID = $userID AND EventID = $planningID";
    $hasVotedResult = mysqli_query($conn, $hasVotedQuey);
    $hasVotedValue = mysqli_fetch_assoc($hasVotedResult)[$hasVoted];

    if ($hasVotedValue == 1) {
        $Message = true;
        $MessageText = "You have already voted.";
    } else {
        $hasVotedUpdateQuery = "UPDATE `Groups` SET $hasVoted = 1 WHERE inviteID = $userID AND EventID = $planningID";
        mysqli_query($conn, $hasVotedUpdateQuery);
        $updateVotesQuery = "UPDATE blocks SET $voteID = $voteID + 1 WHERE blockID = $blockID";
        mysqli_query($conn, $updateVotesQuery);
        header("location: stemmen.php?plan=$planningID");
    }
}

// If the host wants to stop voting, update the status of the planning to "gesloten".
if (isset($_POST['Stop'])) {
    $planningID = $_POST['planningID'];
    $statusUpdateQuery = "UPDATE Plannings SET status = 'gesloten' WHERE planningID = $planningID";
    mysqli_query($conn, $statusUpdateQuery);
    header("location: stemmen.php?plan=$planningID");
    exit;
}

// If the host wants to delete the planning, delete the planning and all corresponding blocks and groups with it.
if (isset($_POST['Delete'])) {
    $planningID = $_POST['planningID'];

    // Retrieve blockIDs from planning (have to be saved because can't be deleted since it is needed in the table Plannings).
    $blockIDs = [];
    if (!empty($blockOneID)) {
        $blockIDs[] = $blockOneID;
    }
    if (!empty($blockTwoID)) {
        $blockIDs[] = $blockTwoID;
    }
    if (!empty($blockThreeID)) {
        $blockIDs[] = $blockThreeID;
    }

    // Delete all groups and blocks with the planningID.
    $deleteGroupsQuery = "DELETE FROM `Groups` WHERE EventID = $planningID";
    mysqli_query($conn, $deleteGroupsQuery);
    $deleteQuery = "DELETE FROM Plannings WHERE planningID = $planningID";
    mysqli_query($conn, $deleteQuery);

    // Delete all blocks with the blockIDs.
    if (!empty($blockIDs)) {
        $blockIDsString = implode(',', $blockIDs);
        $deleteBlocksQuery = "DELETE FROM blocks WHERE blockID IN ($blockIDsString)";
        mysqli_query($conn, $deleteBlocksQuery);
    }

    header("location: home.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
    <link rel="stylesheet" href="../styles/stemmen.css">
</head>

<?php include '../templates/header.php'; ?>
<?php if ($Message) { ?>
    <div class="message" style='background-color: orange; color: white;'>
        <p>
            <?php echo $MessageText ?>
        </p>
    </div>
<?php } ?>
<div class="main-container">
    <div class="main-left-container">
        <div id="buttons">
            <?php
            // Display the title and status of the planning.
            echo "<h1>$title</h1>";
            if ($status == "stemmen") {
                echo "<p>Tijd om te stemmen</p>";
            } else {
                echo "<p>Stemmen zijn gesloten</p>";
            }
            ?>
            <button type="button" onclick="location.href='home.php'">Home</button>
            <?php
            // If the user is the host, display the buttons to stop voting and delete the planning.
            if ($isHostUser):
                if ($status == "stemmen") {
                    ?>
                    <form method="post">
                        <input type="hidden" name="planningID" value="<?php echo $planningID ?>">
                        <button type="submit" name="Stop">Stoppen met stemmen</button>
                    </form>
                    <?php
                }
                ?>
                <form method="post">
                    <input type="hidden" name="planningID" value="<?php echo $planningID ?>">
                    <button type="submit" name="Delete">Verwijderen</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <div class="main-right-container">
        <?php
        // Array with the different voteIDs.
        $votesIDS = ["VotesOne", "VotesTwo", "VotesThree", "VotesFour", "VotesFive"];

        // For each existing block, display the activities and votes(button).
        if ($blockOneID != null) {
            echo "<h2>Block 1: </h2>";
            echo "<div class='row-container'>";
            // Counter to find the corresponding vote.
            $counter = 0;
            foreach ($blockOneActivities as $activityID) {
                if ($activityID != null) {
                    $activityNameQuery = "SELECT activityID, name FROM Activities WHERE activityID = '$activityID'";
                    $activityNameResult = mysqli_query($conn, $activityNameQuery);
                    $activityName = mysqli_fetch_assoc($activityNameResult)['name'];

                    // getting the data from the google maps api of the place
                    $googleImage = get_place_details($API_KEY, $activityID);
                    if (isset($googleImage['result']['photos'][0]['photo_reference'])) {
                        $photoReference = $googleImage['result']['photos'][0]['photo_reference'];
                        $imageUrl = "https://maps.googleapis.com/maps/api/place/photo?maxwidth=400&photoreference=$photoReference&key=$API_KEY";
                    } else {
                        $imageUrl = "../Images/noImage.jpg";
                    }

                    echo "<div class='activity-container'>";
                    echo "<img src='$imageUrl'>";
                    echo "<div class='text-container'>";
                    echo "<p class='activity-title'>$activityName</p>";
                    echo "</div>";
                    echo "<p class='activity-title'>Votes: $blockOneVotes[$counter]</p>";
                    if ($status == "stemmen") {
                        echo "<form method='post'>";
                        echo "<input type='hidden' name='blockID' value='$blockOneID'>";
                        echo "<input type='hidden' name='vote' value='$blockOneVotes[$counter]'>";
                        echo "<input type='hidden' name='hasVoted' value='hasVotedOne'>";
                        echo "<input type='hidden' name='voteID' value='$votesIDS[$counter]'>";
                        echo "<input type='hidden' name='planningID' value='$planningID'>";
                        echo "<button class='vote-button' name='vote'>Vote</button>";
                        echo "</form>";
                    }
                    $counter += 1;
                    echo "</div>";
                }
            }
            echo "</div>";
            echo "<hr>";
        }

        if ($blockTwoID != null) {
            echo "<h2>Block 2: </h2>";
            echo "<div class='row-container'>";
            $counter = 0;
            foreach ($blockTwoActivities as $activityID) {
                if ($activityID != null) {
                    $activityNameQuery = "SELECT name FROM Activities WHERE activityID = '$activityID'";
                    $activityNameResult = mysqli_query($conn, $activityNameQuery);
                    $activityName = mysqli_fetch_assoc($activityNameResult)['name'];

                    // getting the data from the google maps api of the place
                    $googleImage = get_place_details($API_KEY, $activityID);
                    if (isset($googleImage['result']['photos'][0]['photo_reference'])) {
                        $photoReference = $googleImage['result']['photos'][0]['photo_reference'];
                        $imageUrl = "https://maps.googleapis.com/maps/api/place/photo?maxwidth=400&photoreference=$photoReference&key=$API_KEY";
                    } else {
                        $imageUrl = "../Images/noImage.jpg";
                    }

                    echo "<div class='activity-container'>";
                    echo "<img src='$imageUrl'>";
                    echo "<div class='text-container'>";
                    echo "<p class='activity-title'>$activityName</p>";
                    echo "</div>";
                    echo "<p class='activity-title'>Votes: $blockTwoVotes[$counter]</p>";
                    if ($status == "stemmen") {
                        echo "<form method='post'>";
                        echo "<input type='hidden' name='blockID' value='$blockTwoID'>";
                        echo "<input type='hidden' name='vote' value='$blockTwoVotes[$counter]'>";
                        echo "<input type='hidden' name='hasVoted' value='hasVotedTwo'>";
                        echo "<input type='hidden' name='voteID' value='$votesIDS[$counter]'>";
                        echo "<input type='hidden' name='planningID' value='$planningID'>";
                        echo "<button class='vote-button' name='vote'>Vote</button>";
                        echo "</form>";
                    }
                    $counter += 1;
                    echo "</div>";
                }
            }
            echo "</div>";
            echo "<hr>";
        }

        if ($blockThreeID != null) {
            echo "<h2>Block 3: </h2>";
            echo "<div class='row-container'>";
            $counter = 0;
            foreach ($blockThreeActivities as $activityID) {
                $counter = 0;
                if ($activityID != null) {
                    $activityNameQuery = "SELECT name FROM Activities WHERE activityID = '$activityID'";
                    $activityNameResult = mysqli_query($conn, $activityNameQuery);
                    $activityName = mysqli_fetch_assoc($activityNameResult)['name'];

                    // getting the data from the google maps api of the place
                    $googleImage = get_place_details($API_KEY, $activityID);
                    if (isset($googleImage['result']['photos'][0]['photo_reference'])) {
                        $photoReference = $googleImage['result']['photos'][0]['photo_reference'];
                        $imageUrl = "https://maps.googleapis.com/maps/api/place/photo?maxwidth=400&photoreference=$photoReference&key=$API_KEY";
                    } else {
                        $imageUrl = "../Images/noImage.jpg";
                    }

                    echo "<div class='activity-container'>";
                    echo "<img src='$imageUrl'>";
                    echo "<div class='text-container'>";
                    echo "<p class='activity-title'>$activityName</p>";
                    echo "</div>";
                    echo "<p class='activity-title'>Votes: $blockThreeVotes[$counter]</p>";
                    if ($status == "stemmen") {
                        echo "<form method='post'>";
                        echo "<input type='hidden' name='blockID' value='$blockThreeID'>";
                        echo "<input type='hidden' name='vote' value='$blockThreeVotes[$counter]'>";
                        echo "<input type='hidden' name='hasVoted' value='hasVotedThree'>";
                        echo "<input type='hidden' name='voteID' value='$votesIDS[$counter]'>";
                        echo "<input type='hidden' name='planningID' value='$planningID'>";
                        echo "<button class='vote-button' name='vote'>Vote</button>";
                        echo "</form>";
                    }
                    $counter += 1;
                    echo "</div>";
                }
            }
            echo "</div>";
            echo "<hr>";
        }
        ?>
    </div>
</div>
</div>
<?php include '../templates/footer.php'; ?>
</body>

</html>