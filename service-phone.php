<?php $page_title = 'Phone Screen & Battery Repair in Kigali'; $page_desc = 'iPhone, Samsung, Huawei and other smartphone repair in Kigali: screen replacement, battery swaps, charging ports and water damage.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-mobile-alt"></i> Phone Repair</h1>
        <p>Professional phone repair services</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/phone/phone-repair.webp" alt="Phone Repair" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/phone/phone-repair1.webp" alt="Phone Repair 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/phone/phone-repair2.webp" alt="Phone Repair 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/phone/xr.webp" alt="Phone Repair 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/phone/talet.jpg" alt="Phone Repair 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>
        <div class="service-info">
            <h2>About This Service</h2>
            <p>We repair all smartphone brands including iPhone, Samsung, Huawei, and more. Screen replacements, battery swaps, charging port fixes, and water damage recovery.</p>
            <h3>Common Repairs</h3>
            <ul class="check-list">
        <li><i class="fas fa-check-circle"></i> Cracked screen replacement</li>
        <li><i class="fas fa-check-circle"></i> Battery replacement</li>
        <li><i class="fas fa-check-circle"></i> Charging port repair</li>
        <li><i class="fas fa-check-circle"></i> Water damage recovery</li>
        <li><i class="fas fa-check-circle"></i> Camera & speaker repair</li>
        <li><i class="fas fa-check-circle"></i> Software troubleshooting</li>
            </ul>
            <a href="contact.php?device=Phone#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
