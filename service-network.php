<?php $page_title = 'Router & Network Device Repair in Kigali'; $page_desc = 'Router, switch, access point and modem troubleshooting and repair in Kigali. We get your network connected again quickly.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1><i class="fas fa-network-wired"></i> Network Device Repair</h1>
        <p>Professional network device repair services</p>
    </div>
</section>

<section class="section">
    <div class="container service-detail">
        <div class="service-gallery">
            <div class="gallery-main">
                <img id="mainImg" src="assets/images/services/network/4.webp" alt="Network Device Repair" onerror="this.src='assets/images/placeholder.jpg'">
            </div>
            <div class="gallery-thumbs">
                <img src="assets/images/services/network/5.jpg" alt="Network Device Repair 1" loading="lazy" decoding="async" onclick="changeImg(this)" class="active" onerror="this.style.display='none'">
                <img src="assets/images/services/network/2.webp" alt="Network Device Repair 2" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/network/3.opt.webp" alt="Network Device Repair 3" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
                <img src="assets/images/services/network/1.webp" alt="Network Device Repair 4" loading="lazy" decoding="async" onclick="changeImg(this)" onerror="this.style.display='none'">
            </div>
        </div>
        <div class="service-info">
            <h2>About This Service</h2>
            <p>Router, switch, access point, and modem troubleshooting and repair. We restore your network connectivity quickly.</p>
            <h3>Common Repairs</h3>
            <ul class="check-list">
        <li><i class="fas fa-check-circle"></i> Router troubleshooting</li>
        <li><i class="fas fa-check-circle"></i> Switch port repair</li>
        <li><i class="fas fa-check-circle"></i> Access point configuration</li>
        <li><i class="fas fa-check-circle"></i> Modem diagnostics</li>
        <li><i class="fas fa-check-circle"></i> Firmware updates</li>
        <li><i class="fas fa-check-circle"></i> Network cable testing</li>
            </ul>
            <a href="contact.php?device=Network#quote-form" class="btn btn-primary btn-lg" style="margin-top:1.5rem;">
                <i class="fas fa-paper-plane"></i> Request a Quote
            </a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
