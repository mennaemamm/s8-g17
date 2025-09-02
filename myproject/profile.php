<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    echo "user profile <br>";
    echo "Username is: " . $username . "<br>";
    echo "Password is: " . $password . "<br>";
    echo "Email is: " . $email . "<br>";
} else {
    echo "No action here";
}
?>

