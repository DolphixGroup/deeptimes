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

// ===== Quote forms (home, contact, quote page): send without leaving the page =====
document.querySelectorAll('form.quote-form, #quoteForm').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = form.querySelector('.form-message');
        const btn = form.querySelector('button[type="submit"]');
        const label = btn.innerHTML;

        btn.disabled = true;
        btn.textContent = 'Sending…';
        if (msg) { msg.textContent = ''; msg.className = 'form-message'; }

        let data;
        try {
            const res = await fetch('send-quote.php', {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json' }
            });
            data = await res.json();
        } catch (err) {
            data = { success: false, message: 'Sorry, something went wrong. Please call or WhatsApp us instead.' };
        }

        if (msg) {
            msg.textContent = data.message;
            msg.className = 'form-message ' + (data.success ? 'success' : 'error');
        }
        if (data.success) form.reset();
        btn.disabled = false;
        btn.innerHTML = label;
    });
});
