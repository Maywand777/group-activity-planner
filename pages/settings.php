<?php
include('../config/db_connect.php');
$session_start = true;
session_start();

$goodMessage = false;
$badMessage = false;
$midMessage = false;
$midMessageText = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve data from form and use them to check if they are valid.
    $newUsername = mysqli_real_escape_string($conn, $_POST['userName']);
    $newEmail = mysqli_real_escape_string($conn, $_POST['email']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['pass']);

    $updateQuery = "UPDATE Users SET";
    $updateFields = [];

    // Check if image is uploaded and if it is, upload it. Than add it to the update query.
    if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = mysqli_real_escape_string($conn, $_FILES['img']['tmp_name']);
        $fileName = mysqli_real_escape_string($conn, $_FILES['img']['name']);
        $fileSize = $_FILES['img']['size'];
        $fileType = $_FILES['img']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $uploadDir = '../Images/pf/';
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $uploadPath = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $uploadPath)) {
            $updateFields[] = "userImage = '$uploadPath'";
        } else {
            $midMessageText = "Profiel foto uploaden mislukt. Probeer opnieuw.";
            $midMessage = true;
        }
    }

    // Checks before updating.

    // Check if username is already taken and if it is, check if it's valid. Than add it to the update query.
    if (!empty($newUsername)) {
        $checkUsernameQuery = "SELECT * FROM Users WHERE userName = '$newUsername'";
        $checkUsernameResult = mysqli_query($conn, $checkUsernameQuery);
        if (mysqli_num_rows($checkUsernameResult) > 0) {
            $midMessageText = "Username bestaat al. Kies een andere.";
            $midMessage = true;
        } else {
            if (!preg_match('/^[a-zA-Z\s]+$/', $newUsername)) {
                $midMessageText = "Username mag alleen letters en spaties bevatten.";
                $midMessage = true;
            } else {
                $updateFields[] = "userName = '$newUsername'";
            }
        }
    }

    // Check if email is already taken and if it is, check if it's valid. Than add it to the update query.
    if (!empty($newEmail)) {
        $checkEmailQuery = "SELECT * FROM Users WHERE email = '$newEmail'";
        $checkEmailResult = mysqli_query($conn, $checkEmailQuery);
        if (mysqli_num_rows($checkEmailResult) > 0) {
            $midMessageText = "Email bestaat al. Kies een andere.";
            $midMessage = true;
        } else {
            if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $midMessageText = "Email is niet geldig.";
                $midMessage = true;
            } else {
                $updateFields[] = "email = '$newEmail'";
            }
        }
    }

    // Check if password is valid. If it is, hash it. Than add it to the update query.
    if (!empty($newPassword)) {
        if (!preg_match('/^[a-zA-Z\s]+$/', $newPassword)) {
            $errors['password'] = 'password must be letters and spaces only <br />';
        } else {
            $newPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateFields[] = "pass = '$newPassword'";
        }
    }

    // If there are any fields to update, update them.
    if (!empty($updateFields)) {
        $updateQuery .= " " . implode(", ", $updateFields);
        $updateQuery .= " WHERE userID = {$_SESSION['id']}";

        $result = mysqli_query($conn, $updateQuery);

        if ($result) {
            if (!empty($newUsername)) {
                $_SESSION['username'] = $newUsername;
            }
            if (!empty($newEmail)) {
                $_SESSION['email'] = $newEmail;
            }
            $goodMessage = true;
        } else {
            $badMessage = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Instellingen</title>
    <link rel="stylesheet" href="../styles/styles_main.css" />
    <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">
</head>
<?php include '../templates/header.php'; ?>
<?php if ($goodMessage) { ?>
    <div class="message">
        <p>
            Gegegevens succesvol aangepast!
        </p>
    </div>
<?php } ?>
<?php if ($badMessage) { ?>
    <div class="message" style='background-color: crimson; color: white;'>
        <p>
            Gegegevens aanpassen mislukt. Probeer opnieuw.
        </p>
    </div>
<?php } ?>
<?php if ($midMessage) { ?>
    <div class="message" style='background-color: orange; color: white;'>
        <p>
            <?php echo $midMessageText ?>
        </p>
    </div>
<?php } ?>
<div class="sections-container">
    <h1>Instellingen</h1>
    <div class="section-container">
        <h2>Basic info</h2>
        <div class="setting-container">
            <form action="" class="left-grey" method="POST" enctype="multipart/form-data">
                <label for="username">Gebruikersnaam</label>
                <input type="text" name="userName" id="username" placeholder="<?php echo $_SESSION['username'] ?>">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" placeholder="<?php echo $_SESSION['email'] ?>">
                <label for="password">Wachtwoord</label>
                <input type="password" name="pass" id="password" placeholder="Password">
                <label for="img">Profielfoto:</label>
                <input type="file" name="img" id="img" accept="image/*">
                <input type="submit" value="Save">
            </form>
            <button class="menubutton" type="button" onclick="location.href='home.php'">Home</button>
        </div>
    </div>
    <div class="section-container">
        <h2>Theme coming soon</h2>
    </div>
</div>
</div>
</div>
<?php include '../templates/footer.php'; ?>
</body>

</html>