<?php 
$firstName = @trim(mysqli_real_escape_string($conn, $_POST["firstName"]));
$lastName = @trim(mysqli_real_escape_string($conn, $_POST["lastName"]));
$email = @trim(mysqli_real_escape_string($conn, $_POST["email"]));
$errors = [
    "firstNameError" => "",
    "lastNameError" => "",
    "emailError" => "",
];
if (isset($_POST["submit"])) {
    $sql = "INSERT INTO users (firstName, lastName, email) 
            VALUES ('$firstName', '$lastName', '$email')";

    if (empty($firstName)) {
        $errors["firstNameError"] = "Please Enter Your First Name!";
    }
    if (empty($lastName)) {
        $errors["lastNameError"] = "Please Enter Your Last Name!";
    }
    if (empty($email)) {
        $errors["emailError"] = "Please Enter Your Email!";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["emailError"] = "This Email Is Incorrect!";
    } 
    
    
    if (!array_filter($errors)) {
        if (mysqli_query($conn, $sql)) {
            header("location: ". $_SERVER["PHP_SELF"]);
        } else {
            echo "Error: " . mysqli_error($conn);
        }
        
    }

}