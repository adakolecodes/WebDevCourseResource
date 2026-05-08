<?php

class Product {

    //Function to get all products from the database that are in stock
    public function getAllProducts($pdo){
        //Create an sql query statement
        $sql = "SELECT * FROM products WHERE in_stock = 1";
        //Prepare our statement
        $stmt = $pdo->prepare($sql);
        //Execute our statement
        $stmt->execute();
        //Fetch all products using the fetchAll method as an associative array
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //Return the fetched products
        return $products;
    }

    //Get a single product by its id
    public function getProductById($pdo, $id){
        //Create an sql query statement
        $sql = "SELECT * FROM products WHERE id = ?";
        //Prepare our statement
        $stmt = $pdo->prepare($sql);
        //Execute our statement with the id as a parameter
        $stmt->execute([$id]);
        //Fetch the single product using the fetch method as an associative array
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        //Return the fetched product
        return $product;
    }
}