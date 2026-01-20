<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="assets/css/forms.css">
<?php 
require_once 'includes/db.php'; 
require_once 'includes/functions.php';
include 'includes/header.php'; 
?>

<main class="container">
    <div class="checkout-container">
        <div class="order-summary">
            <h2>Order Summary</h2>
            <div class="summary-card">
                <div class="summary-item">
                    <span>Product:</span>
                    <span id="product-name">Fresh Farm Eggs</span>
                </div>
                <div class="summary-item">
                    <span>Quantity:</span>
                    <span id="summary-qty">5 Crates</span>
                </div>
                <div class="summary-item">
                    <span>Delivery Fee:</span>
                    <span>₦2,000</span>
                </div>
                <hr>
                <div class="summary-item total">
                    <span>Total Amount:</span>
                    <span id="total-price">₦14,500</span>
                </div>
            </div>
        </div>

        <div class="checkout-form">
            <h2>Delivery Details</h2>
            <form id="paymentForm">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="full-name" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="email-address" required placeholder="john@example.com">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" id="phone" required placeholder="08012345678">
                </div>
                <div class="form-group">
                    <label>Delivery Address</label>
                    <textarea id="address" required placeholder="Enter your full house address"></textarea>
                </div>
                
                <p class="payment-notice">Note: Your order will be confirmed immediately after payment.</p>
                
                <button type="submit" class="btn btn-primary btn-block">Pay Now (Securely)</button>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script src="assets/js/payment.js"></script>