/* ============================================================
   Menkorer Construction — Main JavaScript
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* ── Navbar scroll effect ─────────────────────────────── */
    var nav = document.getElementById('mainNav');
    function updateNav() {
        if (window.scrollY > 50) {
            nav && nav.classList.add('scrolled');
        } else {
            nav && nav.classList.remove('scrolled');
        }
    }
    window.addEventListener('scroll', updateNav, { passive: true });
    updateNav();

    /* ── Mobile nav toggle ────────────────────────────────── */
    var toggle = document.getElementById('navToggle');
    var links  = document.getElementById('navLinks');
    if (toggle && links) {
        toggle.addEventListener('click', function () {
            links.classList.toggle('open');
            var spans = toggle.querySelectorAll('span');
            if (links.classList.contains('open')) {
                spans[0].style.transform = 'rotate(45deg) translate(5px,5px)';
                spans[1].style.opacity   = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px,-5px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity   = '';
                spans[2].style.transform = '';
            }
        });
        // Close on link click
        links.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () { links.classList.remove('open'); });
        });
        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target)) links.classList.remove('open');
        });
    }

    /* ── Hero slider (unified image + text + CTA sync) ────── */
    var slides     = document.querySelectorAll('.hero-slide');
    var indicators = document.querySelectorAll('.hero-indicators button');
    var titleEl    = document.getElementById('heroTitle');
    var subtitleEl = document.getElementById('heroSubtitle');
    var btnsEl     = document.getElementById('heroBtns');
    var current    = 0;
    var sliderTimer;

    if (titleEl) titleEl.style.transition = 'opacity .35s ease';
    if (subtitleEl) subtitleEl.style.transition = 'opacity .4s ease';

    function updateHeroCopy(slideEl) {
        if (!slideEl) return;
        var t   = slideEl.getAttribute('data-title');
        var sub = slideEl.getAttribute('data-subtitle');
        var bt  = slideEl.getAttribute('data-btn-text');
        var bu  = slideEl.getAttribute('data-btn-url');
        if (titleEl && t !== null) {
            titleEl.style.opacity = '0';
            setTimeout(function () { titleEl.textContent = t; titleEl.style.opacity = '1'; }, 220);
        }
        if (subtitleEl && sub !== null) {
            subtitleEl.style.opacity = '0';
            setTimeout(function () { subtitleEl.textContent = sub; subtitleEl.style.opacity = '1'; }, 280);
        }
        if (btnsEl && bt) {
            var primaryBtn = btnsEl.querySelector('a:first-child');
            if (primaryBtn) {
                var span = primaryBtn.querySelector('span');
                if (span) span.textContent = bt;
                else primaryBtn.textContent = bt;
                if (bu) primaryBtn.href = bu;
            }
        }
    }

    function goToSlide(n) {
        slides[current].classList.remove('active');
        if (indicators[current]) indicators[current].classList.remove('active');
        current = (n + slides.length) % slides.length;
        slides[current].classList.add('active');
        if (indicators[current]) indicators[current].classList.add('active');
        updateHeroCopy(slides[current]);
    }

    function startSlider() {
        if (slides.length < 2) return;
        clearInterval(sliderTimer);
        sliderTimer = setInterval(function () { goToSlide(current + 1); }, 5500);
    }

    if (slides.length) {
        slides[0].classList.add('active');
        if (indicators[0]) indicators[0].classList.add('active');
        startSlider();
        indicators.forEach(function (btn, i) {
            btn.addEventListener('click', function () {
                clearInterval(sliderTimer);
                goToSlide(i);
                startSlider();
            });
        });
    }

    /* ── Counter animation ────────────────────────────────── */
    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-target'), 10);
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1800;
        var step = target / (duration / 16);
        var current = 0;
        var timer = setInterval(function () {
            current += step;
            if (current >= target) { current = target; clearInterval(timer); }
            el.textContent = Math.floor(current) + suffix;
        }, 16);
    }

    var countersStarted = false;
    function checkCounters() {
        if (countersStarted) return;
        var section = document.querySelector('.stats-bar');
        if (!section) return;
        var rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight - 80) {
            countersStarted = true;
            document.querySelectorAll('[data-target]').forEach(animateCounter);
        }
    }
    window.addEventListener('scroll', checkCounters, { passive: true });
    checkCounters();

    /* ── AOS-lite (scroll reveal) ─────────────────────────── */
    var aosEls = document.querySelectorAll('[data-aos]');
    function revealAos() {
        aosEls.forEach(function (el) {
            var rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight - 60) {
                el.classList.add('aos-animate');
            }
        });
    }
    window.addEventListener('scroll', revealAos, { passive: true });
    revealAos();

    /* ── Filter tabs (projects page) ─────────────────────── */
    var filterBtns  = document.querySelectorAll('.filter-tabs button');
    var filterItems = document.querySelectorAll('[data-filter]');
    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var val = this.getAttribute('data-filter');
            filterBtns.forEach(function (b) { b.classList.remove('active'); });
            this.classList.add('active');
            filterItems.forEach(function (item) {
                var cat = item.getAttribute('data-filter');
                if (val === 'all' || cat === val) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    /* ── Lightbox ─────────────────────────────────────────── */
    var lightbox        = document.getElementById('lightbox');
    var lightboxImg     = document.getElementById('lightboxImg');
    var lightboxClose   = document.getElementById('lightboxClose');
    var lightboxCaption = document.getElementById('lightboxCaption');

    function openLightbox(src, title, desc) {
        if (!lightboxImg || !src) return;
        lightboxImg.src = '';          // reset first so load fires
        lightboxImg.src = src;
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
        if (lightboxCaption) {
            lightboxCaption.textContent = '';
            if (title) {
                var strong = document.createElement('strong');
                strong.textContent = title;
                lightboxCaption.appendChild(strong);
            }
            if (desc) {
                lightboxCaption.appendChild(document.createTextNode(desc));
            }
        }
    }

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
        if (lightboxImg)     lightboxImg.src = '';
        if (lightboxCaption) lightboxCaption.innerHTML = '';
    }

    // Explicit data-lightbox elements
    document.querySelectorAll('[data-lightbox]').forEach(function (el) {
        el.style.cursor = 'zoom-in';
        el.addEventListener('click', function (e) {
            e.stopPropagation();
            openLightbox(
                this.getAttribute('data-lightbox') || this.getAttribute('src') || '',
                this.getAttribute('data-caption-title') || this.getAttribute('title') || '',
                this.getAttribute('data-caption-desc') || ''
            );
        });
    });

    // Photos in public content areas (skip team cards with modal trigger)
    document.querySelectorAll(
        '.gallery-item img, .gallery-item video, ' +
        '.cert-card img, ' +
        '.project-card .card-img, ' +
        '.testimonial-card .author img'
    ).forEach(function (el) {
        if (el.closest('[data-lightbox]')) return; // already handled
        var src = el.tagName === 'IMG' ? el.src : el.querySelector('source') && el.querySelector('source').src;
        if (!src) return;
        el.style.cursor = 'zoom-in';
        el.addEventListener('click', function (e) {
            e.stopPropagation();
            var title = el.getAttribute('alt') || (el.closest('[title]') ? el.closest('[title]').getAttribute('title') : '') || '';
            openLightbox(src, title, '');
        });
    });

    lightboxClose && lightboxClose.addEventListener('click', closeLightbox);
    lightbox && lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox || e.target === lightboxImg) closeLightbox();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLightbox();
    });

    /* ── Multi-upload preview (admin) ──────────────────────── */
    function setupMultiPreview(inputId, containerId) {
        var input = document.getElementById(inputId);
        var container = document.getElementById(containerId);
        if (!input || !container) return;
        input.addEventListener('change', function () {
            container.innerHTML = '';
            Array.from(this.files).forEach(function (file) {
                if (!file.type.startsWith('image/')) return;
                var reader = new FileReader();
                reader.onload = function (e) {
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.cssText = 'width:72px;height:52px;object-fit:cover;border-radius:3px;border:2px solid var(--gold,#F5A623);';
                    container.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    }
    setupMultiPreview('mediaFileInput', 'uploadPreviews');
    setupMultiPreview('slideImgInput',  'slidePreviews');

    /* ── Detail & Team popup modals ───────────────────────── */
    window.openDetailModal = function(id) {
        var modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    };
    window.closeDetailModal = function(id) {
        var modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('open');
        document.body.style.overflow = '';
    };
    window.openTeamModal = function(id) {
        var modal = document.getElementById('teamModal' + id);
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    };
    window.closeTeamModal = function(id) {
        var modal = document.getElementById('teamModal' + id);
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    };
    document.addEventListener('click', function(e) {
        if (e.target && e.target.id && e.target.id.indexOf('teamModal') === 0) {
            window.closeTeamModal(e.target.id.replace('teamModal', ''));
        }
    });
    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.detail-modal.open').forEach(function(m) {
                m.classList.remove('open');
            });
            document.querySelectorAll('[id^="teamModal"]').forEach(function(m) {
                m.style.display = 'none';
            });
            document.body.style.overflow = '';
        }
    });

    /* ── Scroll to top button ─────────────────────────────── */
    var scrollBtn = document.getElementById('scrollTop');
    window.addEventListener('scroll', function () {
        if (scrollBtn) {
            scrollBtn.classList.toggle('visible', window.scrollY > 400);
        }
    }, { passive: true });
    scrollBtn && scrollBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /* ── Contact form validation ──────────────────────────── */
    var contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            var msg = contactForm.querySelector('[name="message"]');
            if (msg && msg.value.trim().length < 10) {
                e.preventDefault();
                msg.classList.add('is-invalid');
                msg.focus();
            }
        });
    }

});
