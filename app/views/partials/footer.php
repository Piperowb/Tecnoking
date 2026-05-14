<!-- FOOTER -->
<footer class="tk-footer">
    <div class="tk-footer-top">
        <div class="container">
            <div class="row g-4">

                <!-- Columna Logo -->
                <div class="col-lg-4 col-md-6">
                    <img src="<?= SITE_URL ?>/public/images/logo-tk-presentacion.png"
                         alt="TecnoKing" class="tk-footer-logo mb-3">
                    <p class="tk-footer-desc">
                        Servicio especializado en tecnología. Tu socio confiable para mantenimiento,
                        desarrollo y soporte técnico en Cali, Colombia.
                    </p>
                    <div class="tk-social-links mt-3">
                        <a href="https://instagram.com/<?= SITE_INSTAGRAM ?>" target="_blank"
                           class="tk-social-btn" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank"
                           class="tk-social-btn" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="mailto:<?= SITE_EMAIL ?>" class="tk-social-btn" title="Email">
                            <i class="bi bi-envelope-fill"></i>
                        </a>
                    </div>
                </div>

                <!-- Columna Servicios -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="tk-footer-title">Servicios</h5>
                    <ul class="tk-footer-list">
                        <li><a href="<?= SITE_URL ?>/servicios"><i class="bi bi-chevron-right"></i> Mantenimiento de Equipos</a></li>
                        <li><a href="<?= SITE_URL ?>/servicios"><i class="bi bi-chevron-right"></i> Formateo e Instalación</a></li>
                        <li><a href="<?= SITE_URL ?>/servicios"><i class="bi bi-chevron-right"></i> Desarrollo de Software</a></li>
                        <li><a href="<?= SITE_URL ?>/servicios"><i class="bi bi-chevron-right"></i> Soporte Técnico</a></li>
                        <li><a href="<?= SITE_URL ?>/servicios"><i class="bi bi-chevron-right"></i> Respaldo de Datos</a></li>
                    </ul>
                </div>

                <!-- Columna Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="tk-footer-title">Empresa</h5>
                    <ul class="tk-footer-list">
                        <li><a href="<?= SITE_URL ?>/"><i class="bi bi-chevron-right"></i> Inicio</a></li>
                        <li><a href="<?= SITE_URL ?>/nosotros"><i class="bi bi-chevron-right"></i> Nosotros</a></li>
                        <li><a href="<?= SITE_URL ?>/portafolio"><i class="bi bi-chevron-right"></i> Portafolio</a></li>
                        <li><a href="<?= SITE_URL ?>/contacto"><i class="bi bi-chevron-right"></i> Contacto</a></li>
                    </ul>
                </div>

                <!-- Columna Contacto -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="tk-footer-title">Contacto</h5>
                    <ul class="tk-footer-contact">
                        <li>
                            <i class="bi bi-whatsapp text-gold"></i>
                            <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank" rel="noopener noreferrer">
                                <?= SITE_PHONE ?>
                            </a>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill text-gold"></i>
                            <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill text-gold"></i>
                            <a href="mailto:<?= SITE_EMAIL_ALT ?>"><?= SITE_EMAIL_ALT ?></a>
                        </li>
                        <li>
                            <i class="bi bi-instagram text-gold"></i>
                            <a href="https://instagram.com/<?= SITE_INSTAGRAM ?>" target="_blank">@<?= SITE_INSTAGRAM ?></a>
                        </li>
                        <li>
                            <i class="bi bi-geo-alt-fill text-gold"></i>
                            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode(SITE_ADDRESS) ?>"
                               target="_blank" rel="noopener noreferrer">
                                <?= SITE_ADDRESS ?>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- Banda inferior -->
    <div class="tk-footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">
                        &copy; <?= date('Y') ?> <strong class="text-gold">TecnoKing</strong>. Todos los derechos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-muted small">
                        Diseñado con <i class="bi bi-heart-fill text-gold"></i> en Cali, Colombia
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
