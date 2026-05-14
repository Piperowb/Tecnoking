/**
 * TecnoKing - Main JS
 * jQuery 3.7 + Vanilla ES2022
 * Módulos: Navbar, ScrollReveal, Particles, Counters, Banda
 */

'use strict';

// ── Namespace global ──
const TK = {

    // ── INIT ──
    init() {
        this.navbar();
        this.scrollReveal();
        this.particles();
        this.counters();
        this.smoothScroll();
        console.log('%cTecnoKing ⚡ Loaded', 'color: #D3A648; font-weight: bold; font-size: 14px;');
    },

    // ── NAVBAR: scroll effect + active state ──
    navbar() {
        const $nav = $('#mainNav');

        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 50) {
                $nav.addClass('scrolled');
            } else {
                $nav.removeClass('scrolled');
            }
        });

        // Cerrar menú móvil al hacer clic en un link
        $('.tk-nav-link').on('click', function () {
            const $collapse = $('#navMenu');
            if ($collapse.hasClass('show')) {
                $collapse.collapse('hide');
            }
        });
    },

    // ── SCROLL REVEAL (IntersectionObserver nativo) ──
    scrollReveal() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.aosDelay || 0;
                    setTimeout(() => {
                        entry.target.classList.add('aos-animate');
                    }, parseInt(delay));
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -50px 0px'
        });

        document.querySelectorAll('[data-aos]').forEach(el => observer.observe(el));
    },

    // ── PARTICLES (partículas doradas en hero) ──
    particles() {
        const container = document.getElementById('particles');
        if (!container) return;

        const count = window.innerWidth > 768 ? 30 : 15;

        for (let i = 0; i < count; i++) {
            const p = document.createElement('div');
            p.className = 'tk-particle';

            // Propiedades aleatorias
            const size   = Math.random() * 3 + 1;
            const left   = Math.random() * 100;
            const delay  = Math.random() * 10;
            const duration = Math.random() * 8 + 6;

            p.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                left: ${left}%;
                bottom: -10px;
                animation-delay: ${delay}s;
                animation-duration: ${duration}s;
                opacity: ${Math.random() * 0.5 + 0.1};
            `;

            container.appendChild(p);
        }
    },

    // ── COUNTERS animados (stats section) ──
    counters() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;

                const el = entry.target;
                const rawText = el.textContent.trim();
                const numMatch = rawText.match(/[\d.]+/);
                if (!numMatch) return;

                const endVal  = parseFloat(numMatch[0]);
                const suffix  = rawText.replace(numMatch[0], '').trim();
                const prefix  = rawText.indexOf(numMatch[0]) > 0
                                ? rawText.slice(0, rawText.indexOf(numMatch[0]))
                                : '';
                const duration = 1800;
                const steps    = 60;
                const stepTime = duration / steps;
                let current    = 0;

                const timer = setInterval(() => {
                    current += endVal / steps;
                    if (current >= endVal) {
                        current = endVal;
                        clearInterval(timer);
                    }
                    el.textContent = prefix + (Number.isInteger(endVal)
                        ? Math.floor(current)
                        : current.toFixed(1)) + suffix;
                }, stepTime);

                observer.unobserve(el);
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('.tk-stat-number').forEach(el => observer.observe(el));
    },

    // ── SMOOTH SCROLL para anchors ──
    smoothScroll() {
        $('a[href^="#"]').on('click', function (e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 700, 'swing');
            }
        });
    }
};

// ── Esperar a que jQuery y el DOM estén listos ──
$(document).ready(() => TK.init());
