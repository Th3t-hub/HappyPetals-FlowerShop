<?php
// Database connection
$host = "localhost";
$username = "root";
$password = "root";
$database = "crochet_shop";

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle incoming POST data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = $_POST['product_name'];
    $productPrice = $_POST['product_price'];
    $quantity = $_POST['quantity'];
    $userId = $_POST['user_id'];

    $stmt = $conn->prepare("INSERT INTO cart (product_name, product_price, quantity, user_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdii", $productName, $productPrice, $quantity, $userId);

    if ($stmt->execute()) {
        echo "Item added to cart successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
