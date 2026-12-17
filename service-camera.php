<?php 
$page_title = 'CCTV Camera Installation in Kigali'; 
$page_desc = 'CCTV camera installation, configuration and maintenance for homes and businesses in Kigali, Rwanda.'; 
require 'includes/header.php'; 
?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-camera"></i> CCTV &amp; Camera Installation</h1>
        <p>Professional CCTV installation and security solutions</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        
        <!-- Gallery -->
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/camera/1.webp" alt="Camera Installation" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/camera/1.webp" alt="Camera Installation 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/camera/2.jpg" alt="Camera Installation 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/camera/3.jpg" alt="Camera Installation 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/camera/4.jpg" alt="Camera Installation 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>

        <!-- Info -->
        <div class="service-info">
            <h2>About This Service</h2>
            <p>
                We provide professional CCTV camera installation and configuration services for homes, offices, and businesses. 
                Our solutions ensure 24/7 security monitoring, remote access, and reliable performance.
            </p>

            <h3>Our Services Include</h3>
            <ul class="check-list">
                <li><i class="fas fa-check-circle"></i> CCTV camera installation (indoor & outdoor)</li>
                <li><i class="fas fa-check-circle"></i> DVR/NVR setup and configuration</li>
                <li><i class="fas fa-check-circle"></i> Remote viewing setup (mobile & PC)</li>
                <li><i class="fas fa-check-circle"></i> Camera maintenance and repair</li>
                <li><i class="fas fa-check-circle"></i> Network and cabling setup</li>
                <li><i class="fas fa-check-circle"></i> Security system upgrades</li>
            </ul>

            <h3>Why Choose Us?</h3>
            <ul class="check-list">
                <li><i class="fas fa-check-circle"></i> Professional and experienced technicians</li>
                <li><i class="fas fa-check-circle"></i> High-quality equipment and installation</li>
                <li><i class="fas fa-check-circle"></i> Fast and reliable service</li>
                <li><i class="fas fa-check-circle"></i> Warranty based on service type</li>
            </ul>

            <a href="contact.php?device=Camera#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>

    </div>
</section>

<?php require 'includes/footer.php'; ?>