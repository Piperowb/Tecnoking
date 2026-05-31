<!-- ====== HERO PORTAFOLIO ====== -->
<section class="tk-page-hero">
    <div class="tk-page-hero-overlay"></div>
    <div class="container position-relative z-2 text-center py-5">
        <div class="tk-hero-badge mb-3" data-aos="fade-down">
            <i class="bi bi-briefcase-fill me-2"></i>Nuestro trabajo
        </div>
        <h1 class="tk-page-hero-title" data-aos="fade-up" data-aos-delay="100">
            Portafolio de <span class="tk-gold-text">Proyectos</span>
        </h1>
        <p class="tk-page-hero-sub" data-aos="fade-up" data-aos-delay="200">
            Una muestra de lo que podemos hacer por ti y tu empresa
        </p>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
            <ol class="breadcrumb tk-breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Inicio</a></li>
                <li class="breadcrumb-item active">Portafolio</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ====== STATS ====== -->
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

<!-- ====== PROYECTOS ====== -->
<section class="py-5">
    <div class="container">

        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">Casos de éxito</span>
            <h2 class="tk-section-title">Trabajos <span class="tk-gold-text">Realizados</span></h2>
            <p class="tk-section-subtitle">Filtra por tipo de proyecto para encontrar lo que más te interesa</p>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>

        <!-- Filtros -->
        <div class="tk-filter-bar d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($categories as $cat): ?>
            <button class="tk-filter-btn <?= $cat['id'] === 'todos' ? 'active' : '' ?>"
                    data-filter="<?= $cat['id'] ?>">
                <i class="bi <?= $cat['icon'] ?> me-1"></i>
                <?= htmlspecialchars($cat['label']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Grid de proyectos -->
        <div class="row g-4" id="portfolioGrid">
            <?php foreach ($projects as $i => $project): ?>
            <div class="col-md-6 col-lg-4 tk-portfolio-item"
                 data-category="<?= $project['category'] ?>"
                 data-aos="fade-up"
                 data-aos-delay="<?= ($i % 3) * 80 ?>">
                <div class="tk-portfolio-card <?= $project['featured'] ? 'featured' : '' ?>">

                    <?php if ($project['featured']): ?>
                    <div class="tk-portfolio-featured-badge">
                        <i class="bi bi-star-fill me-1"></i>Destacado
                    </div>
                    <?php endif; ?>

                    <!-- Ícono / Imagen del proyecto -->
                    <div class="tk-portfolio-icon-wrap">
                        <div class="tk-portfolio-icon">
                            <i class="bi <?= $project['icon'] ?>"></i>
                        </div>
                    </div>

                    <!-- Badge de categoría -->
                    <div class="tk-portfolio-badge tk-badge-<?= $project['badge_color'] ?>">
                        <?= htmlspecialchars($project['badge']) ?>
                    </div>

                    <!-- Contenido -->
                    <div class="tk-portfolio-body">
                        <h3 class="tk-portfolio-title"><?= htmlspecialchars($project['title']) ?></h3>
                        <p class="tk-portfolio-subtitle">
                            <i class="bi bi-geo-alt-fill me-1 text-gold"></i>
                            <?= htmlspecialchars($project['subtitle']) ?>
                        </p>
                        <p class="tk-portfolio-desc"><?= htmlspecialchars($project['desc']) ?></p>

                        <!-- Tags tecnológicos -->
                        <div class="tk-portfolio-tags">
                            <?php foreach ($project['tags'] as $tag): ?>
                            <span class="tk-tag"><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Footer de la card -->
                    <div class="tk-portfolio-footer">
                        <a href="https://wa.me/57<?= SITE_PHONE ?>?text=Hola%2C%20vi%20el%20proyecto%20<?= urlencode($project['title']) ?>%20y%20me%20interesa%20algo%20similar"
                           target="_blank" class="tk-service-btn">
                            Quiero algo similar <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Mensaje sin resultados -->
        <div class="text-center py-5 d-none" id="noResults">
            <i class="bi bi-folder-x text-gold" style="font-size: 3rem;"></i>
            <p class="mt-3" style="color: var(--tk-text-secondary);">No hay proyectos en esta categoría aún.</p>
        </div>

    </div>
</section>

<!-- ====== TECNOLOGÍAS QUE USAMOS ====== -->
<section class="py-5 tk-section-tech">
    <div class="container">
        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">Stack tecnológico</span>
            <h2 class="tk-section-title">Tecnologías que <span class="tk-gold-text">dominamos</span></h2>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php
                $techsLanguages = [
                    ['icon' => 'bi-filetype-html', 'name' => 'HTML5'],
                    ['icon' => 'bi-filetype-css',  'name' => 'CSS3'],
                    ['icon' => 'bi-filetype-js',   'name' => 'JavaScript'],
                    ['icon' => 'bi-filetype-php',  'name' => 'PHP'],
                    ['icon' => 'bi-code-slash',    'name' => 'Python'],
                    ['icon' => 'bi-database-fill', 'name' => 'MySQL'],
                    ['icon' => 'bi-git',           'name' => 'Git'],
                ];

                $techsFrameworks = [
                    ['icon' => 'bi-bootstrap',      'name' => 'Bootstrap'],
                    ['icon' => 'bi-code-square',    'name' => 'jQuery'],
                    ['icon' => 'bi-laptop',         'name' => 'Laravel'],
                    ['icon' => 'bi-cloud-arrow-up', 'name' => 'API REST'],
                    ['icon' => 'bi-cloud',          'name' => 'Consumo de APIs'],
                    ['icon' => 'bi-microsoft',      'name' => 'SharePoint'],
                    ['icon' => 'bi-cloud-fill',     'name' => 'Microsoft 365'],
                    ['icon' => 'bi-terminal-fill',  'name' => 'CLI / Bash'],
                ];
                ?>
                <div class="row g-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="col-md-6">
                        <div class="tk-section-card py-4 px-4 mb-4">
                            <h4 class="tk-section-title mb-3 tk-on-dark-title" style="font-size:1.2rem;">Lenguajes</h4>
                            <div class="tk-tech-grid">
                                <?php foreach ($techsLanguages as $tech): ?>
                                <div class="tk-tech-item">
                                    <i class="bi <?= $tech['icon'] ?>"></i>
                                    <span><?= $tech['name'] ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="tk-section-card py-4 px-4 mb-4">
                            <h4 class="tk-section-title mb-3 tk-on-dark-title" style="font-size:1.2rem;">Frameworks, APIs y Servicios</h4>
                            <div class="tk-tech-grid">
                                <?php foreach ($techsFrameworks as $tech): ?>
                                <div class="tk-tech-item">
                                    <i class="bi <?= $tech['icon'] ?>"></i>
                                    <span><?= $tech['name'] ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== CTA ====== -->
<section class="tk-cta-section">
    <div class="tk-cta-overlay"></div>
    <div class="container position-relative z-2 text-center" data-aos="zoom-in">
        <h2 class="tk-cta-title">¿Tienes un proyecto en mente?</h2>
        <p class="tk-cta-sub">Cuéntanos tu idea y construyamos juntos la solución</p>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="https://wa.me/57<?= SITE_PHONE ?>?text=Hola%2C%20quiero%20hablar%20sobre%20un%20proyecto" target="_blank" class="btn tk-btn-gold btn-lg">
                <i class="bi bi-whatsapp me-2"></i>Hablar sobre mi proyecto
            </a>
            <a href="<?= SITE_URL ?>/servicios" class="btn tk-btn-outline-light btn-lg">
                <i class="bi bi-grid-fill me-2"></i>Ver Servicios
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btns     = document.querySelectorAll('.tk-filter-btn');
    const items    = document.querySelectorAll('.tk-portfolio-item');
    const noResult = document.getElementById('noResults');

    btns.forEach(btn => {
        btn.addEventListener('click', function () {
            btns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            let visible  = 0;

            items.forEach(item => {
                if (filter === 'todos' || item.dataset.category === filter) {
                    item.style.display = '';
                    setTimeout(() => { item.style.opacity = '1'; item.style.transform = 'translateY(0)'; }, 10);
                    visible++;
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(10px)';
                    setTimeout(() => { item.style.display = 'none'; }, 300);
                }
            });

            setTimeout(() => {
                noResult.classList.toggle('d-none', visible > 0);
            }, 350);
        });
    });
});
</script>