<?php
session_start();

require_once 'config/db-connect.php';
require_once 'classes/Product.php';

$productInstance = new Product();
$products = $productInstance->getAllProducts($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>
    <p>
        <?php
            if(isset($_SESSION['account_id'])){
                echo "<p style='color:green'>You are logged in as " . htmlspecialchars($_SESSION['user_email']) . "</p>";
                echo "<a href='logout.php'>Logout</a>";
            }
        ?>
    </p>
    <h1>Products</h1>

    <table border>
        <thead>
            <th>Product Name</th>
            <th>Product Price</th>
            <th>Product Category</th>
            <th>Product Description</th>
            <th>View</th>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($product['product_price']); ?></td>
                    <td><?php echo htmlspecialchars($product['product_category']); ?></td>
                    <td><?php echo htmlspecialchars($product['product_description']); ?></td>
                    <td><a href="product-details.php?id=<?php echo $product['id']; ?>">View Details</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>