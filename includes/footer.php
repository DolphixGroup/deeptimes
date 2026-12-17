<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <a href="index.php" class="logo-link">
                        <img src="assets/images/logo/logo.png" alt="DeepTimes Global" class="logo-img" width="200" height="60" loading="lazy">
                        <div class="logo-text">
                            <span class="logo-taglin">Professional repair services for all your electronic devices. Fast, reliable, and affordable — serving Kigali and beyond.</span>
            </div>
        </a>
                </div>
            </div>
            <div class="footer-col">
    <h4>Services</h4>
    <ul class="footer-services-list">
        <li><a href="service-computer.php">Computer Repair</a></li>
        <li><a href="service-phone.php">Phone Repair</a></li>
        <li><a href="service-tv.php">TV Repair</a></li>
        <li  class="footer-service-hidden"><a href="service-tablet.php">Tablet Repair</a></li>
        <li class="footer-service-hidden"><a href="service-printer.php">Printer Repair</a></li>
        <li class="footer-service-hidden"><a href="service-projector.php">Projector Repair</a></li>
        <li class="footer-service-hidden"><a href="service-network.php">Network Devices</a></li>
        <li class="footer-service-hidden"><a href="service-camera.php">CCTV Camera Installation</a></li>
    </ul>
    <button class="footer-toggle-btn" onclick="toggleFooterServices(this)" aria-expanded="false">
        View More <i class="fas fa-chevron-down"></i>
    </button>
</div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="contact.php#quote-form">Request a Quote</a></li>
                </ul>
            </div>
          <div class="footer-col">
    <h4>Contact</h4>
    <p><i class="fas fa-phone"></i> <?php echo COMPANY_PHONE; ?></p>
    <p><i class="fas fa-envelope"></i> <a href="mailto:<?php echo COMPANY_PUBLIC_EMAIL; ?>"><?php echo COMPANY_PUBLIC_EMAIL; ?></a></p>
    <p><i class="fas fa-map-marker-alt"></i> <?php echo COMPANY_ADDRESS; ?></p>
    <div class="footer-socials">
        <a href="<?php echo SOCIAL_FACEBOOK; ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
        <a href="<?php echo SOCIAL_INSTAGRAM; ?>" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
        <a href="<?php echo SOCIAL_X; ?>" aria-label="X (Twitter)" target="_blank" rel="noopener noreferrer"><i class="fab fa-x-twitter"></i></a>
        <a href="<?php echo SOCIAL_TIKTOK; ?>" aria-label="TikTok" target="_blank" rel="noopener noreferrer"><i class="fab fa-tiktok"></i></a>
    </div>
</div>

        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo COMPANY_NAME; ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<a href="https://wa.me/<?php echo COMPANY_WHATSAPP; ?>" class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

</body>
</html>
