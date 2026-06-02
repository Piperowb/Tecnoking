<!-- ====== HERO NOSOTROS ====== -->
<section class="tk-page-hero">
    <div class="tk-page-hero-overlay"></div>
    <div class="container position-relative z-2 text-center py-5">
        <div class="tk-hero-badge mb-3" data-aos="fade-down">
            <i class="bi bi-people-fill me-2"></i>Quiénes somos
        </div>
        <h1 class="tk-page-hero-title" data-aos="fade-up" data-aos-delay="100">
            El equipo <span class="tk-gold-text">TecnoKing</span>
        </h1>
        <p class="tk-page-hero-sub" data-aos="fade-up" data-aos-delay="200">
            Personas apasionadas por la tecnología, comprometidas con tu satisfacción
        </p>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
            <ol class="breadcrumb tk-breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/">Inicio</a></li>
                <li class="breadcrumb-item active">Nosotros</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ====== MISIÓN Y VISIÓN ====== -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-12" data-aos="fade-right">
                <span class="tk-section-badge d-block mb-3">Nuestra razón de ser</span>
                <h2 class="tk-section-title mb-4">
                    Tecnología al alcance <span class="tk-gold-text">de todos</span>
                </h2>
                <p class="mb-3" style="color: var(--tk-text-secondary); line-height: 1.8;">
                    <strong class="text-gold">TecnoKing</strong> nació con la convicción de que la tecnología no debe ser un obstáculo,
                    sino una herramienta poderosa al servicio de las personas y las empresas.
                    Ofrecemos soluciones reales, honestas y a precios justos.
                </p>
                <p style="color: var(--tk-text-secondary); line-height: 1.8;">
                    Desde Cali, atendemos a clientes particulares y empresas con el mismo nivel
                    de compromiso y profesionalismo, sin importar el tamaño del proyecto.
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-12 col-md-6">
                        <div class="tk-mision-card">
                            <i class="bi bi-bullseye text-gold mb-2 d-block fs-4"></i>
                            <h5 style="font-family: var(--tk-font-title); color: var(--tk-dark);">Misión</h5>
                            <p class="small mb-0">
                                Brindar un buen servicio de soporte técnico y creación de páginas web especializado a empresas,
                                impulsando su innovación y crecimiento.
                            </p>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="tk-mision-card">
                            <i class="bi bi-eye-fill text-gold mb-2 d-block fs-4"></i>
                            <h5 style="font-family: var(--tk-font-title); color: var(--tk-dark);">Visión</h5>
                            <p class="small mb-0">
                                En el año 2027, ser una empresa referente y reconocida por la calidad de nuestro soporte y
                                desarrollo web, que garantiza la productividad y el crecimiento de nuestros clientes,
                                mientras generamos oportunidades de empleo.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ====== EQUIPO (GRID DE TARJETAS CON FOTO) ====== -->
<section class="py-5 tk-section-team">
    <div class="container">
        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">Las personas detrás</span>
            <h2 class="tk-section-title">Nuestro <span class="tk-gold-text">Equipo</span></h2>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>

        <div class="row g-4">
            <?php foreach ($team as $member): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="tk-team-card h-100">
                    
                    <!-- Imagen (foto) -->
                    <div class="tk-team-avatar-wrapper">
                        <?php 
                        // Construir nombre de archivo basado en el ID o en el nombre (puedes ajustarlo)
                        $imageName = '';
                        switch($member['id']) {
                            case 1: $imageName = 'perfil'; break;
                            case 2: $imageName = 'perfil'; break;
                            default: $imageName = 'default';
                        }
                        $imagePath = SITE_URL . '/public/images/team/' . $imageName . '.jpg';
                        ?>
                        <?php if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/public/images/team/' . $imageName . '.jpg')): ?>
                            <img src="<?= $imagePath ?>" 
                                 alt="<?= htmlspecialchars($member['name']) ?>" 
                                 class="tk-team-photo">
                        <?php else: ?>
                            <div class="tk-team-avatar-circle">
                                <span><?= htmlspecialchars($member['initials']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Información -->
                    <h3 class="tk-team-name"><?= htmlspecialchars($member['name']) ?></h3>
                    <p class="tk-team-role"><?= htmlspecialchars($member['role']) ?></p>
                    <p class="tk-team-bio"><?= htmlspecialchars($member['bio']) ?></p>

                    <!-- Contacto rápido -->
                    <div class="tk-team-contact">
                        <a href="mailto:<?= $member['email'] ?>" class="tk-contact-icon" title="Email">
                            <i class="bi bi-envelope-fill"></i>
                        </a>
                        <a href="https://wa.me/57<?= $member['phone'] ?>" target="_blank" class="tk-contact-icon" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <?php foreach ($member['socials'] as $social): ?>
                            <?php if ($social['icon'] !== 'bi-envelope-fill' && $social['icon'] !== 'bi-whatsapp'): ?>
                            <a href="<?= $social['url'] ?>" target="_blank" class="tk-contact-icon" title="<?= $social['label'] ?>">
                                <i class="bi <?= $social['icon'] ?>"></i>
                            </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== VALORES ====== -->
<section class="py-5 tk-section-values">
    <div class="container">
        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">Lo que nos mueve</span>
            <h2 class="tk-section-title">Nuestros <span class="tk-gold-text">Valores</span></h2>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>
        <div class="row g-4">
            <?php foreach ($values as $i => $value): ?>
            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                <div class="tk-value-card">
                    <div class="tk-value-icon">
                        <i class="bi <?= $value['icon'] ?>"></i>
                    </div>
                    <h4 class="tk-value-title"><?= htmlspecialchars($value['title']) ?></h4>
                    <p class="tk-value-desc"><?= htmlspecialchars($value['desc']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ====== TIMELINE ====== -->
<section class="py-5 tk-section-timeline">
    <div class="container">
        <div class="tk-section-header text-center mb-5" data-aos="fade-up">
            <span class="tk-section-badge">Nuestra historia</span>
            <h2 class="tk-section-title">El camino de <span class="tk-gold-text">TecnoKing</span></h2>
            <div class="tk-divider"><span></span><i class="bi bi-shield-fill"></i><span></span></div>
        </div>
        <div class="tk-timeline">
            <?php foreach ($timeline as $i => $item): ?>
            <div class="tk-timeline-item <?= $i % 2 === 0 ? 'left' : 'right' ?>"
                 data-aos="<?= $i % 2 === 0 ? 'fade-right' : 'fade-left' ?>"
                 data-aos-delay="<?= $i * 100 ?>">
                <div class="tk-timeline-dot">
                    <i class="bi <?= $item['icon'] ?>"></i>
                </div>
                <div class="tk-timeline-card">
                    <div class="tk-timeline-year"><?= $item['year'] ?></div>
                    <h4 class="tk-timeline-title"><?= htmlspecialchars($item['title']) ?></h4>
                    <p class="tk-timeline-desc"><?= htmlspecialchars($item['desc']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="tk-timeline-line"></div>
        </div>
    </div>
</section>

<!-- ====== CTA ====== -->
<section class="tk-cta-section">
    <div class="tk-cta-overlay"></div>
    <div class="container position-relative z-2 text-center" data-aos="zoom-in">
        <h2 class="tk-cta-title">¿Quieres trabajar con nosotros?</h2>
        <p class="tk-cta-sub">Estamos listos para atenderte y resolver cualquier desafío tecnológico</p>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="https://wa.me/57<?= SITE_PHONE ?>" target="_blank" class="btn tk-btn-whatsapp btn-lg">
                <i class="bi bi-whatsapp"></i> Contáctanos
            </a>
            <a href="<?= SITE_URL ?>/servicios" class="btn tk-btn-yellow btn-lg">
                <i class="bi bi-grid-fill me-2"></i>Ver Servicios
            </a>
        </div>
    </div>
</section>

<script>
// Animación de barras de habilidades
document.addEventListener('DOMContentLoaded', function () {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.querySelectorAll('.tk-skill-fill').forEach(bar => {
                bar.style.transition = 'width 1.2s cubic-bezier(.4,0,.2,1)';
                bar.style.width = bar.dataset.width;
            });
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.3 });

    document.querySelectorAll('.tk-skills-grid').forEach(el => observer.observe(el));
});
</script>