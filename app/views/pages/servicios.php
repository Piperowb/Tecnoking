<!-- ====== HERO SERVICIOS ====== -->
<section class="tk-page-hero">
    <div class="tk-page-hero-overlay"></div>
    <div class="container position-relative z-2 text-center py-5">
        <div class="tk-hero-badge mb-3" data-aos="fade-down">
            <i class="bi bi-grid-fill me-2"></i>Lo que ofrecemos
        </div>
        <h1 class="tk-page-hero-title" data-aos="fade-up" data-aos-delay="100">
            Nuestros <span class="tk-gold-text">Servicios</span>
        </h1>
        <p class="tk-page-hero-sub" data-aos="fade-up" data-aos-delay="200">
            Soluciones tecnológicas completas para personas y empresas en Cali y el Valle del Cauca
        </p>
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
            <ol class="breadcrumb tk-breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Inicio</a></li>
                <li class="breadcrumb-item active">Servicios</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ====== STATS RÁPIDOS ====== -->
<section class="tk-stats-section">
    <div class="container">
        <div class="row g-0">
            <?php foreach ($stats as $i => $stat): ?>
            <div class="col-6 col-md-3">
                <div class="tk-stat-card" data-aos="flip-up" data-aos-delay="<?= $i * 100 ?>">
                    <div class="tk-stat-number"><?= htmlspecialchars($stat['number']) ?></div>
                    <div class="tk-stat-label"><?= htmlspecialchars($stat['label']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== FILTROS DE CATEGORÍA ====== -->
<section class="tk-services-section py-5">
    <div class="container">

        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">Catálogo completo</span>
            <h2 class="tk-section-title">¿Qué necesitas <span class="tk-gold-text">hoy?</span></h2>
            <p class="tk-section-subtitle">Filtra por categoría y encuentra exactamente lo que buscas</p>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>

        <!-- Botones de filtro -->
        <div class="tk-filter-bar d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($categories as $cat): ?>
            <button class="tk-filter-btn <?= $cat['id'] === 'todos' ? 'active' : '' ?>"
                    data-filter="<?= $cat['id'] ?>">
                <i class="bi <?= $cat['icon'] ?> me-1"></i>
                <?= htmlspecialchars($cat['label']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Grid de servicios -->
        <div class="row g-4" id="servicesGrid">
            <?php foreach ($services as $i => $service): ?>
            <div class="col-md-6 col-lg-4 tk-service-item"
                 data-category="<?= $service['category'] ?>"
                 data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                <div class="tk-service-card h-100">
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
                    <a href="https://wa.me/57<?= SITE_PHONE ?>?text=Hola%2C%20quiero%20solicitar%20el%20servicio%20de%20<?= urlencode($service['title']) ?>"
                       target="_blank" class="tk-service-btn mt-auto pt-3">
                        Solicitar ahora <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- ====== PROCESO DE TRABAJO ====== -->
<section class="tk-process-section py-5">
    <div class="container">
        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">¿Cómo trabajamos?</span>
            <h2 class="tk-section-title">Nuestro <span class="tk-gold-text">Proceso</span></h2>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $steps = [
                ['num'=>'01','icon'=>'bi-telephone-fill',    'title'=>'Contáctanos',     'desc'=>'Escríbenos por WhatsApp o correo. Cuéntanos tu problema o necesidad.'],
                ['num'=>'02','icon'=>'bi-search',            'title'=>'Diagnóstico',      'desc'=>'Evaluamos tu equipo o requerimiento y te presentamos la mejor solución.'],
                ['num'=>'03','icon'=>'bi-file-earmark-check','title'=>'Cotización',       'desc'=>'Te enviamos un presupuesto claro y transparente, sin costos ocultos.'],
                ['num'=>'04','icon'=>'bi-tools',             'title'=>'Ejecución',        'desc'=>'Realizamos el trabajo con la más alta calidad técnica en el tiempo acordado.'],
                ['num'=>'05','icon'=>'bi-patch-check-fill',  'title'=>'Entrega & Soporte','desc'=>'Entregamos el servicio terminado y hacemos seguimiento para asegurar tu satisfacción.'],
            ];
            ?>
            <?php foreach ($steps as $i => $step): ?>
            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="tk-process-card">
                    <div class="tk-process-num"><?= $step['num'] ?></div>
                    <div class="tk-process-icon"><i class="bi <?= $step['icon'] ?>"></i></div>
                    <h4 class="tk-process-title"><?= $step['title'] ?></h4>
                    <p class="tk-process-desc"><?= $step['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== FAQs ====== -->
<section class="tk-faq-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tk-section-header text-center mb-5" data-aos="fade-up">
                    <span class="tk-section-badge">Preguntas frecuentes</span>
                    <h2 class="tk-section-title">¿Tienes <span class="tk-gold-text">dudas?</span></h2>
                    <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
                </div>

                <div class="accordion tk-accordion" id="faqAccordion">
                    <?php foreach ($faqs as $i => $faq): ?>
                    <div class="accordion-item tk-accordion-item" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                        <h2 class="accordion-header">
                            <button class="accordion-button tk-accordion-btn <?= $i > 0 ? 'collapsed' : '' ?>"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq<?= $i ?>">
                                <i class="bi bi-question-circle-fill me-2 text-gold"></i>
                                <?= htmlspecialchars($faq['q']) ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body tk-accordion-body">
                                <?= htmlspecialchars($faq['a']) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== CTA ====== -->
<section class="tk-cta-section">
    <div class="tk-cta-overlay"></div>
    <div class="container position-relative z-2 text-center" data-aos="zoom-in">
        <h2 class="tk-cta-title">¿No encontraste lo que buscabas?</h2>
        <p class="tk-cta-sub">Contáctanos directamente — si hay solución tecnológica, TecnoKing te la da</p>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank" class="btn tk-btn-gold btn-lg">
                <i class="bi bi-whatsapp me-2"></i><?= SITE_PHONE ?>
            </a>
            <a href="mailto:<?= SITE_EMAIL ?>" class="btn tk-btn-outline-light btn-lg">
                <i class="bi bi-envelope-fill me-2"></i>Enviar Email
            </a>
        </div>
    </div>
</section>

<script>
// Filtro de servicios por categoría
document.addEventListener('DOMContentLoaded', function () {
    const btns  = document.querySelectorAll('.tk-filter-btn');
    const items = document.querySelectorAll('.tk-service-item');

    btns.forEach(btn => {
        btn.addEventListener('click', function () {
            btns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;

            items.forEach(item => {
                if (filter === 'todos' || item.dataset.category === filter) {
                    item.style.display = '';
                    setTimeout(() => { item.style.opacity = '1'; item.style.transform = 'translateY(0)'; }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(10px)';
                    setTimeout(() => { item.style.display = 'none'; }, 300);
                }
            });
        });
    });
});
</script>