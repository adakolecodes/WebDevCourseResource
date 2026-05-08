<?php

session_start();

require_once '../config/db-connect.php';
require_once '../classes/Validator.php';
require_once '../classes/User.php';

$email = $_POST['email'];
$password = $_POST['password'];

//Validate email and password
//Create an instance of Validator class and call the validation methods
$validator = new Validator();

$emailIsNotValid = $validator->emailIsNotValid($email);
$passwordIsNotValid = $validator->passwordIsNotValid($password);

if($emailIsNotValid){
    $_SESSION['error'] = "Email is not valid";
    header("Location: ../login.php");
    exit();
}

if($passwordIsNotValid){
    $_SESSION['error'] = "Password must be between 5 and 15 characters long";
    header("Location: ../login.php");
    exit();
}

//Create an instance of User class
$user = new User();

//Login with email and password
$account = $user->login($pdo, $email, $password);

if($account){
    $_SESSION['success'] = "Logged in successfully";
    $_SESSION['user_email'] = $account['email']; // Store user email in session
    $_SESSION['account_id'] = $account['id']; // Store account ID in session
    header("Location: ../products.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid email or password";
    header("Location: ../login.php");
    exit();
}