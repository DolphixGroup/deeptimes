<?php $page_title = 'Computer & Laptop Repair in Kigali'; $page_desc = 'Desktop, laptop and all-in-one repair in Kigali: hardware faults, virus removal, OS reinstall, RAM/SSD upgrades and motherboard repair.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-laptop"></i> Computer Repair</h1>
        <p>Professional computer repair services</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/computer/1.webp" alt="Computer Repair" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/computer/2.webp" alt="Computer Repair 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/computer/3.webp" alt="Computer Repair 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/computer/0.jpg" alt="Computer Repair 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/computer/0.jpg" alt="Computer Repair 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>
        <div class="service-info">
            <h2>About This Service</h2>
            <p>We diagnose and fix desktops, laptops, and all-in-one PCs. From hardware failures to software issues, virus removal, OS reinstallation, RAM/SSD upgrades, and motherboard repairs.</p>
            <h3>Common Repairs</h3>
            <ul class="check-list">
        <li><i class="fas fa-check-circle"></i> Laptop screen replacement</li>
        <li><i class="fas fa-check-circle"></i> Desktop hardware repair</li>
        <li><i class="fas fa-check-circle"></i> Motherboard diagnostics</li>
        <li><i class="fas fa-check-circle"></i> RAM & SSD upgrades</li>
        <li><i class="fas fa-check-circle"></i> Virus removal & OS reinstall</li>
        <li><i class="fas fa-check-circle"></i> Hard drive data recovery</li>
            </ul>
            <a href="contact.php?device=Computer#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
