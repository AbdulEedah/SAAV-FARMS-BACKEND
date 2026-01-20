<?php 
require_once 'includes/db.php';
include 'includes/header.php'; 
?>
<link rel="stylesheet" href="assets/css/shop.css">

<main class="container">
    <div class="order-builder">
        <div class="product-preview">
            <img src="assets/img/eggs.jpg" alt="Selected Product">
        </div>
        
        <div class="order-form-box">
            <h1>Customize Your Order</h1>
            <p>Wholesale price triggers automatically at 10+ crates.</p>
            
            <form action="checkout.php" method="POST">
                <div class="form-group">
                    <label>Select Quantity (Crates/Trays)</label>
                    <input type="number" name="quantity" id="quantity" value="1" min="1">
                </div>

                <div class="price-breakdown">
                    <p>Unit Price: <span id="display-price">₦2,500</span></p>
                    <p>Delivery Fee: <span>₦2,000</span></p>
                    <h3>Total: <span id="display-total">₦4,500</span></h3>
                </div>

                <input type="hidden" name="final_amount" id="final_amount" value="4500">
                <button type="submit" class="btn btn-primary btn-block">Proceed to Checkout</button>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/calculator.js"></script>