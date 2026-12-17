<?php
define('COMPANY_NAME', 'Deeptimes Global');
// Inbox that receives quote requests from the website form
define('COMPANY_EMAIL', 'deeptimeglobalsu@gmail.com');
// Address shown to customers on the site and in emails (forwards to COMPANY_EMAIL)
define('COMPANY_PUBLIC_EMAIL', 'info@deeptimesglobal.com');
define('COMPANY_PHONE', '+250 783309626');
define('COMPANY_WHATSAPP', '250783309626');
define('COMPANY_ADDRESS', 'Kigali, Rwanda');
define('SITE_URL', 'https://deeptimesglobal.com');
// TODO: add the street address when ready, e.g. 'KN 4 Ave, Kigali' (shown on the home page)
define('COMPANY_STREET', '');
define('COMPANY_HOURS', [
    ['Monday – Saturday', '9:00 AM – 6:00 PM'],
    ["Umuganda day", '2:00 PM – 6:00 PM'],
    ['Sunday', 'Closed'],
]);
// Prefilled WhatsApp message for the "Chat on WhatsApp" buttons
define('WHATSAPP_MESSAGE', "Hello Deeptimes Global, I'd like a quote for a repair.");
define('WHATSAPP_LINK', 'https://wa.me/' . COMPANY_WHATSAPP . '?text=' . rawurlencode(WHATSAPP_MESSAGE));
define('GA_MEASUREMENT_ID', 'G-JGPLJZHL5Q'); // Google Analytics (same tag as the live site)

// Social profiles (footer icons and Google business data)
define('SOCIAL_FACEBOOK', 'https://www.facebook.com/share/18iHjy5hTK/');
define('SOCIAL_INSTAGRAM', 'https://www.instagram.com/deeptimesglobal');
define('SOCIAL_X', 'https://x.com/deeptimesglobal');
define('SOCIAL_TIKTOK', 'https://www.tiktok.com/@deeptimesglobal1');
define('COMPANY_MAP_EMBED', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.5274792498894!2d30.0589375!3d-1.9416875000000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19dca5553b1b6015%3A0x3519c486a2ae432!2sDEEPTIMES%20GLOBAL!5e0!3m2!1sen!2srw!4v1775139834236!5m2!1sen!2srw');

// SMTP Settings
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'deeptimeglobalsu@gmail.com');
define('SMTP_PASS', 'ovkb yqbn lhda mezj');
define('SMTP_FROM', 'deeptimeglobalsu@gmail.com');
define('SMTP_FROM_NAME', 'Deeptimes Global');
?>
