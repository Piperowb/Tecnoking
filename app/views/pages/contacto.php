<!-- ====== HERO CONTACTO ====== -->
<section class="tk-page-hero">
    <div class="tk-page-hero-overlay"></div>
    <div class="container position-relative z-2 text-center py-5">
        <div class="tk-hero-badge mb-3" data-aos="fade-down">
            <i class="bi bi-telephone-fill me-2"></i>Contáctanos
        </div>
        <h1 class="tk-page-hero-title" data-aos="fade-up" data-aos-delay="100">
            Estamos listos para <span class="tk-gold-text">ayudarte</span>
        </h1>
        <p class="tk-page-hero-sub" data-aos="fade-up" data-aos-delay="200">
            Escríbenos por WhatsApp, correo o llámanos para recibir atención personalizada.
        </p>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
            <ol class="breadcrumb tk-breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Inicio</a></li>
                <li class="breadcrumb-item active">Contacto</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ====== CONTACTO ====== -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tk-section-header text-center mb-5" data-aos="fade-up">
                    <span class="tk-section-badge">Habla con nosotros</span>
                    <h2 class="tk-section-title">Contáctanos de la forma que <span class="tk-gold-text">prefieras</span></h2>
                    <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
                </div>

                <div class="row g-4">
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="tk-contact-card">
                            <div class="tk-contact-card-header">
                                <div class="tk-contact-card-icon text-gold">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div>
                                    <h4>WhatsApp</h4>
                                    <p>Escríbenos directamente y recibe respuesta rápida.</p>
                                </div>
                            </div>
                            <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank" class="tk-service-btn mt-3">
                                <?= SITE_PHONE ?>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="tk-contact-card">
                            <div class="tk-contact-card-header">
                                <div class="tk-contact-card-icon text-gold">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div>
                                    <h4>Correos</h4>
                                    <p>Contáctanos en cualquiera de estos correos según tu necesidad.</p>
                                </div>
                            </div>
                            <a href="mailto:<?= SITE_EMAIL ?>" class="tk-service-btn mt-3">
                                <?= SITE_EMAIL ?>
                            </a>
                            <p class="mt-2" style="color: var(--tk-text-secondary); font-size: .93rem;">
                                <a href="mailto:<?= SITE_EMAIL_ALT ?>" class="text-gold"><?= SITE_EMAIL_ALT ?></a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="tk-contact-card">
                            <div class="tk-contact-card-header">
                                <div class="tk-contact-card-icon text-gold">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <h4>Ubicación</h4>
                                    <p>Visítanos o escríbenos desde esta dirección:</p>
                                </div>
                            </div>
                            <p class="mt-2" style="color: var(--tk-text-secondary); font-size: .93rem;">
                                <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode(SITE_ADDRESS) ?>"
                                   target="_blank" rel="noopener noreferrer">
                                    <?= SITE_ADDRESS ?>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="tk-contact-cta text-center mt-5" data-aos="zoom-in" data-aos-delay="400">
                    <h3>¿Listo para empezar?</h3>
                    <p>Cuéntanos tu necesidad y te responderemos en breve.</p>
                    <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank" class="btn tk-btn-gold btn-lg mt-3">
                        <i class="bi bi-whatsapp me-2"></i>Contactar por WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>