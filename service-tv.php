<?php $page_title = 'TV Repair'; $page_desc = 'TV Repair services by Deeptimes Global in Kigali, Rwanda.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-tv"></i> Monitor/TV Repair</h1>
        <p>Professional Tv/Monitor repair services</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/tv/2.webp" alt="TV Repair" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/tv/1.webp" alt="TV Repair 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/tv/2.webp" alt="TV Repair 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/tv/3.opt.webp" alt="TV Repair 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/tv/" alt="TV Repair 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>
        <div class="service-info">
            <h2>About This Service</h2>
            <p>LED, LCD, OLED, and Smart TV repairs. We fix display issues, power supply problems, motherboard failures, and backlight issues for all major brands.</p>
            <h3>Common Repairs</h3>
            <ul class="check-list">
        <li><i class="fas fa-check-circle"></i> Backlight repair</li>
        <li><i class="fas fa-check-circle"></i> Power supply replacement</li>
        <li><i class="fas fa-check-circle"></i> Motherboard repair</li>
        <li><i class="fas fa-check-circle"></i> Display panel issues</li>
        <li><i class="fas fa-check-circle"></i> Sound problems</li>
        <li><i class="fas fa-check-circle"></i> Smart TV software updates</li>
            </ul>
            <a href="contact.php?device=Tv#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
