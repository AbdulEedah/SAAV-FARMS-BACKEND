<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="assets/css/shop.css">
<?php 
require_once 'includes/db.php'; 
require_once 'includes/functions.php';
include 'includes/header.php'; 
?>

<main class="container">
    <header class="page-header">
        <h1>Fresh From The Farm</h1>
        <p>Select your products below. Wholesale discounts apply to orders of 10+ crates.</p>
    </header>

    <div class="product-grid">
        <div class="product-card">
            <div class="product-img">
                <img src="assets/img/eggs.jpg" alt="Fresh Farm Eggs">
                <span class="badge">In Stock</span>
            </div>
            <div class="product-info">
                <h3>Fresh Farm Eggs</h3>
                <p>Nutritious organic eggs collected daily. Available in crates and trays.</p>
                <div class="price-row">
                    <span class="price">₦2,500 <small>/ Crate</small></span>
                </div>
                <a href="order-details.php?id=eggs" class="btn btn-primary">Book Now</a>
            </div>
        </div>

        <?php 
        // Junior Dev Logic: In a real app, these dates come from the database
        $is_chicken_season = false; // Toggle this to true/false to test
        ?>
        
        <div class="product-card <?php echo !$is_chicken_season ? 'disabled' : ''; ?>">
            <div class="product-img">
                <img src="assets/img/chicken.jpg" alt="Poultry Chicken">
                <?php if(!$is_chicken_season): ?>
                    <div class="overlay-msg">Out of Season</div>
                <?php else: ?>
                    <span class="badge secondary">Seasonal</span>
                <?php endif; ?>
            </div>
            <div class="product-info">
                <h3>Broiler Chicken</h3>
                <p>Well-fed, healthy live or dressed broilers. Perfect for events and home use.</p>
                <div class="price-row">
                    <span class="price">₦4,500 <small>/ KG</small></span>
                </div>
                
                <?php if($is_chicken_season): ?>
                    <a href="order-details.php?id=chicken" class="btn btn-primary">Order Now</a>
                <?php else: ?>
                    <button class="btn btn-disabled" disabled>Unavailable</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>