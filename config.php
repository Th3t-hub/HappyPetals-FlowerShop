<?php
$conn = mysqli_connect("localhost", "root", "", "mini_shop");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
