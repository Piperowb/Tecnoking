<!-- ====== HERO SECTION ====== -->
<section class="tk-hero" id="hero">
    <div class="tk-hero-overlay"></div>
    <div class="tk-hero-particles" id="particles"></div>

    <div class="container position-relative z-2">
        <div class="row align-items-center min-vh-100 py-5">

            <!-- Texto Hero -->
            <div class="col-lg-7 col-xl-6 tk-hero-text">
                <div class="tk-hero-badge mb-3" data-aos="fade-right">
                    <i class="bi bi-shield-fill-check me-2"></i>
                    Servicio Especializado en Tecnología
                </div>

                <h1 class="tk-hero-title" data-aos="fade-up" data-aos-delay="100">
                    Tu equipo en las
                    <span class="tk-gold-text tk-glitch" data-text="mejores manos">mejores manos</span>
                </h1>

                <p class="tk-hero-subtitle" data-aos="fade-up" data-aos-delay="200">
                    Mantenimiento profesional, desarrollo de software y soporte técnico
                    con la garantía y calidad que mereces.
                </p>

                <!-- Hero services pills -->
                <div class="tk-hero-pills mb-4" data-aos="fade-up" data-aos-delay="300">
                    <?php foreach ($heroServices as $svc): ?>
                    <span class="tk-pill">
                        <i class="bi <?= $svc['icon'] ?> me-1"></i>
                        <?= htmlspecialchars($svc['label']) ?>
                    </span>
                    <?php endforeach; ?>
                </div>

                <div class="tk-hero-cta d-flex flex-wrap gap-3" data-aos="fade-up" data-aos-delay="400">
                    <a href="<?= SITE_URL ?>/servicios" class="btn tk-btn-gold btn-lg">
                        <i class="bi bi-grid-fill me-2"></i>Ver Servicios
                    </a>
                    <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank"
                       class="btn tk-btn-outline btn-lg">
                        <i class="bi bi-whatsapp me-2"></i>WhatsApp
                    </a>
                </div>
            </div>

            <!-- Logo animado -->
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex justify-content-center"
                 data-aos="zoom-in" data-aos-delay="300">
                <div class="tk-hero-logo-wrap">
                    <div class="tk-hero-glow"></div>
                    <img src="<?= SITE_URL ?>/public/images/logo-tk-presentacion.png"
                         alt="TecnoKing"
                         class="tk-hero-logo img-fluid">
                </div>
            </div>

        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="tk-scroll-indicator">
        <div class="tk-scroll-mouse">
            <div class="tk-scroll-wheel"></div>
        </div>
        <span>Scroll</span>
    </div>
</section>

<!-- ====== STATS SECTION ====== -->
<section class="tk-stats-section">
    <div class="container">
        <div class="row g-0">
            <?php foreach ($stats as $index => $stat): ?>
            <div class="col-6 col-md-3">
                <div class="tk-stat-card" data-aos="flip-up" data-aos-delay="<?= $index * 100 ?>">
                    <div class="tk-stat-number"><?= htmlspecialchars($stat['number']) ?></div>
                    <div class="tk-stat-label"><?= htmlspecialchars($stat['label']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== SERVICIOS SECTION ====== -->
<section class="tk-services-section py-5" id="servicios">
    <div class="container">

        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">Lo que hacemos</span>
            <h2 class="tk-section-title">Nuestros <span class="tk-gold-text">Servicios</span></h2>
            <p class="tk-section-subtitle">
                Soluciones tecnológicas completas para personas y empresas
            </p>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>

        <div class="row g-4">
            <?php foreach ($services as $index => $service): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 100 ?>">
                <div class="tk-service-card">
                    <div class="tk-service-icon">
                        <i class="bi <?= $service['icon'] ?>"></i>
                    </div>
                    <h3 class="tk-service-title"><?= htmlspecialchars($service['title']) ?></h3>
                    <p class="tk-service-desc"><?= htmlspecialchars($service['description']) ?></p>
                    <ul class="tk-service-items">
                        <?php foreach ($service['items'] as $item): ?>
                        <li><i class="bi bi-check2-circle text-gold me-2"></i><?= htmlspecialchars($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank"
                       class="tk-service-btn mt-3">
                        Solicitar <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ====== CTA SECTION ====== -->
<section class="tk-cta-section">
    <div class="tk-cta-overlay"></div>
    <div class="container position-relative z-2 text-center" data-aos="zoom-in">
        <h2 class="tk-cta-title">¿Listo para solucionar tu problema?</h2>
        <p class="tk-cta-sub">Contactanos ahora y recibe atención personalizada</p>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank"
               class="btn tk-btn-gold btn-lg">
                <i class="bi bi-whatsapp me-2"></i><?= SITE_PHONE ?>
            </a>
            <a href="mailto:<?= SITE_EMAIL ?>" class="btn tk-btn-outline btn-lg">
                <i class="bi bi-envelope-fill me-2"></i>Enviar Email
            </a>
        </div>
    </div>
</section>
