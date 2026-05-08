<?php

class Validator {
    public static function emailIsNotValid($email) {
        return !filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function passwordIsNotValid($password) {
        // Password must be at least 5 characters long and not more than 15 characters long
        return strlen($password) < 5 || strlen($password) > 15;
    }
}