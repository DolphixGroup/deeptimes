<?php $page_title = 'Projector Repair in Kigali'; $page_desc = 'DLP, LCD and LED projector repair in Kigali: lamp replacement, colour wheel fixes, overheating and image quality problems.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-video"></i> Projector Repair</h1>
        <p>Professional projector repair services</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/projector/1.jpg" alt="Projector Repair" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/projector/1.jpg" alt="Projector Repair 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/projector/2.jpg" alt="Projector Repair 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/projector/3.webp" alt="Projector Repair 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/projector/4.jpg" alt="Projector Repair 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>
        <div class="service-info">
            <h2>About This Service</h2>
            <p>DLP, LCD, and LED projector repairs. Lamp replacements, color wheel fixes, overheating solutions, and image quality restoration.</p>
            <h3>Common Repairs</h3>
            <ul class="check-list">
        <li><i class="fas fa-check-circle"></i> Lamp replacement</li>
        <li><i class="fas fa-check-circle"></i> Color wheel repair</li>
        <li><i class="fas fa-check-circle"></i> Overheating solutions</li>
        <li><i class="fas fa-check-circle"></i> Image quality fixes</li>
        <li><i class="fas fa-check-circle"></i> Lens cleaning & repair</li>
        <li><i class="fas fa-check-circle"></i> Power supply repair</li>
            </ul>
            <a href="contact.php?device=Projector#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
