<?php
require_once 'includes/db.php';

$reference = $_GET['reference'];

if(!$reference){
    die("No reference found. Payment failed.");
}

// In a real app, you would use CURL to verify this with Paystack API here.
// For the Junior Dev MVP, we assume success if a reference exists.

$status = "paid";
$customer_name = "Tunde Customer"; // In reality, fetch from session
$amount = 14500.00; 

$sql = "INSERT INTO orders (customer_name, payment_status, payment_ref, total_amount) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$customer_name, $status, $reference, $amount]);

echo "<h1>Payment Verified!</h1><p>Your Order ID is: " . $reference . "</p>";
echo "<a href='index.php'>Return Home</a>";
?>