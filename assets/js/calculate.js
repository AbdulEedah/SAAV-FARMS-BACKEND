// assets/js/calculator.js

function updatePrice() {
    const qtyInput = document.getElementById('quantity');
    const priceDisplay = document.getElementById('display-price');
    const totalDisplay = document.getElementById('display-total');
    
    // Set your rates here
    const retailPrice = 2500;    // Price per crate for < 10
    const wholesalePrice = 2200; // Price per crate for 10+
    const deliveryFee = 2000;

    let qty = parseInt(qtyInput.value) || 1;
    let currentPrice = (qty >= 10) ? wholesalePrice : retailPrice;

    // Update UI
    priceDisplay.innerText = `₦${currentPrice.toLocaleString()}`;
    
    let subtotal = qty * currentPrice;
    let grandTotal = subtotal + deliveryFee;
    
    totalDisplay.innerText = `₦${grandTotal.toLocaleString()}`;
    
    // Update hidden input for the checkout page
    document.getElementById('final_amount').value = grandTotal;
}

// Attach listener to input field if it exists on page
if(document.getElementById('quantity')) {
    document.getElementById('quantity').addEventListener('input', updatePrice);
}