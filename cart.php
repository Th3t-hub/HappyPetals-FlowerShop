<?php
session_start();
include("config.php");

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $session_id = session_id();

    $query = "INSERT INTO cart (product_id, quantity, session_id) VALUES ('$product_id', '$quantity', '$session_id')";
    mysqli_query($conn, $query);

    header("Location: view_cart.php");
}
?>
