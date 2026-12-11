<?php
include 'db.php';

if (isset($_GET['id'])&& isset($_POST['name'])) {
    $id = $_GET['id'];
    $name=$_POST['name'];
    $sql = "UPDATE products SET name=? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $name,$id);

    if ($stmt->execute()) {
        echo "Flower updated successfully.";
    } else {
        echo "Error updating flower: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    header("Location: sidebar.php");
    exit();
} else {
    echo "Invalid request.";
}
?>
