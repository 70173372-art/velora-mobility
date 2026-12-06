</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="logo logo-light" href="index.php"><?= icon('car', 24) ?><span><?= SITE_NAME ?></span></a>
            <p>Self-drive and chauffeur-driven cars in Lahore. Clean cars, clear prices and a booking you can manage online.</p>
        </div>
        <div>
            <h4>Pages</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="cars.php">Our Cars</a></li>
                <li><a href="about.php">About us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
        <div>
            <h4>Contact</h4>
            <ul class="contact-list">
                <li><?= icon('pin', 16) ?> 24-B Main Boulevard, Gulberg III, Lahore</li>
                <li><?= icon('phone', 16) ?> +92 300 1234567</li>
                <li><?= icon('mail', 16) ?> hello@Velora Mobility.example</li>
                <li><?= icon('clock', 16) ?> Every day, 8 am to 10 pm</li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?> Car Rental. All rights reserved.</p>
        <a href="admin/login.php">Staff login</a>
    </div>
</footer>
<script src="js/main.js"></script>
</body>
</html>
