<?php
include('../config/db_connect.php');

$errors = array('email' => '', 'userName' => '', 'fistName' => '', 'lastName' => '', 'password' => '');
$email = '';
$userName = '';
$fistName = '';
$lastName = '';
$password = '';

if (isset($_POST['submit'])) {
    // check email
    if (empty($_POST['email'])) {
        $errors['email'] = 'An email is required <br />';
    } else {
        $email = $_POST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'email is not valid <br />';
        }
    }

    // check userName
    if (empty($_POST['userName'])) {
        $errors['userName'] = 'An user name is required <br />';
    } else {
        $userName = $_POST['userName'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $userName)) {
            $errors['userName'] = 'userName must be letters and spaces only <br />';
        }
    }

    // check fistName
    if (empty($_POST['fistName'])) {
        $errors['fistName'] = 'An first name is required <br />';
    } else {
        $fistName = $_POST['fistName'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $fistName)) {
            $errors['fistName'] = 'first name must be letters and spaces only <br />';
        }
    }

    // check lastName
    if (empty($_POST['lastName'])) {
        $errors['lastName'] = 'An last name is required <br />';
    } else {
        $lastName = $_POST['lastName'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $lastName)) {
            $errors['lastName'] = 'last name must be letters and spaces only <br />';
        }
    }

    // check password
    if (empty($_POST['psw'])) {
        $errors['password'] = 'An password is required <br />';
    } else {
        $password = $_POST['psw'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $password)) {
            $errors['password'] = 'password must be letters and spaces only <br />';
        }
    }

    // Check if email is unique
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $emailQuery = "SELECT * FROM Users WHERE email = '$email'";
    $emailResult = mysqli_query($conn, $emailQuery);
    if (mysqli_num_rows($emailResult) > 0) {
        $errors['email'] = 'Email is already in use <br />';
    }

    // Check if username is unique
    $userName = mysqli_real_escape_string($conn, $_POST['userName']);
    $userNameQuery = "SELECT * FROM Users WHERE userName = '$userName'";
    $userNameResult = mysqli_query($conn, $userNameQuery);
    if (mysqli_num_rows($userNameResult) > 0) {
        $errors['userName'] = 'Username is already in use <br />';
    }

    // check if there are no errors if there are no errors then insert the data into the database
    // and redirect to the home page
    if (!array_filter($errors)) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $userName = mysqli_real_escape_string($conn, $_POST['userName']);
        $fistName = mysqli_real_escape_string($conn, $_POST['fistName']);
        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
        $password = password_hash(mysqli_real_escape_string($conn, $_POST['psw']), PASSWORD_DEFAULT);

        $sql = "INSERT INTO Users(firstName, lastName, userName, email, pass) VALUES('$fistName', '$lastName', '$userName', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {
            // add the registered user to premade event
            $userID = mysqli_insert_id($conn);
            $sql = "INSERT INTO `Groups` (`EventID`, `InviteID`, `Accept`) VALUES ('69', '$userID' , '1')";
            mysqli_query($conn, $sql);
            header('Location: ../index.php?success=You have been registered successfully');
        } else {
            echo 'query error: ' . mysqli_error($conn);
        }
    }

}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Register now!</title>
    <link rel="stylesheet" href="../styles/login.css" />
    <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">
</head>

<body>
    <form class="container" action="register.php" method="POST">
        <h1>Ikwilnietbowlen.nl</h1>

        <div class="input_container">
            <label for="email"><b>Email</b></label>
            <input type="text" placeholder="Voer email in" name="email" value="<?php echo $email ?>" />
            <p class="error">
                <?php echo $errors['email'] ?>
            </p>
        </div>

        <div class="input_container">
            <label for="userName"><b>Gebruikersnaam</b></label>
            <input type="text" placeholder="Voer gebruikersnaam in" name="userName" value="<?php echo $userName ?>" />
            <p class="error">
                <?php echo $errors['userName'] ?>
            </p>
        </div>

        <div class="input_container">
            <label for="fistName"><b>Voornaam</b></label>
            <input type="text" placeholder="Voer voornaam in" name="fistName" value="<?php echo $fistName ?>" />
            <p class="error">
                <?php echo $errors['fistName'] ?>
            </p>
        </div>

        <div class="input_container">
            <label for="lastName"><b>Achternaam</b></label>
            <input type="text" placeholder="Voer achternaam in" name="lastName" value="<?php echo $lastName ?>" />
            <p class="error">
                <?php echo $errors['lastName'] ?>
            </p>
        </div>

        <div class="input_container">
            <label for="password"><b>Wachtwoord</b></label>
            <input type="password" placeholder="Voer wachtwoord in" name="psw" />
            <p class="error">
                <?php echo $errors['password'] ?>
            </p>
        </div>
        <input type="submit" name="submit" value="submit" class="knop">
        <a class="tekst" href="login.php">Heeft u al een account? Klik hier!</a>
    </form>
</body>

</html>