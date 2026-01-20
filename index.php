<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="assets/css/home.css">
<?php 
require_once 'includes/db.php'; 
require_once 'includes/functions.php';
include 'includes/header.php'; 
?>

<main>
    <section class="hero">
        <video autoplay muted loop id="hero-video">
            <source src="assets/img/farm-video.mp4" type="video/mp4">
        </video>
        <div class="hero-overlay">
            <div class="container">
                <div class="hero-content">
                    <h1>Freshness You Can Trust</h1>
                    <p>Get premium organic eggs and seasonal poultry directly from Saav Farms to your doorstep.</p>
                    <div class="hero-btns">
                        <a href="shop.php" class="btn btn-primary">Order Eggs Now</a>
                        <a href="shop.php" class="btn btn-secondary">View Poultry</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="stock-ticker">
        <div class="container">
            <p><strong>Live Stock Update:</strong> <span id="egg-count">420</span> Crates Available | <span class="status-alert">Chicken Season starts in 14 days!</span></p>
        </div>
    </div>

    <section class="features container">
        <div class="feature-card">
            <h3>Organic Feed</h3>
            <p>Our birds are fed with 100% natural grains.</p>
        </div>
        <div class="feature-card">
            <h3>Daily Harvest</h3>
            <p>Eggs are collected and sorted every morning.</p>
        </div>
        <div class="feature-card">
            <h3>Fast Delivery</h3>
            <p>From our farm to your kitchen in 24 hours.</p>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>