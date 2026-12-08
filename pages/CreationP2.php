<?php
$session_start = true;
session_start();

include('../config/google_maps_api.php');
include '../scripts/functions.php';
if (isset($_POST['title']) && !isset($_SESSION['title'])) {
  $_SESSION['title'] = $_POST['title'];
} 
//creates a variable $location of the location that was chosen in plan.php
$location = isset($_POST['location']) ? $_POST['location'] : '';

//uses $location to find bars near the chosen location
$places = google_places_text_search($API_KEY, 'bars in ' . $location);

//uses $location to find nearby restaurants when the activity button 'Eten' is pressed
if (isset($_POST['food'])) {
  $places = google_places_text_search($API_KEY, 'restaurants in ' . $location);
}
;
//uses $location to find nearby entertainment nearby when the activity button 'Entertainment' is pressed
if (isset($_POST['fun'])) {
  $places = google_places_text_search($API_KEY, 'entertainment in ' . $location);
}
;
//uses $location to find nearby bars when the activity button 'Chillen' is pressed
if (isset($_POST['bar'])) {
  $places = google_places_text_search($API_KEY, 'bars in ' . $location);
}
;


$add_button = true;
$json = file_get_contents('php://input');

// check if the json is valid and if it contains the right data
if ($json) {
  $data = json_decode($json, true);

  if ($data) {
    if (isset($data['currentPlaces']) && isset($data['images'])) {
      $currentPlaces = $data['currentPlaces'];
      $images = $data['images'];

      // check if the session is set and then add the data to the session
      if (!isset($_SESSION["blok_one"])) {
        $_SESSION["blok_one"] = $currentPlaces;
        $_SESSION["images:0"] = $images;
      } elseif (!isset($_SESSION["blok_two"])) {
        $_SESSION["blok_two"] = $currentPlaces;
        $_SESSION["images:1"] = $images;
      } elseif (!isset($_SESSION["blok_three"])) {
        $_SESSION["blok_three"] = $currentPlaces;
        $_SESSION["images:2"] = $images;
      }

      header("Location: " . test_input($_SERVER['PHP_SELF']));
      exit;
    }
  }
}

// check if all the session is set and if it is then don't show the add button
if (isset($_SESSION["blok_one"]) && isset($_SESSION["blok_two"]) && isset($_SESSION["blok_three"])) {
  $add_button = false;
}

// check if the session is set and if it is then set the total to the right number
$canGo = false;
$total = 1;
if (!empty($_SESSION["blok_three"])) {
  $total = 3;
  $canGo = true;
} elseif (!empty($_SESSION["blok_two"])) {
  $total = 3;
  $canGo = true;
} elseif (!empty($_SESSION["blok_one"])) {
  $total = 2;
  $canGo = true;
}

?>

<!DOCTYPE html>
<html>

<head>
  <title>Nieuw Plan Maken</title>
  <link rel="stylesheet" href="../styles/planning_page_2.css" />
  <script src="../scripts/CreationP2.js"></script>
  <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">
</head>


<?php include '../templates/header.php'; ?>
<div id="content">
  <h1>Plan je dag</h1>
  <div class="flex_container">
    <?php for ($i = 0; $i < $total; $i++): ?>
      <div class="blokje" id="Block:">
        <?php if (!empty($_SESSION["images:" . $i])): ?>
          <?php foreach ($_SESSION["images:" . $i] as $imageURL): ?>
            <img src="<?php echo test_input($imageURL) ?>" width='100%' height='100%'>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    <?php endfor; ?>
    <?php if ($add_button): ?>
      <form method="post" id="info">
        <?php
        echo '<input type="hidden" name="location" value="' . $location . '" />';
        ?>
        <div class="add" onclick="addBlock()">
          <h1>Save</h1>
        </div>
      </form>
    <?php endif; ?>
  </div>
  <p>
    Klik per activiteit blok 2 tot 5 plekken,<br />
    om je groepje er op te laten stemmen.<br />
    Voeg blokken to om je avontuur langer te laten duren.
  </p>
  <p>
  <form method="post">
    <?php
    echo '<input type="hidden" name="location" value="' . $location . '" />';
    ?>
    <input type="submit" class="activity-button" name="food" value="Eten" />
    <input type="submit" class="activity-button" name="fun" value="Entertainment" />
    <input type="submit" class="activity-button" name="bar" value="Chillen" />
  </form>
  </p>
</div>

<div class="blokje-container">

  <?php foreach ($places['results'] as $place): ?>

    <?php
    if (isset($place['photos']) && isset($place['photos'][0]['photo_reference'])) {
      $googleImage = 'https://maps.googleapis.com/maps/api/place/photo?maxwidth=400&photoreference=' . $place['photos'][0]['photo_reference'] . '&key=' . $API_KEY;
    }
    if (isset($googleImage)) { ?>
      <div class="place_container"
        onclick="clickedPlace(this,'<?php echo $place['place_id'] ?>', '<?php echo $googleImage ?>')">
        <?php if (isset($googleImage)): ?>
          <img class="place_image" src="<?php echo $googleImage ?>">
        <?php endif; ?>
        <h3 class="place_name">
          <?php echo $place['name']; ?>
        </h3>
        <p class="place_name" style="font-size: 15px; color: gold">
          ★
          <?php echo $place['rating']; ?>
        </p>
      </div>
    <?php } ?>

  <?php endforeach; ?>
</div>

<div>
  <?php if (isset($_SESSION["blok_one"])) {
    echo '<a href="CreationP3.php" class="next-button">Next</a>';
  } ?>
</div>
</div>
<?php include '../templates/footer.php'; ?>
</body>

</html>