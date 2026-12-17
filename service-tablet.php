<?php $page_title = 'Tablet & iPad Repair in Kigali'; $page_desc = 'iPad and Android tablet repair in Kigali: screen replacement, battery fixes, charging problems and software troubleshooting.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-tablet-alt"></i> Tablet Repair</h1>
        <p>Professional tablet repair services</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/tablet/tablet-repair3.webp" alt="Tablet Repair" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/tablet/tablet-repair4.webp" alt="Tablet Repair 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/tablet/tablet-repair.webp" alt="Tablet Repair 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/tablet/Tab.jpg" alt="Tablet Repair 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/tablet/4.jpg" alt="Tablet Repair 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>
        <div class="service-info">
            <h2>About This Service</h2>
            <p>iPad and Android tablet repairs including screen replacements, battery fixes, charging issues, and software troubleshooting.</p>
            <h3>Common Repairs</h3>
            <ul class="check-list">
        <li><i class="fas fa-check-circle"></i> Screen replacement</li>
        <li><i class="fas fa-check-circle"></i> Battery replacement</li>
        <li><i class="fas fa-check-circle"></i> Charging port repair</li>
        <li><i class="fas fa-check-circle"></i> Button & speaker repair</li>
        <li><i class="fas fa-check-circle"></i> Software issues</li>
        <li><i class="fas fa-check-circle"></i> Water damage recovery</li>
            </ul>
            <a href="contact.php?device=Tablet#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
