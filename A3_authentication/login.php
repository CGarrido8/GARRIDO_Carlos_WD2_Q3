<?php
$validUser = [
    'username' => 'admin',
    'password' => 'secret123'
];

// check if form was submitted
if (isset($_POST['username']) && isset($_POST['password'])) {

    // compare input with stored values
    if ($_POST['username'] === $validUser['username'] &&
        $_POST['password'] === $validUser['password']) {

        echo "Welcome Admin";

    } else {
        echo "Invalid Username or Password";
    }
}
?>