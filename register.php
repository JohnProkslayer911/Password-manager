<?php
session_start();
include 'connect.php';

// REGISTER
if (isset($_POST['signUp'])) {

    $firstName = $_POST['fName'];
    $lastName  = $_POST['lName'];
    $email     = $_POST['email'];
    $password  = md5($_POST['password']);

    // Check existing email
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "Email already exists!";
        exit();
    }

    // Insert new user
    $insert = "INSERT INTO users(firstName, lastName, email, password)
               VALUES ('$firstName', '$lastName', '$email', '$password')";

    if ($conn->query($insert)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}



// LOGIN
if (isset($_POST['signIn'])) {

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $_SESSION['email'] = $row['email'];

        header("Location: homepage.php");
        exit();
    } else {
        echo "Incorrect email or password!";
    }
}

?>
