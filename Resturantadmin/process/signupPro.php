<?php

$conn = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection failed: " . mysqli_connect_error());

if (isset($_POST['user']) && $_POST['user'] == 'signup') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO signup (signup_name, signup_email, signup_password) VALUES ('$name', '$email', '$password')";

    if (mysqli_query($conn, $query)) {

        $_SESSION['message'] = "User registered successfully!";
    } else {
        $_SESSION['message'] = "Error: " . mysqli_error($conn);
    }
    
    header("Location: ../../index.php");
    exit();
}
?>

