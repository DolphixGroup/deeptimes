# Deeptimes Global — Website

## Folder Structure
```
├── assets/
│   └── images/
│       ├── logo.png
│       ├── about.jpg
│       ├── placeholder.jpg
│       ├── hero/          ← Hero slider images
│       │   ├── slide-computer.jpg
│       │   ├── slide-phone.jpg
│       │   ├── slide-printer.jpg
│       │   └── slide-network.jpg
│       └── services/      ← Service gallery images (1.jpg to 4.jpg)
│           ├── computer/
│           ├── phone/
│           ├── tv/
│           ├── tablet/
│           ├── printer/
│           ├── projector/
│           └── network/
├── css/
│   └── style.css
├── js/
│   └── main.js
├── includes/
│   ├── header.php
│   └── footer.php
├── config.php            ← Company & SMTP settings
├── index.php
├── about.php
├── services.php
├── contact.php           ← Contact info + Quote form + Map
├── send-quote.php
├── service-*.php         ← Individual service pages
└── .htaccess
```

## Setup Instructions

1. Upload all files to `public_html/` on your Namecheap hosting
2. Edit `config.php` with your company details and SMTP credentials
3. Add hero images to `assets/images/hero/` (recommended: 1920x1080px)
4. Add service images to `assets/images/services/[slug]/` (1.jpg to 4.jpg)
5. Add `placeholder.jpg` to `assets/images/` as fallback

## Adding a New Service
1. Create `service-newname.php` following existing service page template
2. Add link to `includes/header.php` dropdown menu
3. Add link to `includes/footer.php`
4. Create `assets/images/services/newname/` folder with images

## Email Configuration
Update `config.php` with your Gmail App Password or SMTP details.
For Gmail: Enable 2FA, then generate an App Password at https://myaccount.google.com/apppasswords
