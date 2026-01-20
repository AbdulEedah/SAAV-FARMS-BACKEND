// assets/js/payment.js

const paymentForm = document.getElementById('paymentForm');

if (paymentForm) {
    paymentForm.addEventListener("submit", function(e) {
        e.preventDefault();

        const email = document.getElementById("email-address").value;
        const amount = document.getElementById("total-price").innerText.replace(/[^0-9]/g, '');
        const fullName = document.getElementById("full-name").value;

        // Open Paystack Popup
        let handler = PaystackPop.setup({
            key: 'pk_test_YOUR_PUBLIC_KEY_HERE', // Replace with your actual Paystack Key
            email: email,
            amount: amount * 100, // Paystack works in Kobo (Amount * 100)
            currency: 'NGN',
            ref: 'SAAV-' + Math.floor((Math.random() * 1000000000) + 1), // Generate random ref
            
            callback: function(response) {
                // This runs AFTER successful payment
                alert('Payment successful! Reference: ' + response.reference);
                
                // Send to backend to save order
                window.location.href = "verify-payment.php?reference=" + response.reference;
            },
            onClose: function() {
                alert('Transaction cancelled. Your eggs are still waiting!');
            }
        });

        handler.openIframe();
    });
}