<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer.php';  // PHPMailer ဖိုင်ကိုအပေါ်မှာထည့်ပါ

function sendConfirmationEmail($email, $name, $order_id) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@gmail.com'; // သင့် Gmail
        $mail->Password = 'your_app_password';    // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Sender & Receiver
        $mail->setFrom('your_email@gmail.com', 'Crochet Flower Shop');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Order Confirmation';
        $mail->Body = "
            <h2>Hello $name,</h2>
            <p>Your Order <strong>#$order_id</strong> has been Confirmed ✅</p>
            <p>Thank you for shopping with us 🌸</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Email couldn't be sent. Error: {$mail->ErrorInfo}";
        return false;
    }
}
?>
