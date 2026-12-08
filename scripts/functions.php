<?php
function test_input($data) {  // prevents html injections
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }