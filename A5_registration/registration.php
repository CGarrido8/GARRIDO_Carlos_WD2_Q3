<?php
// check if request came from form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // clean inputs (remove spaces and special chars)
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);

    // validate name
    if (empty($name) || strlen($name) < 3) {
        echo "Name must be at least 3 characters.";

    // validate email
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";

    // validate password
    } elseif (strlen($password) < 6) {
        echo "Password must be at least 6 characters.";

    // if everything is okay
    } else {
        echo "Registration Successful! Welcome $name";
    }
}
?>