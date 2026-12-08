<?php
// logout the user and redirect to the home page and clear the session
session_start();
$_SESSION = array();
session_destroy();

header("Location: ../index.php");
exit;