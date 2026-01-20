<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="assets/css/forms.css">
<?php 
require_once 'includes/db.php'; 
require_once 'includes/functions.php';
include 'includes/header.php'; 
?>

<main class="container">
    <section class="contact-header">
        <h1>Contact Saav Farms</h1>
        <p>Have questions about bulk orders or farm visits? Reach out to us.</p>
    </section>

    <div class="contact-grid">
        <div class="contact-info">
            <div class="info-box">
                <h3>Our Location</h3>
                <p>123 Farm Road, Epe / Ikorodu Axis,<br>Lagos State, Nigeria.</p>
            </div>
            <div class="info-box">
                <h3>Call / WhatsApp</h3>
                <p>+234 800 000 0000</p>
                <a href="https://wa.me/2348000000000" class="btn btn-whatsapp">Chat on WhatsApp</a>
            </div>
            <div class="info-box">
                <h3>Email Us</h3>
                <p>hello@saavfarms.com</p>
            </div>
        </div>

        <div class="contact-form">
            <form action="includes/send-email.php" method="POST">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>