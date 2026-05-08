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
    header("Location: ../register.php");
    exit();
}

if($passwordIsNotValid){
    $_SESSION['error'] = "Password must be between 5 and 15 characters long";
    header("Location: ../register.php");
    exit();
}

//Create an instance of User class
$user = new User();

//Check if email already exists in the accounts table
$emailAlreadyExist = $user->emailAlreadyExist($pdo, $email);

if($emailAlreadyExist){
    $_SESSION['error'] = "Email already exists";
    header("Location: ../register.php");
    exit();
}

//Create an account with email and password
$accountCreated = $user->createAccount($pdo, $email, $password);

if($accountCreated){
    $_SESSION['success'] = "Account created successfully";
    header("Location: ../login.php");
    exit();
} else {
    $_SESSION['error'] = "Failed to create account";
    header("Location: ../register.php");
    exit();
}