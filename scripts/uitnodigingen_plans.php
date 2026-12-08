<?php

include '../config/db_connect.php';
include 'plans_functions.php';

$inEvents = inEvents($id);

$query = "SELECT * FROM Plannings";

$result = mysqli_query($conn, $query);
$plans = array();
while ($row = mysqli_fetch_array($result)) {    // for each planning that the user is invited to, display the planning
    if (in_array($row['planningID'], $inEvents)) {
        echo '<div class="invite-item-containing">';
        echo '	    <div class="title"><h4>' . $row['planningTitle'] . '</h4></div>';
        echo '		<div class="sub-info-container">';
        echo '			<h4>Blocks</h4>';
        echo '			<p>'.blockCount($row).'</p>';
        echo '		</div>';
        echo '      <div class="sub-info-container">';
        echo '			<h4>Status</h4>';
        echo '          <p>'.$row['status'].'</p>';
        echo '		</div>';
        echo '		<div class="sub-info-container">';
        echo '			<h4>Group</h4>';
        echo '			<div class="profiles-container">';
        groupProfilePic($row['planningID']);
        echo '			</div>';
        echo '		</div>';
        echo '<form class="invite_buttons" action="see_invite_page.php" method="POST">';
        echo '<input type="hidden" name="id" value="'.$row['planningID'].'">';
        echo '		<input class="submit_knop" type="submit" name="submit" value="No">';
        echo '</form>';
        echo '<form class="invite_buttons" action="see_invite_page.php" method="POST">';
        echo '<input type="hidden" name="id" value="'.$row['planningID'].'">';
        echo '		<input class="submit_knop" type="submit" name="submit" value="Yes">';
        echo '</form>';
        echo '</div>';
    }
}

