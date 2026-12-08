<?php
// check if session is started
if (!isset($session_start) || $session_start !== true) {
  session_start();
}
include '../config/db_connect.php';

// Check if the user is logged in, if not then redirect him to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
  if (isset($_COOKIE['cookies']) && $_COOKIE['cookies'] == true && isset($_COOKIE['pass'])) {
    $id = $_COOKIE['id'];
    $query = "SELECT pass FROM Users WHERE userID = '$id'";
    $result = mysqli_query($conn, $query);
    $pass = mysqli_fetch_assoc($result);
    if ($_COOKIE['pass'] == $pass['pass']) {
      $_SESSION["loggedin"] = true;
      $_SESSION["id"] = $_COOKIE['id'];
      $_SESSION["username"] = $_COOKIE['username'];
      $_SESSION["email"] = $_COOKIE['email'];
    } else {
      header("location: ../index.php");
      exit;
    }
  } else {
    header("location: ../index.php");
    exit;
  }
}

// Check if the user is signed in, if not then redirect him to login page
// also check if the user is on the about us page, if so change the button to go back
$name = $_SESSION['username'] ?? 'Guest';
$buttonText = $_SESSION['loggedin'] ? 'Log uit' : 'Log in';
$linkButton = $_SESSION['loggedin'] ? 'logout.php' : 'login.php';

if (strpos($_SERVER['PHP_SELF'], 'aboutus.php') !== false) {
  $aboutUs = true;
} else {
  $aboutUs = false;
  if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../index.php?error=notloggedin");
    exit;
  }
}
?>


<body>
  <div class="upper-container">
    <header class="header">
      <a href="home.php" class="header_title">
        <h3 class="header_title">Ikwilnietbowlen</h3>
      </a>
      <h4 style="color: white;">
        <?php echo 'Welkom: ' . htmlspecialchars($name) ?>
      </h4>
      <nav class="navbar">
        <ul class="nav-list">
          <?php if ($aboutUs): ?>
            <li><a onclick='goBack()'>Terug</a></li>
          <?php else: ?>
            <li><a href="aboutus.php">Over ons</a></li>
          <?php endif; ?>
          <li><a href=<?php echo $linkButton ?>><?php echo $buttonText ?></a></li>
        </ul>
      </nav>
      <div class="hamburger-menu">
        <div></div>
        <div></div>
        <div></div>
      </div>
      <script>
        function goBack() {
          window.history.back();
        }

        // turn on the hamburger menu
        document.querySelector('.hamburger-menu').addEventListener('click', function () {
          var nav = document.querySelector('.nav-list');
          if (nav.style.display === 'none') {
            nav.style.display = 'block';
          } else {
            nav.style.display = 'none';
          }
        });
      </script>
    </header>