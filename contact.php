<?php
session_start();
// After an error without JavaScript, put back what the visitor typed.
$old = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);
$v = fn($k) => htmlspecialchars($old[$k] ?? '', ENT_QUOTES, 'UTF-8');
?>
<?php $page_title = 'Contact Us & Request a Free Quote'; $page_desc = 'Call, WhatsApp or send us your device problem for a free repair quote. Deeptimes Global, Kigali, Rwanda. Open Monday to Saturday.'; require 'includes/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch or request a repair quote</p>
    </div>
</section>

<!-- Contact Info + Quote Form -->
<section class="section">
    <div class="container contact-layout">
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p class="contact-intro">Have a question or need a repair? Reach out to us through any of the channels below, or fill out the quote form.</p>
            
            <div class="contact-cards">
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <h3>Phone</h3>
                        <p><a href="tel:<?php echo COMPANY_PHONE; ?>"><?php echo COMPANY_PHONE; ?></a></p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h3>Email</h3>
                        <p><a href="mailto:<?php echo COMPANY_PUBLIC_EMAIL; ?>"><?php echo COMPANY_PUBLIC_EMAIL; ?></a></p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h3>Address</h3>
                        <p><?php echo COMPANY_ADDRESS; ?></p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-card-icon"><i class="fab fa-whatsapp"></i></div>
                    <div>
                        <h3>WhatsApp</h3>
                        <p><a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="noopener">Chat with us</a></p>
                    </div>
                </div>
            </div>
          <div class="office-hours">
    <h3>Office Hours</h3>

    <div class="hours-list">
<?php foreach (COMPANY_HOURS as [$day, $time]): ?>
        <div class="hours-row">
            <span><?php echo $day; ?></span>
            <span class="time<?php if ($time === 'Closed') echo ' closed'; ?>"><?php echo $time; ?></span>
        </div>
<?php endforeach; ?>
    </div>
</div>

        </div>

        <div class="quote-form-wrapper" id="quote-form">
            <h2>Request a Quote</h2>
            <p>Fill out the form and we'll respond within 24 hours.</p>
            <form action="send-quote.php" method="POST" enctype="multipart/form-data" class="quote-form" id="quoteForm">
                <?php include 'includes/form-feedback.php'; ?>
                <div class="hp-field" aria-hidden="true"><label for="website">Leave this empty</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required maxlength="100" autocomplete="name" placeholder="Your full name" value="<?php echo $v('name'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email <span class="label-note">(optional, for a confirmation)</span></label>
                        <input type="email" id="email" name="email" maxlength="255" autocomplete="email" placeholder="your@email.com" value="<?php echo $v('email'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone or WhatsApp number *</label>
                        <input type="tel" id="phone" name="phone" required maxlength="30" autocomplete="tel" pattern="[+]?[0-9 \(\)\-]{7,}" title="Enter a phone number with at least 7 digits, e.g. +250 788 123 456" placeholder="+250 7XX XXX XXX" value="<?php echo $v('phone'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="device">Device Type *</label>
                        <select id="device" name="device" required>
                            <option value="">Select device type</option>
                            <option value="Computer"<?php if (($old['device'] ?? '') === 'Computer') echo ' selected'; ?>>Computer</option>
                            <option value="Phone"<?php if (($old['device'] ?? '') === 'Phone') echo ' selected'; ?>>Phone</option>
                            <option value="TV"<?php if (($old['device'] ?? '') === 'TV') echo ' selected'; ?>>TV</option>
                            <option value="Tablet"<?php if (($old['device'] ?? '') === 'Tablet') echo ' selected'; ?>>Tablet</option>
                            <option value="Printer"<?php if (($old['device'] ?? '') === 'Printer') echo ' selected'; ?>>Printer</option>
                            <option value="Projector"<?php if (($old['device'] ?? '') === 'Projector') echo ' selected'; ?>>Projector</option>
                            <option value="Network Device"<?php if (($old['device'] ?? '') === 'Network Device') echo ' selected'; ?>>Network Device</option>
                            <option value="CCTV / Camera"<?php if (($old['device'] ?? '') === 'CCTV / Camera') echo ' selected'; ?>>CCTV / Camera</option>
                            <option value="Other"<?php if (($old['device'] ?? '') === 'Other') echo ' selected'; ?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="problem">Problem Description *</label>
                    <textarea id="problem" name="problem" rows="5" required maxlength="5000" placeholder="Describe the issue with your device..."><?php echo $v('problem'); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="image">Photo of the device <span class="label-note">(optional)</span></label>
                    <input type="file" id="image" name="image" accept="image/*" class="file-input" aria-describedby="image-hint">
                    <p class="field-hint" id="image-hint">A photo helps us quote faster. Large photos are shrunk automatically.</p>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-full">
                    <i class="fas fa-paper-plane"></i> Send Quote Request
                </button>
                <div class="form-message" id="formMessage" role="status" aria-live="polite"></div>
            </form>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section-alt faq-section" aria-labelledby="faq-title">
    <div class="container">
        <h2 id="faq-title" class="section-title">Frequently asked questions</h2>
        <div class="faq-list">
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

<!-- Google Map -->
<section class="map-section">
    <div class="container">
        <h2 class="section-title">Find Us</h2>
        <p class="section-sub">Visit our repair center in Kigali, Rwanda</p>
    </div>
    <div class="map-container">
        <iframe src="<?php echo COMPANY_MAP_EMBED; ?>" width="100%" height="450" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
