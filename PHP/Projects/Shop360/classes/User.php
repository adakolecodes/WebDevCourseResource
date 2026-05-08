<?php

class User {
    
    //Check if email address already exists in the accounts table
    public function emailAlreadyExist($pdo, $email){
        $sql = "SELECT email FROM accounts WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);
        return $account;
    }

    //Create an account with email and password, password should be hashed
    public function createAccount($pdo, $email, $password){
        //Hash the password of user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO accounts (email, password) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$email, $hashedPassword]);
        return $result;
    }

    //Check if email and password are correct
    public function login($pdo, $email, $password){
        $sql = "SELECT * FROM accounts WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($account && password_verify($password, $account['password'])){
            return $account;
        } else {
            return false;
        }
    }
}