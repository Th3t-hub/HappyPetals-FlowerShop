<?php
include 'db.php';
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image);
    $sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$image')";
    $conn->query($sql);
}
$products = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="admin.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffe4f0; /* Light Pink Background */
            color: #333;
            text-align: center;
            padding: 20px;
        }
        h2, h3 {
            color: #ff4081; /* Vibrant Pink Headings */
        }
        form {
            background-color: #e0f7fa; /* Mint Blue Background */
            padding: 40px;
            border-radius: 20px;
            display: inline-block;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
            margin-bottom: 40px;
            text-align: left;
            width: 400px;
        }
        form label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #ff4081;
        }
        input[type="text"], input[type="number"], input[type="file"] {
            margin-bottom: 20px;
            padding: 10px;
            border: 2px solid #ff4081;
            border-radius: 10px;
            width: calc(100% - 22px);
            outline: none;
            transition: border 0.3s;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border: 2px solid #ff1493;
        }
        button {
            background-color: #ff4081;
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background-color: #ff1493;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            background-color: #e0f7fa;
            padding: 15px;
            margin: 10px auto;
            border: 2px solid #ff4081;
            border-radius: 10px;
            max-width: 2000px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        a {
            margin: 0 10px;
            text-decoration: none;
            color: #ff4081;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
            color: #ff1493;
        }
    </style>
</head>
<body>
<h2>Admin Panel - Manage Flowers</h2>
<form method="POST" enctype="multipart/form-data">
    <label for="name">Flower Name</label>
    <input type="text" name="name" id="name" placeholder="Enter flower name" required>
    <label for="price">Price</label>
    <input type="number" name="price" id="price" placeholder="Enter price" required>
    <label for="image">Image</label>
    <input type="file" name="image" id="image" required>
    <button type="submit" name="submit">Add Flower</button>

</form>
<ul>
<h2>Flower List</h2>

    <?php while($row = $products->fetch_assoc()): ?>
        <li>
            <?php echo $row['name'] . ' - $' . $row['price']; ?>
            <div>
                <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
                <a href="update.php?id=<?php echo $row['id']; ?>">Update</a>
            </div>
        </li> 
    <?php endwhile; ?>
</ul>
<a href="sidebar.php">Back to Home</a>
</body>
</html>