// Deeptimes Global — site script (loaded once, deferred, from includes/header.php)

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// ===== Mobile navigation =====
const navbar = document.getElementById('navbar');
const navLinks = document.getElementById('navLinks');
const mobileToggle = document.getElementById('mobileToggle');

if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', () => {
        const open = navLinks.classList.toggle('active');
        mobileToggle.classList.toggle('active', open);
        mobileToggle.setAttribute('aria-expanded', open);
    });

    // Close the mobile menu after choosing a link
    navLinks.querySelectorAll('a:not(.dropdown-toggle)').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                navLinks.classList.remove('active');
                mobileToggle.classList.remove('active');
                mobileToggle.setAttribute('aria-expanded', 'false');
            }
        });
    });
}

// ===== Services dropdown (tap to open on mobile) =====
document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
    toggle.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            e.preventDefault();
            toggle.parentElement.classList.toggle('active');
        }
    });
});

// ===== Navbar turns dark after scrolling =====
if (navbar) {
    const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 50);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// ===== Footer "View More" services =====
function toggleFooterServices(btn) {
    const list = btn.previousElementSibling;
    if (!list) return;
    const expanded = list.classList.toggle('expanded');
    btn.setAttribute('aria-expanded', expanded);
    btn.innerHTML = expanded
        ? 'View Less <i class="fas fa-chevron-up"></i>'
        : 'View More <i class="fas fa-chevron-down"></i>';
}

// ===== Service page gallery =====
function changeImg(el) {
    const main = document.getElementById('mainImg');
    if (!main) return;
    main.src = el.src;
    document.querySelectorAll('.gallery-thumbs img').forEach(img => img.classList.remove('active'));
    el.classList.add('active');
}

// ===== Scroll-in animation for [data-reveal] (CSS hides them only when motion is OK) =====
(function () {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;
    if (reduceMotion || !('IntersectionObserver' in window)) {
        items.forEach(el => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                io.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -40px 0px' });
    items.forEach(el => io.observe(el));
})();

// ===== Count-up on numbers. The real number is already in the HTML;
//       this only animates up to it when it scrolls into view. =====
(function () {
    const nums = document.querySelectorAll('[data-count]');
    if (!nums.length || reduceMotion || !('IntersectionObserver' in window)) return;

    const io = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            io.unobserve(entry.target);
            const el = entry.target;
            const target = parseInt(el.dataset.count, 10);
            const suffix = el.dataset.suffix || '';
            const start = performance.now();
            const duration = 1200;
            (function step(now) {
                const p = Math.min((now - start) / duration, 1);
                el.textContent = Math.round((1 - Math.pow(1 - p, 3)) * target) + suffix;
                if (p < 1) requestAnimationFrame(step);
            })(start);
        });
    }, { threshold: 0.5 });
    nums.forEach(el => io.observe(el));
})();

// ===== Quote forms (contact page, old quote page): send without leaving the page =====
const PHOTO_MAX_BYTES = 5 * 1024 * 1024;   // same limit as send-quote.php
const PHOTO_MAX_SIDE = 1600;               // px; plenty for a repair quote

// Shrink a phone photo before upload (a 4 MB photo becomes about 300 KB), so it never
// hits the server's upload limit. Returns the original file if the browser can't read it
// (for example HEIC outside Safari) or if it is already small.
async function shrinkPhoto(file) {
    if (!file || !file.type.startsWith('image/') || file.type === 'image/gif') return file;
    if (file.size < 600 * 1024) return file;
    try {
        const img = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const scale = Math.min(1, PHOTO_MAX_SIDE / Math.max(img.width, img.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(img.width * scale);
        canvas.height = Math.round(img.height * scale);
        canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
        const blob = await new Promise(r => canvas.toBlob(r, 'image/jpeg', 0.82));
        return blob && blob.size < file.size ? new File([blob], 'device-photo.jpg', { type: 'image/jpeg' }) : file;
    } catch (err) {
        return file;
    }
}

document.querySelectorAll('form.quote-form, #quoteForm').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = form.querySelector('.form-message');
        const btn = form.querySelector('button[type="submit"]');
        const label = btn.innerHTML;
        const show = (ok, text) => {
            if (!msg) return;
            msg.textContent = text;
            msg.className = 'form-message ' + (ok ? 'success' : 'error');
        };

        if (msg) { msg.textContent = ''; msg.className = 'form-message'; }
        const body = new FormData(form);
        const fileInput = form.querySelector('input[type="file"]');
        const file = fileInput && fileInput.files[0];

        if (file && !file.type.startsWith('image/')) {
            show(false, 'Please choose a photo (JPG, PNG, WebP, GIF or HEIC).');
            return;
        }

        btn.disabled = true;
        btn.textContent = file ? 'Preparing photo…' : 'Sending…';

        if (file) {
            const photo = await shrinkPhoto(file);
            if (photo.size > PHOTO_MAX_BYTES) {
                show(false, 'The photo is too large. Please choose a smaller photo, or send the request without it and share the photo on WhatsApp.');
                btn.disabled = false;
                btn.innerHTML = label;
                return;
            }
            body.set(fileInput.name, photo, photo.name);
            btn.textContent = 'Sending…';
        }

        let data;
        try {
            const res = await fetch('send-quote.php', {
                method: 'POST',
                body,
                headers: { 'Accept': 'application/json' }
            });
            data = await res.json();
        } catch (err) {
            data = { success: false, message: 'Sorry, your request could not be sent. Please call or WhatsApp us instead.' };
        }

        show(data.success, data.message);
        if (data.success) form.reset();
        btn.disabled = false;
        btn.innerHTML = label;
    });
});
