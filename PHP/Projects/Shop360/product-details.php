<?php
require_once 'config/db-connect.php';
require_once 'classes/Product.php';

//Check if the id parameter is set in the URL, if not redirect to products page
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

//Get the product id from the URL
$productId = $_GET['id'];

//Create an instance of the Product class
$productInstance = new Product();

//Call the getProductById method to get the single product details using the product id from the URL
$product = $productInstance->getProductById($pdo, $productId);

//If the product is not found, redirect to products page
if (!$product) {
    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
</head>
<body>
    <a href="products.php">Back to Products</a>

    <h1>Product Details</h1>

    <p><strong>Name:</strong> <?php echo htmlspecialchars($product['product_name']); ?></p>
    <p><strong>Description:</strong> <?php echo htmlspecialchars($product['product_description']); ?></p>
    <p><strong>Price:</strong> $<?php echo htmlspecialchars($product['product_price']); ?></p>
    <p><strong>In Stock:</strong> <?php echo $product['in_stock'] ? 'Yes' : 'No'; ?></p>
</body>
</html>