<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="POST" action="">
    <label>Name:</label>
    <input type="text" name="name"><br><br>

    <label>Email Address:</label>
    <input type="email" name="email"><br><br>

    <label>Password:</label>
    <input type="password" name="password"><br><br>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password"><br><br>

    <button type="submit">Submit</button>
</form>

<?php
$errors = [];
$name = $email = $password = "";

$jsonFile = "users.json";

/* Create JSON file if not exists */
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode([], JSON_PRETTY_PRINT));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /* NAME VALIDATION */
    if (empty($_POST["name"])) {
        $errors[] = "Name is required.";
    } else {
        $name = htmlspecialchars(trim($_POST["name"]));
    }

    /* EMAIL VALIDATION */
    if (empty($_POST["email"])) {
        $errors[] = "Email is required.";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }
    }

    /* PASSWORD VALIDATION */
    if (empty($_POST["password"])) {
        $errors[] = "Password is required.";
    } else {
        $password = $_POST["password"];

        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }

        if (!preg_match('/[@#]/', $password)) {
            $errors[] = "Password must contain at least one special character (@ or #).";
        }
    }

    /* CONFIRM PASSWORD */
    if (empty($_POST["confirm_password"])) {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $_POST["confirm_password"]) {
        $errors[] = "Passwords do not match.";
    }

    /* SAVE DATA IF NO ERRORS */
    if (empty($errors)) {

        $users = json_decode(file_get_contents($jsonFile), true);

        if (!is_array($users)) {
            $users = [];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $users[] = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed_password
        ];

        if (file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT))) {
            echo "<p style='color:green; font-weight:bold;'>Registered successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error saving data.</p>";
        }
    }

    /* DISPLAY ERRORS */
    if (!empty($errors)) {
        echo "<div style='color:red;'><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul></div>";
    }
}
?>

</body>
</html>
