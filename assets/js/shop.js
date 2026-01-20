/**
 * SAAV FARMS - CORE SOURCE JS
 * Handles Cart, UI State, and Stock Validation
 */

document.addEventListener('DOMContentLoaded', () => {
    console.log("Saav Farms Source Loaded...");

    // 1. SELECTORS
    const cartCountEl = document.getElementById('cart-count');
    const orderForm = document.getElementById('orderForm');
    
    // 2. LIVE STOCK TICKER ANIMATION
    const eggCount = document.getElementById('egg-count');
    if (eggCount) {
        // Simple animation to make the numbers feel "live"
        let count = 0;
        let target = parseInt(eggCount.innerText);
        let timer = setInterval(() => {
            count += 5;
            eggCount.innerText = count;
            if (count >= target) {
                eggCount.innerText = target;
                clearInterval(timer);
            }
        }, 20);
    }

    // 3. CART STORAGE LOGIC (Vanilla JS)
    let cart = JSON.parse(localStorage.getItem('saav_cart')) || [];
    updateCartIcon();

    window.addToCart = function(productName, price, qtyId) {
        const qty = parseInt(document.getElementById(qtyId).value);
        
        const item = {
            name: productName,
            price: price,
            quantity: qty,
            total: price * qty
        };

        // Add to local storage
        cart.push(item);
        localStorage.setItem('saav_cart', JSON.stringify(cart));
        
        updateCartIcon();
        alert(`${productName} added to cart!`);
    };

    function updateCartIcon() {
        if (cartCountEl) {
            cartCountEl.innerText = cart.length;
        }
    }

    // 4. FORM VALIDATION (For Contact & Checkout)
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const inputs = form.querySelectorAll('input[required]');
            let valid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = "red";
                } else {
                    input.style.borderColor = "#ddd";
                }
            });

            if (!valid) {
                e.preventDefault();
                alert("Please fill all required fields.");
            }
        });
    });

    // 5. SMOOTH SCROLL FOR ANCHORS
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});

/**
 * 6. WHOLESALE LOGIC HELPER
 * Checks if quantity qualifies for wholesale discount
 */
function checkWholesaleEligibility(qty) {
    const threshold = 10; // Minimum 10 crates for wholesale
    return qty >= threshold;
}