<?php
include('../config/db_connect.php');

if (!isset($session_start) || $session_start !== true) {
  session_start();
}

$username_err = '';
$password_err = '';
$uname = '';

// check if the submit button is pressed and then check if the username and password are correct
if (isset($_POST['submit'])) {
  $uname = mysqli_real_escape_string($conn, $_POST['uname']);
  $psw = mysqli_real_escape_string($conn, $_POST['psw']);

  $sql = "SELECT * FROM Users WHERE userName = '$uname'";
  $result = mysqli_query($conn, $sql);
  $user = mysqli_fetch_assoc($result);
  mysqli_free_result($result);

  if (!$user) {
    $username_err = "No account found with that username.";
  }

  if (password_verify($psw, $user['pass'])) {

    // Store data in cookies if allowed
    if (isset($_COOKIE['cookies']) && $_COOKIE['cookies'] == true) {
      setcookie("id", $user['userID'], time() + (3600 * 24 * 365), "/");
      setcookie("username", $uname, time() + (3600 * 24 * 365), "/");
      setcookie("email", $user['email'], time() + (3600 * 24 * 365), "/");
      $id = $user['userID'];
      $query = "SELECT pass FROM Users WHERE userID = '$id'";
      $result = mysqli_query($conn, $query);
      $pass = mysqli_fetch_assoc($result);
      setcookie("pass", $pass['pass'], time() + (3600 * 24 * 365), "/");
      mysqli_free_result($result);
      mysqli_close($conn);

    }

    // Store data in session variables and then redirect to home page
    $_SESSION["loggedin"] = true;
    $_SESSION["id"] = $user['userID'];
    $_SESSION["username"] = $uname;
    $_SESSION["email"] = $user['email'];

    header("location: home.php");

  } else {
    $password_err = "The password you entered was not valid.";
  }
}

?>

<!DOCTYPE html>
<html>

<head>
  <title>Login</title>
  <link rel="stylesheet" href="../styles/login.css" />
  <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">
</head>

<body>
  <form class="container" action="login.php" method="POST">
    <h1>Ikwilnietbowlen.nl</h1>
    <div class="input_container">
      <label for="uname"><b>Gebruikersnaam</b></label>
      <input type="text" placeholder="Voer gebruikersnaam in" name="uname" value="<?php echo $uname ?>" required />
      <p class="error">
        <?php echo $username_err ?>
      </p>
    </div>
    <div class="input_container">
      <label for="psw"><b>Wachtwoord</b></label>
      <input type="password" placeholder="Voer wachtword in" name="psw" required />
      <p class="error">
        <?php echo $password_err ?>
      </p>
    </div>
    <label>
      <input type="checkbox" checked="checked" name="remember" /> Remember me
    </label>
    <input type="submit" name="submit" value="submit" class="knop">
    <a class="tekst" href="register.php">Heeft u geen account? klik hier!</a>
    </from>
</body>

</html>