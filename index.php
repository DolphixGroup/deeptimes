<?php
// Only resume a session if one exists (set by the no-JavaScript form fallback), so normal
// visits stay cookie-free and cacheable.
if (isset($_COOKIE[session_name()])) session_start();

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
    <div class="container home-hero-grid">
        <div class="home-hero-text">
            <p class="home-eyebrow"><i class="fas fa-map-marker-alt"></i> Kigali, Rwanda</p>
            <h1>Fast, reliable repair for computers, phones, TVs, printers &amp; networks in Kigali</h1>
            <ul class="home-hero-points">
                <li><i class="fas fa-check"></i> Free quote before any repair</li>
                <li><i class="fas fa-check"></i> Updates while we fix your device</li>
                <li><i class="fas fa-check"></i> Warranty, depending on device &amp; service</li>
            </ul>
            <div class="home-hero-actions">
                <a href="#quote" class="btn btn-primary btn-lg"><i class="fas fa-file-alt"></i> Request a Free Quote</a>
                <a href="<?php echo WHATSAPP_LINK; ?>" class="btn btn-whatsapp btn-lg" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Chat on WhatsApp</a>
            </div>
        </div>
        <div class="home-hero-media">
            <!-- TODO: replace with a real photo of the shop or technicians -->
            <img src="assets/images/hero/lab.webp" alt="Technician repairing a circuit board in the Deeptimes Global lab" width="1920" height="590" fetchpriority="high">
        </div>
    </div>
</section>

<!-- 2. Key benefits -->
<section class="home-section home-benefits" aria-labelledby="benefits-title">
    <div class="container">
        <h2 id="benefits-title" class="visually-hidden">Why choose Deeptimes Global</h2>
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
        <div class="home-stat"><span class="home-stat-num" data-count="8">8</span><span class="home-stat-label">Repair services</span></div>
        <div class="home-stat"><span class="home-stat-num" data-count="6">6</span><span class="home-stat-label">Days a week open</span></div>
        <!-- TODO: add "Devices repaired" / "Happy customers" here once you have real numbers -->
    </div>
</section>

<!-- 6. Brands -->
<section class="home-section" aria-labelledby="brands-title">
    <div class="container">
        <div class="home-heading">
            <h2 id="brands-title">Brands we repair</h2>
            <p>We work on all major brands, including:</p>
        </div>
        <div class="home-brands">
            <img src="assets/images/brands/hp.webp" alt="HP" width="89" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/dell.webp" alt="Dell" width="90" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/lenovo.webp" alt="Lenovo" width="144" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/apple.webp" alt="Apple" width="139" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/samsung.webp" alt="Samsung" width="180" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/epson.webp" alt="Epson" width="258" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/canon.webp" alt="Canon" width="423" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/asus.webp" alt="Asus" width="127" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/cisco.webp" alt="Cisco" width="153" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/mikrotik.webp" alt="MikroTik" width="245" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/tplink.webp" alt="TP-Link" width="185" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/ubiquiti.webp" alt="Ubiquiti" width="243" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/dlink.webp" alt="D-Link" width="382" height="90" loading="lazy" decoding="async">
            <img src="assets/images/brands/netgear.webp" alt="Netgear" width="605" height="90" loading="lazy" decoding="async">
        </div>
        <p class="brands-note">Brand names and logos belong to their owners; we are not an authorised service partner.</p>
    </div>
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

<!-- 8. FAQ -->
<section class="home-section home-section-alt" aria-labelledby="faq-title">
    <div class="container home-faq-wrap">
        <div class="home-heading">
            <h2 id="faq-title">Frequently asked questions</h2>
        </div>
        <div class="home-faq">
            <details>
                <summary>Will I know the cost before the repair?</summary>
                <p>Yes. After diagnosis we give you a quote, and nothing is repaired until you approve it.</p>
            </details>
            <details>
                <summary>How long does a repair take?</summary>
                <p>It depends on the fault. We keep you informed throughout, and you can follow your device's repair with us.</p>
            </details>
            <details>
                <summary>What if I decide not to go ahead with the repair?</summary>
                <p>No problem: you simply collect your device.</p>
            </details>
            <details>
                <summary>What does the warranty cover?</summary>
                <p>Our repairs come with a warranty. What it covers, and for how long, depends on the device and the service. Ask us about the terms for your repair.</p>
            </details>
            <?php /* TODO: "Do you offer pickup/delivery?" — add once you've decided the answer. */ ?>
            <details>
                <summary>Which devices and brands do you repair?</summary>
                <p>Computers and laptops, phones, tablets, TVs, printers, projectors and network devices, plus CCTV installation, for all major brands.</p>
            </details>
            <details>
                <summary>What are your opening hours?</summary>
                <p><?php foreach (COMPANY_HOURS as [$day, $time]) echo $day . ': <span class="nowrap">' . $time . '</span><br>'; ?></p>
            </details>
        </div>
    </div>
</section>

<!-- 9. Quote form + contact details -->
<section class="home-section" id="quote" aria-labelledby="quote-title">
    <div class="container home-quote-grid">
        <div class="home-quote-form">
            <h2 id="quote-title">Request a free quote</h2>
            <p class="home-quote-intro">Tell us about your device. We reply within 24 hours.</p>
            <form action="send-quote.php" method="POST" class="quote-form">
                <?php include 'includes/form-feedback.php'; ?>
                <input type="hidden" name="return" value="home">
                <div class="hp-field" aria-hidden="true"><label for="q-website">Leave this empty</label><input type="text" id="q-website" name="website" tabindex="-1" autocomplete="off"></div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="q-name">Your name *</label>
                        <input type="text" id="q-name" name="name" required maxlength="100" autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="q-phone">Phone or WhatsApp number *</label>
                        <input type="tel" id="q-phone" name="phone" required maxlength="30" autocomplete="tel" placeholder="+250 7XX XXX XXX">
                    </div>
                </div>
                <div class="form-group">
                    <label for="q-device">Device type *</label>
                    <select id="q-device" name="device" required>
                        <option value="">Choose a device</option>
                        <option>Computer / Laptop</option>
                        <option>Phone</option>
                        <option>Tablet</option>
                        <option>TV</option>
                        <option>Printer</option>
                        <option>Projector</option>
                        <option>Network Device</option>
                        <option>CCTV / Camera</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="q-problem">What's the problem? *</label>
                    <textarea id="q-problem" name="problem" rows="4" required maxlength="5000" placeholder="e.g. My laptop won't turn on after a fall"></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-full"><i class="fas fa-paper-plane"></i> Send my request</button>
                <p class="form-message" role="status" aria-live="polite"></p>
            </form>
        </div>

        <aside class="home-contact" aria-label="Contact details">
            <ul class="home-contact-list">
                <li><i class="fas fa-map-marker-alt"></i><div><strong>Address</strong><?php echo COMPANY_STREET ? COMPANY_STREET . ', ' : ''; ?><?php echo COMPANY_ADDRESS; ?></div></li>
                <li><i class="fas fa-clock"></i><div><strong>Opening hours</strong><?php foreach (COMPANY_HOURS as [$day, $time]) echo $day . ': <span class="nowrap">' . $time . '</span><br>'; ?></div></li>
                <li><i class="fas fa-phone"></i><div><strong>Phone</strong><a href="tel:+<?php echo COMPANY_WHATSAPP; ?>"><?php echo COMPANY_PHONE; ?></a></div></li>
                <li><i class="fab fa-whatsapp"></i><div><strong>WhatsApp</strong><a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="noopener">Chat with us</a></div></li>
                <li><i class="fas fa-envelope"></i><div><strong>Email</strong><a href="mailto:<?php echo COMPANY_PUBLIC_EMAIL; ?>"><?php echo COMPANY_PUBLIC_EMAIL; ?></a></div></li>
            </ul>
            <div class="home-map">
                <iframe src="<?php echo COMPANY_MAP_EMBED; ?>" title="Map: Deeptimes Global in Kigali" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </aside>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
