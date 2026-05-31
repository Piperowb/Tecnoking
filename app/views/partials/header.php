<!-- HEADER / NAVBAR CON BOOTSTRAP 5.3 -->
<header id="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark tk-navbar fixed-top" id="mainNav">
        <div class="container px-3 px-lg-4">

            <!-- Logo TK con recuadro amarillo + texto TECNOKING blanco -->
            <a class="navbar-brand tk-brand d-flex align-items-center gap-2 gap-lg-3 p-0 m-0" 
               href="<?= SITE_URL ?>/">
                <div class="tk-logo-box">
                    <span class="tk-logo-text">TK</span>
                </div>
                <span class="tk-brand-text">TECNOKING</span>
            </a>

            <!-- Toggler móvil -->
            <button class="navbar-toggler tk-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navMenu"
                    aria-controls="navMenu" aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon tk-toggler-icon"></span>
            </button>

            <!-- Menú -->
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto gap-2 gap-lg-3 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'inicio' ? 'active' : '' ?>" 
                           href="<?= SITE_URL ?>/">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'servicios' ? 'active' : '' ?>" 
                           href="<?= SITE_URL ?>/servicios">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'portafolio' ? 'active' : '' ?>" 
                           href="<?= SITE_URL ?>/portafolio">Portafolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tk-nav-link <?= ($activeMenu ?? '') === 'nosotros' ? 'active' : '' ?>" 
                           href="<?= SITE_URL ?>/nosotros">Nosotros</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn tk-btn-yellow" href="<?= SITE_URL ?>/contacto">
                            <i class="bi bi-telephone-fill me-1"></i> Contáctanos
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
</header>