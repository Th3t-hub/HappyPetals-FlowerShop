
<?php
session_start();
include("config.php");

require 'vendor/autoload.php'; // Include Composer's autoloader
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get action to be applied to all orders
    $action = $_POST['action'];
    $customer_name = $_POST['customer_name'];

    if ($action == 'confirm' || $action == 'cancel' || $action == 'delete') {
        // Loop through all orders for the same customer and apply the action
        $query = "SELECT id, email FROM orders WHERE customer_name='$customer_name' AND status='Pending'";
        $orders_query = mysqli_query($conn, $query);

        while ($order = mysqli_fetch_assoc($orders_query)) {
            $order_id = $order['id'];
            $customer_email = $order['email'];

            // Apply action (Confirm, Cancel, Delete)
            if ($action == 'confirm') {
                // Update order status to 'Completed'
                $query = "UPDATE orders SET status='Completed' WHERE id='$order_id'";
                mysqli_query($conn, $query);

                // Send confirmation email
                $subject = "Your Order Has Been Confirmed";
                $message = "Dear " . $customer_name . ",\n\nYour order has been confirmed and is now marked as completed. Thank you for your purchase!";

                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'happypetals995@gmail.com';
                    $mail->Password = 'qexv hwvj cjix qqjf';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->setFrom('happypetals995@gmail.com', 'HappyPetals');
                    $mail->addAddress($customer_email);
                    $mail->isHTML(false);
                    $mail->Subject = $subject;
                    $mail->Body = $message;
                    $mail->send();
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }

            } elseif ($action == 'cancel') {
                // Update order status to 'Cancelled'
                $query = "UPDATE orders SET status='Cancelled' WHERE id='$order_id'";
                mysqli_query($conn, $query);

                // Send cancellation email
                $subject = "Your Order Has Been Cancelled";
                $message = "Dear " . $customer_name . ",\n\nWe're sorry to inform you that your order has been cancelled. If you have any questions, please contact us.";

                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'happypetals995@gmail.com';
                    $mail->Password = 'qexv hwvj cjix qqjf';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->setFrom('happypetals995@gmail.com', 'HappyPetals');
                    $mail->addAddress($customer_email);
                    $mail->isHTML(false);
                    $mail->Subject = $subject;
                    $mail->Body = $message;
                    $mail->send();
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }

            } elseif ($action == 'delete') {
                // Delete the order
                $query = "DELETE FROM orders WHERE customer_name='$customer_name'";

                mysqli_query($conn, $query);
            }
        }
    }

    // Redirect to the admin dashboard after processing
    header("Location: admin.php");
    exit();
}

// Fetch orders grouped by customer and payment slip
$result = mysqli_query($conn, "SELECT orders.id, customer_name, email, products.name AS product_name, 
    quantity, total_price, status, slip, order_date FROM orders 
    JOIN products ON orders.product_id = products.id ORDER BY customer_name, slip, order_date DESC");

// Group orders by customer, payment slip, and order date
$grouped_orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $grouped_orders[$row['customer_name']][$row['slip']][$row['order_date']][] = $row;
}
?>

<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title>

  <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f8ff; /* Light Blue background */
        text-align: center;
        padding: 50px;
    }
    h1 {
        color: #ff69b4; /* Hot Pink color */
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        background: #fff;
        box-shadow: 0 0 15px rgba(255, 105, 180, 0.3); /* Light pink shadow */
    }
    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #ffb6c1; /* Light Pink */
        color: #fff;
    }
    tr:hover {
        background-color: #fce4ec; /* Light pink hover effect */
    }
    button {
        background-color: #ff69b4; /* Hot Pink */
        color: #fff;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin: 5px;
        transition: background 0.3s ease;
    }
    button:hover {
        background-color: #ff1493; /* Deeper Pink on hover */
    }
    a {
        text-decoration: none;
        color: #ff69b4; /* Hot Pink */
        font-weight: bold;
        margin-top: 20px;
        display: inline-block;
    }
    a:hover {
        color: #ff1493; /* Deeper Pink on hover */
    }
</style>

    </style></head>
<body>
<h1>Admin Dashboard</h1>
<form method="POST">
    <table border="1">
        <tr>
            <th>Customer</th>
            <th>Email</th>
            <th>Products</th>
            <th>Quantity</th> <!-- Added Quantity column -->
            <th>Total Price</th>
            <th>Status</th>
            <th>Payment Slip</th>
            <th>Order Date</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($grouped_orders as $customer_name => $slips) {
            foreach ($slips as $slip => $order_dates) {
                foreach ($order_dates as $order_date => $orders) { ?>

                    <tr>
                        <td rowspan="<?php echo count($orders); ?>"><?php echo $customer_name; ?></td>
                        <td rowspan="<?php echo count($orders); ?>"><?php echo $orders[0]['email']; ?></td>

                        <!-- Loop through orders for the same customer, slip, and order date -->
                        <td>
                            <?php echo $orders[0]['product_name']; ?>
                        </td>
                        <td>
                            <?php echo $orders[0]['quantity']; ?> <!-- Display Quantity -->
                        </td>
                        <td>
                            $<?php echo $orders[0]['total_price']; ?>
                        </td>
                        <td><?php echo $orders[0]['status']; ?></td>
                        <td>
                            <?php if ($orders[0]['slip']) { ?>
                                <a href="<?php echo $orders[0]['slip']; ?>" target="_blank">View Slip</a>
                            <?php } else { ?>
                                No slip uploaded
                            <?php } ?>
                        </td>
                        <td><?php echo $orders[0]['order_date']; ?></td>

                        <td rowspan="<?php echo count($orders); ?>">
                            <input type="hidden" name="customer_name" value="<?php echo $customer_name; ?>">
                            <?php if ($orders[0]['status'] == 'Pending') { ?>
                                <button type="submit" name="action" value="confirm">✅ Confirm All</button>
                                <button type="submit" name="action" value="cancel">❌ Cancel All</button>
                            <?php } ?>
                            
                            <button type="submit" name="action" value="delete">🗑️ Delete All</button>
                        </td>
                    </tr>
                    <?php
                    // Loop through the other orders for the same customer, slip, and order date
                    for ($i = 1; $i < count($orders); $i++) {
                        ?>
                        <tr>
                            <td><?php echo $orders[$i]['product_name']; ?></td>
                            <td><?php echo $orders[$i]['quantity']; ?> <!-- Display Quantity --></td>
                            <td>$<?php echo $orders[$i]['total_price']; ?></td>
                            <td><?php echo $orders[$i]['status']; ?></td>
                            <td>
                                <?php if ($orders[$i]['slip']) { ?>
                                    <a href="<?php echo $orders[$i]['slip']; ?>" target="_blank">View Slip</a>
                                <?php } else { ?>
                                    No slip uploaded
                                <?php } ?>
                            </td>
                            <td><?php echo $orders[$i]['order_date']; ?></td>
                        </tr>

                    <?php } ?>
                <?php } ?>
            <?php } ?>
                       
        <?php } ?>
    </table>
</form>


<a href="sidebar.php">Back to Home</a>

</body>
</html>
