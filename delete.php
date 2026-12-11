<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Flower deleted successfully.";
    } else {
        echo "Error deleting flower: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    header("Location: sidebar.php");
    exit();
} else {
    echo "Invalid request.";
}
?>
