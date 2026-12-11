<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' . COMPANY_NAME : COMPANY_NAME . ' - Professional Repair Services in Kigali, Rwanda'; ?></title>
    <meta name="description" content="<?php echo isset($page_desc) ? $page_desc : 'Professional repair services for computers, phones, TVs, tablets, printers, projectors and network devices in Kigali, Rwanda.'; ?>">
    <meta name="keywords" content="repair services Rwanda, computer repair Kigali, phone repair, TV repair, tablet repair, printer repair, projector repair, network repair">
    <link rel="canonical" href="https://deeptimesglobal.com<?php echo $_SERVER['REQUEST_URI']; ?>">
    <!-- <link rel="icon" type="image/png" href="assets/images/log.png"> -->
     <link rel="icon" href="assets/images/dt_favicon_blue.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php if (!empty($preload_image)): ?><link rel="preload" as="image" href="<?php echo $preload_image; ?>" fetchpriority="high"><?php endif; ?>
    <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime(__DIR__ . '/../css/style.css'); ?>">
    <link rel="stylesheet" href="css/form-feedback.css?v=<?php echo @filemtime(__DIR__ . '/../css/form-feedback.css'); ?>">
    <script src="/js/main.js?v=<?php echo filemtime(__DIR__ . '/../js/main.js'); ?>" defer></script>
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo-link">
            <img src="assets/images/logo/logo.png" alt="Deeptimes Global" class="logo-img">
            <div class="logo-text">
                <!-- <span class="logo-name">Deeptimes <span class="logo-accent">Global</span></span> -->
                <span class="logo-tagline">Fast &amp; Reliable Computer Repair Services</span>
            </div>
        </a>
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
            <span class="hamburger"></span>
        </button>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li class="dropdown">
                <a href="services.php" class="dropdown-toggle">Services <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="service-computer.php"><i class="fas fa-laptop"></i> Computer Repair</a></li>
                    <li><a href="service-phone.php"><i class="fas fa-mobile-alt"></i> Phone Repair</a></li>
                    <li><a href="service-tv.php"><i class="fas fa-tv"></i> TV Repair</a></li>
                    <li><a href="service-tablet.php"><i class="fas fa-tablet-alt"></i> Tablet Repair</a></li>
                    <li><a href="service-printer.php"><i class="fas fa-print"></i> Printer Repair</a></li>
                    <li><a href="service-projector.php"><i class="fas fa-video"></i> Projector Repair</a></li>
                    <li><a href="service-network.php"><i class="fas fa-network-wired"></i> Network Device Repair</a></li>
                     <li><a href="service-camera.php"><i class="fas fa-network-wired"></i>Camera Configuration</a></li>
                </ul>
            </li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="contact.php#quote-form" class="btn btn-nav">Request a Quote</a></li>
        </ul>
    </div>
</nav>
