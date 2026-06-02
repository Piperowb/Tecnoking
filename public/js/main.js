/**
 * TecnoKing - Main JS v3 (Con validación de filtros)
 */

'use strict';

const TK = {

    init() {
        this.navbar();
        this.scrollReveal();
        this.particles();
        this.counters();
        this.smoothScroll();
        this.initFilters();  // ← Agregar esta línea
        console.log('%cTecnoKing ⚡ Loaded', 'color: #FFE600; font-weight: bold; font-size: 14px;');
    },

    navbar() {
        const $nav = $('#mainNav');
        $(window).on('scroll', function () {
            $nav.toggleClass('scrolled', $(this).scrollTop() > 50);
        });
        $('.tk-nav-link').on('click', function () {
            $('#navMenu').collapse('hide');
        });
    },

    scrollReveal() {
        const elements = document.querySelectorAll('[data-aos]');
        if (!elements.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.aosDelay || 0;
                    setTimeout(() => {
                        requestAnimationFrame(() => {
                            entry.target.classList.add('aos-animate');
                        });
                    }, parseInt(delay));
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -30px 0px'
        });

        elements.forEach(el => observer.observe(el));
    },

    particles() {
        const container = document.getElementById('particles');
        if (!container) return;

        const count = window.innerWidth > 768 ? 35 : 18;
        const fragment = document.createDocumentFragment();

        for (let i = 0; i < count; i++) {
            const p = document.createElement('div');
            p.className = 'tk-particle';
            const size = Math.random() * 3 + 1.5;
            const left = Math.random() * 100;
            const delay = Math.random() * 12;
            const duration = Math.random() * 10 + 7;
            const opacity = Math.random() * 0.4 + 0.1;

            p.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                left: ${left}%;
                animation-delay: ${delay}s;
                animation-duration: ${duration}s;
                opacity: ${opacity};
            `;
            fragment.appendChild(p);
        }
        container.appendChild(fragment);
    },

    counters() {
        const counters = document.querySelectorAll('.tk-stat-number');
        if (!counters.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const rawText = el.textContent.trim();
                const numMatch = rawText.match(/[\d.]+/);
                if (!numMatch) return;

                const endVal = parseFloat(numMatch[0]);
                const suffix = rawText.replace(numMatch[0], '').trim();
                const prefix = rawText.indexOf(numMatch[0]) > 0 ? rawText.slice(0, rawText.indexOf(numMatch[0])) : '';
                const duration = 1600;
                const startTime = performance.now();
                const isInteger = Number.isInteger(endVal);

                function updateCounter(currentTime) {
                    const elapsed = currentTime - startTime;
                    let progress = Math.min(1, elapsed / duration);
                    let current = endVal * progress;
                    if (progress === 1) current = endVal;
                    el.textContent = prefix + (isInteger ? Math.floor(current) : current.toFixed(1)) + suffix;
                    if (progress < 1) requestAnimationFrame(updateCounter);
                }
                requestAnimationFrame(updateCounter);
                observer.unobserve(el);
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => observer.observe(counter));
    },

    smoothScroll() {
        $('a[href^="#"]').on('click', function (e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 90
                }, 800, 'swing');
            }
        });
    },

    // ✅ NUEVO MÉTODO: Filtros del portafolio (con validación)
    initFilters() {
        const filterBtns = document.querySelectorAll('.tk-filter-btn');
        const portfolioItems = document.querySelectorAll('.tk-portfolio-item');
        const noResults = document.getElementById('noResults');

        // Si no hay botones o items, salir silenciosamente (no hay error)
        if (!filterBtns.length || !portfolioItems.length) {
            return;
        }

        console.log('✅ Filtros inicializados:', filterBtns.length, 'botones,', portfolioItems.length, 'items');

        function filterProjects(category) {
            let visibleCount = 0;
            portfolioItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                if (category === 'todos' || itemCategory === category) {
                    item.style.display = '';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            if (noResults) {
                noResults.classList.toggle('d-none', visibleCount > 0);
            }
        }

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filterValue = this.getAttribute('data-filter');
                filterProjects(filterValue);
            });
        });

        // Inicializar con el filtro activo o 'todos'
        const activeBtn = document.querySelector('.tk-filter-btn.active');
        if (activeBtn) {
            filterProjects(activeBtn.getAttribute('data-filter'));
        } else {
            filterProjects('todos');
        }
    }
};

$(document).ready(() => TK.init());