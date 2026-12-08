<?php

include "functions.php";
include "../config/db_connect.php";

$q = $_GET["q"];
    $querry = "SELECT * FROM Users";
    $result = mysqli_query($conn, $querry);
    $peeps = array();
    while ( $row = mysqli_fetch_array($result) ) {
        array_push($peeps,$row['userName']);
    }
    sort($peeps);   // peeps is an array that contains all usernames
    $hint = '';
    foreach ($peeps as $person) {
        // <option value="Arial">Arial</option>
        if (stristr($person, $q)) { // displays all usernames that contain the input
            if ($hint == '') {  //first item is not preceded by a breakline
                $hint = "<option value='".$person."'>".$person."</option>";
            } else {
                $hint = $hint."<br/>"."<option value='".$person."'>".$person."</option>";
            }
        }
    }

    if ($hint == "") {  // if no usernames contain the input, display "no suggestion"
        $response = "no suggestion";
    } else {
        $response = $hint;
    }

    echo $response;
//}