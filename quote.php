<?php $page_title = 'Request a Quote'; $noindex = true; $page_desc = 'Submit a repair quote request online.'; require 'includes/header.php'; ?>
<section class="page-hero"><div class="container"><h1>Request a Quote</h1><p>Tell us about your device and we'll get back to you</p></div></section>
<section class="section"><div class="container">
<form class="quote-form" id="quoteForm" enctype="multipart/form-data">
    <div class="form-grid">
        <div class="form-group"><label for="name">Full Name *</label><input type="text" id="name" name="name" required maxlength="100"></div>
        <div class="form-group"><label for="email">Email *</label><input type="email" id="email" name="email" required maxlength="255"></div>
        <div class="form-group"><label for="phone">Phone Number *</label><input type="tel" id="phone" name="phone" required maxlength="20"></div>
        <div class="form-group"><label for="device">Device Type *</label>
            <select id="device" name="device" required>
                <option value="">Select device type</option>
                <option value="Computer">Computer</option>
                <option value="Phone">Phone</option>
                <option value="TV">TV</option>
                <option value="Tablet">Tablet</option>
                <option value="Printer">Printer</option>
                <option value="Projector">Projector</option>
                <option value="Network Device">Network Device</option>
                <option value="Network Device">Camera Configuration</option>
            </select>
        </div>
    </div>
    <div class="form-group"><label for="description">Problem Description *</label><textarea id="description" name="description" rows="5" required maxlength="2000" placeholder="Describe the issue with your device..."></textarea></div>
    <div class="form-group"><label for="image">Upload Image (optional)</label><input type="file" id="image" name="image" accept="image/*,.pdf"></div>
    <button type="submit" class="btn btn-primary btn-lg btn-full">Submit Quote Request</button>
    <div id="formMessage" class="form-message"></div>
</form>
</div></section>
<?php require 'includes/footer.php'; ?>
