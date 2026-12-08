<?php
if (isset($_GET['success'])) {
  $succuss = $_GET['success'];
}
if (isset($_GET['error'])) {
  $succuss = $_GET['error'];
}
if(!isset($session_start) || $session_start !== true){
    session_start();
}

if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] == true){
    header("location: pages/home.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'templates/header_index.php'; ?>
    <?php if (isset($_GET['success'])) { ?>
      <div class="message">
        <p><?php echo $_GET['success']; ?></p>
      </div>
    <?php } ?>
      <div class="main-container">
        <div class="main-left-container">
          <h1>
            Jouw Dag, Jouw manier:<br />
            Creëer Nu Onvergetelijke Ervaringen
          </h1>
          <?php include 'templates/cookie_popup.php'; ?>
          <p>
            Plan met gemak jouw ideale dag. Onze dagplanner helpt<br />
            je bij het creëren van speciale momenten, precies zoals jij<br />
            dat wilt. Begin nu en maak elke dag onvergetelijk.
          </p>
          <div class="button-container">
            <a href="pages/register.php">
              <button type="button" class="knop1">Registreren</button>
            </a>
            <a href="pages/login.php">
              <button type="button" class="knop2">Login</button>
            </a>
          </div>
        </div>
        <div class="main-right-container">
          <img class="img-center" alt="kalender logo" src="Images/frontimage.png" width="512" height="512" />
        </div>
      </div>

<hr />

      <div class="image-container">
        <img class="patner-image" alt="logo website" src="Images/j3.png" />
        <img class="patner-image" alt="SDG logo" src="Images/sdg.png" />
        <img class="patner-image" alt="UvA logo" src="Images/uva.png" />
      </div>
    </div>
    <?php include 'templates/footer_index.php'; ?>
    <script>
        closePopupNo.addEventListener("click", function () {
            myPopup.classList.add("hide");
        });
        closePopupYes.addEventListener("click", function () {
            myPopup.classList.add("hide");
            var date = new Date();
            date.setTime(date.getTime()+(365*24*60*60*1000));
            document.cookie = 'cookies=true; expires='+date.toUTCString()+';path=/';
        });
    </script>
  </body>
</html>
