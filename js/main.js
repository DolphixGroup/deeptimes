// ===== Mobile Navigation =====
(function () {
    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks = document.getElementById('navLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            mobileToggle.classList.toggle('active');
        });
    }
})();

// Close mobile menu on link click
document.querySelectorAll('.nav-links a:not(.dropdown-toggle)').forEach(link => {
    link.addEventListener('click', () => {
        if (window.innerWidth <= 768 && navLinks) {
            navLinks.classList.remove('active');
        }
    });
});

// ===== Dropdown (mobile only) =====
document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
    toggle.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            e.preventDefault();
            toggle.parentElement.classList.toggle('active');
        }
    });
});

// ===== Navbar scroll =====
window.addEventListener('scroll', () => {
    if (navbar) {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    }
});

// ===== Hero Slider =====
const slides = document.querySelectorAll('.slide');
const dotsContainer = document.getElementById('sliderDots');
let currentSlide = 0;
let sliderInterval;

if (slides.length && dotsContainer) {

    slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.classList.add('slider-dot');
        if (i === 0) dot.classList.add('active');

        dot.addEventListener('click', () => goToSlide(i));
        dotsContainer.appendChild(dot);
    });

    // Slides 2+ carry their photo in data-bg so they don't slow the first screen.
    function loadSlideBg(slide) {
        if (slide && slide.dataset.bg) {
            slide.style.backgroundImage = `url('${slide.dataset.bg}')`;
            delete slide.dataset.bg;
        }
    }
    function loadAllSlideBgs() { slides.forEach(loadSlideBg); }
    if (document.readyState === 'complete') loadAllSlideBgs();
    else window.addEventListener('load', loadAllSlideBgs);

    function goToSlide(index) {
        loadSlideBg(slides[(index + slides.length) % slides.length]);
        slides[currentSlide].classList.remove('active');
        document.querySelectorAll('.slider-dot')[currentSlide]?.classList.remove('active');

        currentSlide = (index + slides.length) % slides.length;

        slides[currentSlide].classList.add('active');
        document.querySelectorAll('.slider-dot')[currentSlide]?.classList.add('active');
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    function startAutoSlide() {
        sliderInterval = setInterval(nextSlide, 5000);
    }

    // Arrows: move one slide and restart the timer so it doesn't jump right after a click
    function restartAutoSlide() {
        clearInterval(sliderInterval);
        startAutoSlide();
    }
    document.querySelector('.slider-prev')?.addEventListener('click', () => {
        goToSlide(currentSlide - 1);
        restartAutoSlide();
    });
    document.querySelector('.slider-next')?.addEventListener('click', () => {
        nextSlide();
        restartAutoSlide();
    });

    startAutoSlide();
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

// ===== Gallery =====
function changeImg(el) {
    const main = document.getElementById('mainImg');
    if (!main) return;

    main.src = el.src;

    document.querySelectorAll('.gallery-thumbs img').forEach(img =>
        img.classList.remove('active')
    );

    el.classList.add('active');
}

// ===== Smooth Scroll =====
document.querySelectorAll('a[href*="#"]').forEach(link => {
    link.addEventListener('click', function (e) {
        const id = this.getAttribute('href').split('#')[1];
        const target = document.getElementById(id);

        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// ===== Counter Animation =====
(function () {
    let counted = false;

    const bar = document.querySelector('.stats-bar');
    if (!bar) return;

    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && !counted) {
            counted = true;

            document.querySelectorAll('.stat-item span[data-count]').forEach(el => {
                const target = parseInt(el.dataset.count);
                const suffix = el.dataset.suffix || '';
                const duration = 1800;
                const start = performance.now();

                function update(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);

                    el.textContent = Math.floor(eased * target) + suffix;

                    if (progress < 1) requestAnimationFrame(update);
                }

                requestAnimationFrame(update);
            });

            observer.disconnect();
        }
    }, { threshold: 0.3 });

    observer.observe(bar);
})();

// ===== Form =====
const form = document.getElementById('quoteForm');

if (form) {
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const msg = document.getElementById('formMessage');
        const btn = form.querySelector('button[type="submit"]');

        btn.disabled = true;
        btn.textContent = 'Sending...';

        try {
            const res = await fetch('../send-quote.php', {
                method: 'POST',
                body: new FormData(form)
            });

            const data = await res.json();

            msg.textContent = data.message;
            msg.className = 'form-message ' + (data.success ? 'success' : 'error');

            if (data.success) form.reset();

        } catch (err) {
            console.error(err);
            msg.textContent = 'An error occurred.';
            msg.className = 'form-message error';
        }

        btn.disabled = false;
        btn.textContent = 'Submit Quote Request';
    });

}