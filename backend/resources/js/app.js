document.addEventListener('DOMContentLoaded', () => {

    /* ============ MOBILE MENU ============ */
    const menuBtn = document.getElementById('menuBtn');
    const closeMenuBtn = document.getElementById('closeMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const body = document.body;

    function openMenu() {
        mobileMenu.classList.remove('translate-x-full');
        mobileOverlay.classList.remove('hidden');
        body.classList.add('overflow-hidden');
    }
    function closeMenu() {
        mobileMenu.classList.add('translate-x-full');
        mobileOverlay.classList.add('hidden');
        body.classList.remove('overflow-hidden');
    }
    menuBtn?.addEventListener('click', openMenu);
    closeMenuBtn?.addEventListener('click', closeMenu);
    mobileOverlay?.addEventListener('click', closeMenu);
    mobileMenu?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));


    /* ============ HEADER SCROLL STATE + PROGRESS BAR + BACK TO TOP ============ */
    const header = document.getElementById('siteHeader');
    const progressBar = document.getElementById('scrollProgress');
    const backToTop = document.getElementById('backToTop');

    function onScroll() {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
        if (progressBar) progressBar.style.width = pct + '%';

        if (header) header.classList.toggle('scrolled', scrollTop > 20);

        if (backToTop) {
            if (scrollTop > 500) {
                backToTop.classList.remove('opacity-0', 'pointer-events-none');
            } else {
                backToTop.classList.add('opacity-0', 'pointer-events-none');
            }
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));


    /* ============ ACTIVE NAV LINK ON SCROLL ============ */
    const navLinks = document.querySelectorAll('[data-nav]');
    const sections = Array.from(navLinks).map(link => link.hash && document.getElementById(link.hash.slice(1))).filter(Boolean);

    const navObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                navLinks.forEach(link => {
                    link.classList.toggle('active', link.hash === '#' + id);
                });
            }
        });
    }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });

    sections.forEach(sec => navObserver.observe(sec));


    /* ============ SCROLL REVEAL ============ */
    const revealEls = document.querySelectorAll('.reveal-up');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });
    revealEls.forEach(el => revealObserver.observe(el));


    /* ============ COUNTERS ============ */
    const counters = document.querySelectorAll('.counter');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = parseInt(el.dataset.target, 10) || 0;
            const suffix = el.dataset.suffix || '';
            const duration = 1400;
            const start = performance.now();
            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target);
                if (progress < 1) requestAnimationFrame(tick);
                else el.textContent = target + suffix;
            }
            requestAnimationFrame(tick);
            counterObserver.unobserve(el);
        });
    }, { threshold: 0.5 });
    counters.forEach(c => counterObserver.observe(c));


    /* ============ SKILL BARS ============ */
    const skillBars = document.querySelectorAll('.skill-bar');
    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                bar.style.width = bar.dataset.width + '%';
                skillObserver.unobserve(bar);
            }
        });
    }, { threshold: 0.4 });
    skillBars.forEach(b => skillObserver.observe(b));


    /* ============ PORTFOLIO FILTER ============ */
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;
            projectCards.forEach(card => {
                const match = filter === 'all' || card.dataset.category === filter;
                card.style.display = match ? '' : 'none';
            });
        });
    });


    /* ============ PROJECT DETAILS MODAL ============ */
    const projectData = JSON.parse(document.getElementById('projectData')?.textContent || '{}');

    const projectModal = document.getElementById('projectModal');
    const projectModalTitle = document.getElementById('projectModalTitle');
    const projectModalDesc = document.getElementById('projectModalDesc');
    const projectModalTags = document.getElementById('projectModalTags');
    const projectModalPreview = document.getElementById('projectModalPreview');
    const projectModalRole = document.getElementById('projectModalRole');
    const projectModalTime = document.getElementById('projectModalTime');
    const closeProjectModal = document.getElementById('closeProjectModal');

    document.querySelectorAll('.project-view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const data = projectData[btn.dataset.project];
            if (!data || !projectModal) return;

            projectModalTitle.textContent = data.title;
            projectModalDesc.textContent = data.desc;
            [[projectModalRole, data.role], [projectModalTime, data.time]].forEach(([el, text]) => {
                el.textContent = text || '';
                el.parentElement.classList.toggle('hidden', !text);
            });
            projectModalTags.replaceChildren(...data.tags.map(t => Object.assign(document.createElement('span'), { className: 'tag', textContent: t })));
            const visual = data.image
                ? Object.assign(document.createElement('img'), { src: data.image, alt: '', className: 'w-full h-full object-cover' })
                : Object.assign(document.createElement('i'), { className: data.icon });
            projectModalPreview.replaceChildren(visual);
            projectModalPreview.className = `project-preview !h-56 sm:!h-64 !rounded-none bg-gradient-to-br ${data.gradient}`;
            [['projectModalGithub', data.github], ['projectModalLive', data.live]].forEach(([id, url]) => {
                const a = document.getElementById(id);
                a.classList.toggle('hidden', !url);
                if (url) a.href = url;
            });

            projectModal.classList.remove('hidden');
            projectModal.classList.add('flex');
            body.classList.add('overflow-hidden');
        });
    });

    function closeProjModal() {
        projectModal?.classList.add('hidden');
        projectModal?.classList.remove('flex');
        body.classList.remove('overflow-hidden');
    }
    closeProjectModal?.addEventListener('click', closeProjModal);
    projectModal?.addEventListener('click', (e) => { if (e.target === projectModal) closeProjModal(); });
    projectModal?.querySelector('.modal-close-link')?.addEventListener('click', closeProjModal);


    /* ============ ESC KEY CLOSES ANY MODAL ============ */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeProjModal();
            closeMenu();
        }
    });


    /* ============ TESTIMONIAL CAROUSEL ============ */
    const track = document.getElementById('testimonialSlides');
    const slides = track ? Array.from(track.children) : [];
    const dotsWrap = document.getElementById('testimonialDots');
    const prevBtn = document.getElementById('testimonialPrev');
    const nextBtn = document.getElementById('testimonialNext');
    let current = 0;
    let autoTimer;

    if (track && slides.length) {
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goTo(i));
            dotsWrap.appendChild(dot);
        });

        function goTo(index) {
            current = (index + slides.length) % slides.length;
            track.style.transform = `translateX(-${current * 100}%)`;
            dotsWrap.querySelectorAll('button').forEach((d, i) => d.classList.toggle('active', i === current));
        }

        function startAuto() {
            clearInterval(autoTimer);
            autoTimer = setInterval(() => goTo(current + 1), 5500);
        }

        prevBtn?.addEventListener('click', () => { goTo(current - 1); startAuto(); });
        nextBtn?.addEventListener('click', () => { goTo(current + 1); startAuto(); });

        goTo(0);
        startAuto();
    }


    /* ============ CONTACT FORM VALIDATION ============ */
    const form = document.getElementById('contactForm');
    const formSuccess = document.getElementById('formSuccess');

    function setError(input, message) {
        const errorEl = form.querySelector(`[data-error-for="${input.id}"]`);
        if (errorEl) errorEl.textContent = message || '';
        input.classList.toggle('invalid', !!message);
    }

    function validateField(input) {
        if (input.validity.valueMissing) {
            setError(input, 'This field is required.');
            return false;
        }
        if (input.type === 'email' && input.validity.typeMismatch) {
            setError(input, 'Please enter a valid email address.');
            return false;
        }
        setError(input, '');
        return true;
    }

    form?.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
        input.addEventListener('input', () => { if (input.classList.contains('invalid')) validateField(input); });
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const inputs = form.querySelectorAll('.form-input');
        let valid = true;
        inputs.forEach(input => { if (!validateField(input)) valid = false; });

        if (!valid) {
            formSuccess?.classList.add('hidden');
            return;
        }

        // The static copy has no server, so it opens the visitor's own email app instead.
        if (form.dataset.mailto) {
            const v = name => form.elements[name].value;
            location.href = `mailto:${form.dataset.mailto}?subject=${encodeURIComponent(v('subject'))}&body=${encodeURIComponent(`${v('message')}\n\n${v('name')}`)}`;
            return;
        }

        send();
    });

    const formFailure = document.getElementById('formFailure');

    async function send() {
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        formSuccess.classList.add('hidden');
        formFailure.classList.add('hidden');

        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
            const result = await response.json().catch(() => ({}));

            if (response.ok) {
                formSuccess.querySelector('span').textContent = result.message;
                formSuccess.classList.remove('hidden');
                form.reset();
            } else if (response.status === 422) {
                Object.entries(result.errors).forEach(([name, messages]) => setError(form.elements[name], messages[0]));
            } else {
                throw new Error(response.status);
            }
        } catch {
            formFailure.classList.remove('hidden');
        } finally {
            button.disabled = false;
        }
    }

});
