<?php $page_title = 'Printer Repair & Servicing in Kigali'; $page_desc = 'Inkjet, laser and multifunction printer repair in Kigali: paper jams, print quality, connectivity problems and part replacement.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-print"></i> Printer Repair</h1>
        <p>Professional printer repair services</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/printer/1.webp" alt="Printer Repair" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/printer/1.webp" alt="Printer Repair 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/printer/2.webp" alt="Printer Repair 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/printer/3.webp" alt="Printer Repair 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/printer/4.webp" alt="Printer Repair 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>
        <div class="service-info">
            <h2>About This Service</h2>
            <p>Inkjet, laser, and multifunction printer servicing. We handle paper jams, print quality issues, connectivity problems, and part replacements.</p>
            <h3>Common Repairs</h3>
            <ul class="check-list">
        <li><i class="fas fa-check-circle"></i> Paper jam repair</li>
        <li><i class="fas fa-check-circle"></i> Print head cleaning</li>
        <li><i class="fas fa-check-circle"></i> Toner & ink system repair</li>
        <li><i class="fas fa-check-circle"></i> Roller replacement</li>
        <li><i class="fas fa-check-circle"></i> Connectivity troubleshooting</li>
        <li><i class="fas fa-check-circle"></i> Firmware updates</li>
            </ul>
            <a href="contact.php?device=Printer#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
