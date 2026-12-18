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

// A thumbnail row only helps with 2+ photos: hide it if photos fail to load and fewer remain.
document.querySelectorAll('.gallery-thumbs').forEach(row => {
    const tidy = () => {
        const ok = [...row.querySelectorAll('img')].filter(i => i.style.display !== 'none' && !(i.complete && i.naturalWidth === 0));
        row.hidden = ok.length < 2;
    };
    row.querySelectorAll('img').forEach(i => { i.addEventListener('error', tidy); i.addEventListener('load', tidy); });
    tidy();
});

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

// ===== Quote form checks: same rules as includes/quote-rules.php =====
const EMAIL_TYPOS = {
    'gmial.com': 'gmail.com', 'gmal.com': 'gmail.com', 'gmai.com': 'gmail.com', 'gamil.com': 'gmail.com',
    'gnail.com': 'gmail.com', 'gmaill.com': 'gmail.com', 'gmail.co': 'gmail.com', 'gmail.cm': 'gmail.com',
    'gmail.om': 'gmail.com', 'yaho.com': 'yahoo.com', 'yahooo.com': 'yahoo.com', 'yahoo.cm': 'yahoo.com',
    'hotmial.com': 'hotmail.com', 'hotmal.com': 'hotmail.com', 'hotmail.co': 'hotmail.com',
    'outlok.com': 'outlook.com', 'outloook.com': 'outlook.com', 'icloud.co': 'icloud.com'
};
const KEY_ROWS = ['qwertyuiop', 'asdfghjkl', 'zxcvbnm', 'azertyuiop', 'qsdfghjklm', 'wxcvbn'];

function hasKeyMash(text) {
    const t = text.toLowerCase();
    return KEY_ROWS.some(row => [row, [...row].reverse().join('')].some(r => {
        for (let i = 0; i + 5 <= r.length; i++) if (t.includes(r.slice(i, i + 5))) return true;
        return false;
    }));
}

const quoteChecks = {
    name(v) {
        v = v.trim();
        if (!/^\p{L}[\p{L}\p{M} .'\-]{1,99}$/u.test(v) || (v.match(/\p{L}/gu) || []).length < 2)
            return 'Please enter your name using letters (for example: Aline Uwase).';
        return '';
    },
    phone(v, form) {
        v = v.trim();
        const email = form.elements.email ? form.elements.email.value.trim() : '';
        if (!v) return email ? '' : 'Please give a phone number so we can reply.';
        const digits = (v.match(/\d/g) || []).length;
        if (!/^\+?[\d\s().\-]+$/.test(v) || digits < 9 || digits > 15)
            return 'Please check your phone number (for example: 0788 123 456 or +250 788 123 456).';
        return '';
    },
    email(v) {
        v = v.trim();
        if (!v) return '';
        if (!/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(v)) return 'Please check your email address (example: name@gmail.com).';
        const [user, domain] = [v.slice(0, v.lastIndexOf('@')), v.slice(v.lastIndexOf('@') + 1).toLowerCase()];
        if (/\.(con|cmo|ocm|comm)$/.test(domain)) return 'Please check the end of your email address: did you mean ".com"?';
        if (EMAIL_TYPOS[domain]) return 'Did you mean ' + user + '@' + EMAIL_TYPOS[domain] + '? Please check your email address.';
        return '';
    },
    problem(v) {
        const text = v.trim().replace(/\s+/g, ' ');
        const letters = text.replace(/[^\p{L}]/gu, '');
        const words = text.split(' ').filter(w => /\p{L}{2,}/u.test(w));
        if (text.length < 10 || words.length < 2)
            return 'Please describe the problem in a few words (for example: "Screen cracked after a fall").';
        if (/https?:\/\/|www\.|\.(com|net|org|ru|xyz|top)\//i.test(text))
            return 'Please describe the problem in words; links are not accepted.';
        const vowels = (letters.match(/[aeiouyàâéèêëîïôûü]/giu) || []).length;
        if (letters.length < 6 || /(.)\1{5,}/u.test(text.toLowerCase())
            || new Set(letters.toLowerCase()).size < 5 || hasKeyMash(text) || vowels < letters.length * 0.2)
            return 'This description does not look like real words. Please tell us what is wrong with the device.';
        return '';
    }
};

// Show each rule's message on its field (the browser's own bubble), and clear it as they type.
function checkQuoteForm(form) {
    let firstBad = null;
    for (const [field, check] of Object.entries(quoteChecks)) {
        const el = form.elements[field];
        if (!el) continue;
        el.setCustomValidity('');
        if (!el.checkValidity()) { firstBad = firstBad || el; continue; }   // empty required field etc.
        const problem = check(el.value, form);
        el.setCustomValidity(problem);
        if (problem && !firstBad) firstBad = el;
    }
    return firstBad;
}

document.querySelectorAll('form.quote-form, #quoteForm').forEach(form => {
    form.setAttribute('novalidate', '');          // we show the messages ourselves, field by field
    form.querySelectorAll('input, textarea, select').forEach(el => {
        el.addEventListener('input', () => el.setCustomValidity(''));
        el.addEventListener('blur', () => {
            const check = quoteChecks[el.name];
            if (check && el.value.trim()) el.setCustomValidity(check(el.value, form));
        });
    });
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const bad = checkQuoteForm(form);
        if (bad) { bad.reportValidity(); bad.focus(); return; }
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
