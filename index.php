<?php
$page_title    = 'Computer & Phone Repair in Kigali';
$page_desc     = 'Computer, laptop, phone, tablet, TV, printer and network repair in Kigali, Rwanda. Free quotes, quality parts and a warranty on repairs.';
$preload_image = 'assets/images/hero/lab.webp';
$extra_css     = 'css/home.css';

// Real customer reviews only. Each: ['name' => '...', 'quote' => '...', 'stars' => 5].
// The testimonials section stays hidden while this list is empty.
// TODO: add 3 real reviews (e.g. from Google), with the customers' permission.
$reviews = [];

require 'includes/header.php';   // also loads $services (includes/services-data.php)
?>

<!-- 1. Hero -->
<section class="home-hero">
    <div class="home-hero-media" aria-hidden="true">
        <img src="assets/images/hero/lab.webp" alt="" width="1920" height="590" fetchpriority="high">
    </div>
    <div class="container home-hero-grid">
        <div class="home-hero-text">
            <p class="home-eyebrow"><i class="fas fa-map-marker-alt"></i> Kigali, Rwanda</p>
            <h1>Fast, Reliable Repair Services</h1>
            <ul class="home-hero-points">
                <li><i class="fas fa-check"></i> Free quote before any repair</li>
                <li><i class="fas fa-check"></i> Updates while we fix your device</li>
                <li><i class="fas fa-check"></i> Warranty, depending on device &amp; service</li>
            </ul>
        </div>
    </div>
</section>

<!-- 2. Key benefits -->
<section class="home-section home-benefits" aria-labelledby="benefits-title">
    <div class="container">
        <div class="benefits-layout">
        <div class="benefits-media" data-reveal>
            <picture>
                <source srcset="assets/images/hero/workshop-poster.webp" media="(prefers-reduced-motion: reduce)" type="image/webp">
                <source srcset="assets/images/hero/workshop.webp" type="image/webp">
                <img src="assets/images/hero/workshop.gif" alt="Deeptimes Global technicians repairing a laptop, a phone, a printer and a projector" width="553" height="309" loading="lazy">
            </picture>
        </div>
        <div>
        <h2 id="benefits-title" class="benefits-title">Why choose Deeptimes Global</h2>
        <div class="benefit-grid">
            <div class="benefit-card" data-reveal>
                <div class="benefit-icon"><i class="fas fa-route"></i></div>
                <h3>Always kept informed</h3>
                <p>Repair time depends on the fault. We keep you updated and you can follow your device's repair.</p>
            </div>
            <div class="benefit-card" data-reveal>
                <div class="benefit-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Warranty on repairs</h3>
                <p>Our repairs come with a warranty. Its terms depend on the device and the service.</p>
            </div>
            <div class="benefit-card" data-reveal>
                <div class="benefit-icon"><i class="fas fa-user-cog"></i></div>
                <h3>Skilled technicians</h3>
                <p>A team of 15 technicians for computers, phones, TVs, printers, networks and CCTV.</p>
            </div>
        </div>
        </div>
        </div>
    </div>
</section>

<!-- 3. Services -->
<section class="home-section home-section-alt" id="services" aria-labelledby="services-title">
    <div class="container">
        <div class="home-heading">
            <h2 id="services-title">Our repair services</h2>
            <p>From a cracked phone screen to an office network: one team for all your devices.</p>
        </div>
        <div class="home-services">
<?php foreach ($services as $svc): ?>
            <a href="<?php echo $svc['url']; ?>" class="home-service" data-reveal>
                <span class="home-service-icon"><i class="fas <?php echo $svc['icon']; ?>"></i></span>
                <span class="home-service-name"><?php echo $svc['name']; ?></span>
                <span class="home-service-desc"><?php echo $svc['short']; ?></span>
                <span class="home-service-more">Learn more <i class="fas fa-arrow-right"></i></span>
            </a>
<?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. How it works -->
<section class="home-section" aria-labelledby="how-title">
    <div class="container">
        <div class="home-heading">
            <h2 id="how-title">How it works</h2>
            <p>No surprises: you know what needs doing before any work starts.</p>
        </div>
        <ol class="home-steps">
            <li data-reveal>
                <span class="step-num">1</span>
                <h3>Diagnosis</h3>
                <p>Bring your device or describe the problem. A technician finds the cause.</p>
            </li>
            <li data-reveal>
                <span class="step-num">2</span>
                <h3>Quote before any work</h3>
                <p>We explain what needs fixing and give you a quote before we start.</p>
            </li>
            <li data-reveal>
                <span class="step-num">3</span>
                <h3>You approve</h3>
                <p>Nothing is repaired without your OK. If you decide not to go ahead, you collect your device.</p>
            </li>
            <li data-reveal>
                <span class="step-num">4</span>
                <h3>Repair &amp; warranty</h3>
                <p>We repair it and keep you updated. The warranty depends on the device and service.</p>
            </li>
        </ol>
    </div>
</section>

<!-- 5. Stats (final numbers are in the HTML; the count-up is only decoration) -->
<section class="home-stats" aria-label="Deeptimes Global in numbers">
    <div class="container home-stats-grid">
        <div class="home-stat"><span class="home-stat-num" data-count="15">15</span><span class="home-stat-label">Technicians</span></div>
        <div class="home-stat"><span class="home-stat-num" data-count="1000" data-suffix="+">1000+</span><span class="home-stat-label">Devices repaired</span></div>
        <div class="home-stat"><span class="home-stat-num" data-count="500" data-suffix="+">500+</span><span class="home-stat-label">Satisfied customers</span></div>
        <!-- Owner figures (2026-12-17): 15 technicians, 1000+ devices repaired, 500+ satisfied customers -->
    </div>
</section>

<!-- 6. Brands: slim band, logos slide slowly (still row if the visitor prefers less motion) -->
<section class="brand-band" aria-labelledby="brands-title">
    <div class="container">
        <h2 id="brands-title" class="brand-band-label">We repair all major brands</h2>
    </div>
    <div class="brand-marquee">
        <div class="brand-track">
            <div class="brand-group">
                <img src="assets/images/brands/hp.webp" alt="HP" width="89" height="90" decoding="async">
                <img src="assets/images/brands/dell.webp" alt="Dell" width="90" height="90" decoding="async">
                <img src="assets/images/brands/lenovo.webp" alt="Lenovo" width="144" height="90" decoding="async">
                <img src="assets/images/brands/apple.webp" alt="Apple" width="139" height="90" decoding="async">
                <img src="assets/images/brands/samsung.webp" alt="Samsung" width="180" height="90" decoding="async">
                <img src="assets/images/brands/epson.webp" alt="Epson" width="258" height="90" decoding="async">
                <img src="assets/images/brands/canon.webp" alt="Canon" width="423" height="90" decoding="async">
                <img src="assets/images/brands/asus.webp" alt="Asus" width="127" height="90" decoding="async">
                <img src="assets/images/brands/cisco.webp" alt="Cisco" width="153" height="90" decoding="async">
                <img src="assets/images/brands/mikrotik.webp" alt="MikroTik" width="245" height="90" decoding="async">
                <img src="assets/images/brands/tplink.webp" alt="TP-Link" width="185" height="90" decoding="async">
                <img src="assets/images/brands/ubiquiti.webp" alt="Ubiquiti" width="243" height="90" decoding="async">
                <img src="assets/images/brands/dlink.webp" alt="D-Link" width="382" height="90" decoding="async">
                <img src="assets/images/brands/netgear.webp" alt="Netgear" width="605" height="90" decoding="async">
            </div>
            <div class="brand-group" aria-hidden="true">
                <img src="assets/images/brands/hp.webp" alt="" width="89" height="90" decoding="async">
                <img src="assets/images/brands/dell.webp" alt="" width="90" height="90" decoding="async">
                <img src="assets/images/brands/lenovo.webp" alt="" width="144" height="90" decoding="async">
                <img src="assets/images/brands/apple.webp" alt="" width="139" height="90" decoding="async">
                <img src="assets/images/brands/samsung.webp" alt="" width="180" height="90" decoding="async">
                <img src="assets/images/brands/epson.webp" alt="" width="258" height="90" decoding="async">
                <img src="assets/images/brands/canon.webp" alt="" width="423" height="90" decoding="async">
                <img src="assets/images/brands/asus.webp" alt="" width="127" height="90" decoding="async">
                <img src="assets/images/brands/cisco.webp" alt="" width="153" height="90" decoding="async">
                <img src="assets/images/brands/mikrotik.webp" alt="" width="245" height="90" decoding="async">
                <img src="assets/images/brands/tplink.webp" alt="" width="185" height="90" decoding="async">
                <img src="assets/images/brands/ubiquiti.webp" alt="" width="243" height="90" decoding="async">
                <img src="assets/images/brands/dlink.webp" alt="" width="382" height="90" decoding="async">
                <img src="assets/images/brands/netgear.webp" alt="" width="605" height="90" decoding="async">
            </div>
        </div>
    </div>
    <p class="brand-band-note">Trademarks belong to their respective owners.</p>
</section>

<!-- 7. Testimonials (shown only when $reviews has real reviews) -->
<?php if ($reviews): ?>
<section class="home-section home-section-alt" aria-labelledby="reviews-title">
    <div class="container">
        <div class="home-heading"><h2 id="reviews-title">What our customers say</h2></div>
        <div class="home-reviews">
<?php foreach ($reviews as $r): ?>
            <figure class="review-card" data-reveal>
                <div class="review-stars" aria-label="<?php echo (int) $r['stars']; ?> out of 5 stars"><?php echo str_repeat('★', (int) $r['stars']) . str_repeat('☆', 5 - (int) $r['stars']); ?></div>
                <blockquote><?php echo htmlspecialchars($r['quote']); ?></blockquote>
                <figcaption><?php echo htmlspecialchars($r['name']); ?></figcaption>
            </figure>
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
