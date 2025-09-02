<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $pass     = $_POST['password'];
    $email    = $_POST['email'];

    echo "user profile <br>";
    echo "Username is: " . $username . "<br>";
    echo "Password is: " . $pass . "<br>";
    echo "Email is: " . $email . "<br>";
} else {
    echo "No action here";
}
?>
