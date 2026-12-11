<?php
session_start();
include("config.php");
$session_id = session_id();

if (isset($_POST['checkout'])) {
    $customer_name = $_POST['customer_name'];
    $email = $_POST['email']; // Get the email from the form
    $payment_method = $_POST['payment_method']; // Get the selected payment method

    // Handle the uploaded payment slip image
    $payment_proof_image = ''; // Initialize empty variable for image path
    if (isset($_FILES['payment_proof_image']) && $_FILES['payment_proof_image']['error'] == 0) {
        // Get the temporary file name and original file name
        $file_tmp_name = $_FILES['payment_proof_image']['tmp_name'];
        $file_name = $_FILES['payment_proof_image']['name'];

        // Set the target directory to 'payment_slips' directly (no subfolder like 'uploads')
        $file_path = 'payment_slips/' . uniqid() . '_' . basename($file_name);

        // Move uploaded file to the 'payment_slips' directory
        if (move_uploaded_file($file_tmp_name, $file_path)) {
            // Store the file path if uploaded successfully
            $payment_proof_image = $file_path;
        }
    }

    // Get cart items from the session
    $cart_items = mysqli_query($conn, "SELECT * FROM cart WHERE session_id='$session_id'");

    while ($item = mysqli_fetch_assoc($cart_items)) {
        // Get the price of the product
        $product_price_query = mysqli_query($conn, "SELECT price FROM products WHERE id=" . $item['product_id']);
        $product_price = mysqli_fetch_assoc($product_price_query)['price'];
        $total_price = $item['quantity'] * $product_price;

        // Insert order into the database, including email, payment method, and payment proof image (slip)
        $insert_query = "INSERT INTO orders (customer_name, email, product_id, quantity, total_price, payment_method, slip) 
                         VALUES ('$customer_name', '$email', '{$item['product_id']}', '{$item['quantity']}', '$total_price', '$payment_method', '$payment_proof_image')";

        mysqli_query($conn, $insert_query);
    }

    // Clear the cart after the order is placed
    mysqli_query($conn, "DELETE FROM cart WHERE session_id='$session_id'");

    // Redirect to the order completion page
    header("Location: order_complete.php");
    exit();
}
?>
<html>
<head>
    <title>Checkout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffe6f2;
            text-align: center;
            padding: 50px;
        }
        h2 {
            color: #ff66b2;
        }
        form {
            display: inline-block;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(255, 105, 180, 0.5);
            text-align: left;
            width: 400px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #ff66b2;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ffb6c1;
            border-radius: 10px;
            outline: none;
            background-color: #ffe6f2;
        }
        button {
            background-color: #ff66b2;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background-color: #ff3385;
        }
        #qr_code {
            margin-bottom: 20px;
        }
        img {
            border: 2px solid #ffb6c1;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<h2>Checkout</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Name:</label><input type="text" name="customer_name" required><br>
    <label>Email:</label><input type="email" name="email" required><br>
    
    <label>Payment Method:</label>
    <select name="payment_method" id="payment_method" required>
        <option value="Kpay">Kpay</option>
        <option value="WavePay">WavePay</option>
        <option value="AyaPay">AyaPay</option>
    </select><br>
    
    <div id="qr_code" style="display:none;">
        <img id="qr_image" src="" alt="QR Code" width="150px">
    </div>
    
    <label>Upload Payment Slip:</label>
    <input type="file" name="payment_proof_image" accept="image/*" required><br>
    
    <button type="submit" name="checkout">Confirm Order</button>
</form>

<script>
    document.getElementById('payment_method').addEventListener('change', function() {
        var paymentMethod = this.value;
        var qrImage = document.getElementById('qr_image');
        var qrDiv = document.getElementById('qr_code');
        
        if (paymentMethod === 'Kpay') {
            qrImage.src = 'qr_codes/kpay_qr.png';
        } else if (paymentMethod === 'WavePay') {
            qrImage.src = 'qr_codes/wavepay_qr.png';
        } else if (paymentMethod === 'AyaPay') {
            qrImage.src = 'qr_codes/ayapay_qr.png';
        }
        qrDiv.style.display = 'block';
    });
</script>

</body>
</html>
