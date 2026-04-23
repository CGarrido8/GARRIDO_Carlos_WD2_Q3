<?php
$hashedPassword = '$2y$10$D7ff/Uf1DosNZrRxrQSPZeD9jvhkQBh2I4mN7vtoFGNV6EDtAhlda';

if (isset($_POST['username']) && isset($_POST['password'])) {

    if ($_POST['username'] === 'admin' &&
        password_verify($_POST['password'], $hashedPassword)) {

        echo "Login Successful!";
    } else {
        echo "Invalid Credentials";
    }
}
?>