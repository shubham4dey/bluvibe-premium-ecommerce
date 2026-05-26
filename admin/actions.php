<?php

require_once '../config/db.php';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['action']) && $_POST['action'] == 'add_product') {

        $name = $_POST['name'];

        $brand = $_POST['brand'];

        $price = $_POST['price'];

        $old_price = $_POST['old_price'] ?: null;

        $image = $_POST['image'];

        $category = $_POST['category'];
 
        try {

            $stmt = $pdo->prepare("INSERT INTO products (name, brand, price, old_price, image, category) VALUES (?, ?, ?, ?, ?, ?)");

            $stmt->execute([$name, $brand, $price, $old_price, $image, $category]);

            header("Location: products.php?success=1");

        } catch (PDOException $e) {

            echo "Error: " . $e->getMessage();

        }

    }

}

?>
 