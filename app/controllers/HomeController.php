<?php
/**
 * TecnoKing - HomeController
 * Controla las páginas principales del sitio
 */

class HomeController extends Controller
{
    public function index(): void
    {
        // Datos para la vista principal
        $data = [
            'pageTitle'    => 'TecnoKing - Servicio Especializado en Tecnología',
            'metaDesc'     => 'Expertos en mantenimiento de equipos, desarrollo de software, instalación y asesoría tecnológica en Cali, Colombia.',
            'activeMenu'   => 'inicio',
            'heroServices' => ServiceModel::getHeroServices(),
            'services'     => ServiceModel::getAll(),
            'stats'        => ServiceModel::getStats(),
        ];

        $this->render('home', $data);
    }

    public function servicios(): void
    {
        $data = [
            'pageTitle'  => 'Servicios - TecnoKing',
            'metaDesc'   => 'Conoce todos los servicios tecnológicos que ofrece TecnoKing: mantenimiento, formateo, desarrollo web, soporte técnico y más.',
            'activeMenu' => 'servicios',
            'services'   => ServiceModel::getAll(),
            'categories' => ServiceModel::getCategories(),
            'faqs'       => ServiceModel::getFaqs(),
            'stats'      => ServiceModel::getStats(),
        ];

        $this->render('servicios', $data);
    }

    public function nosotros(): void
    {
        $data = [
            'pageTitle'  => 'Nosotros - TecnoKing',
            'metaDesc'   => 'Conoce al equipo detrás de TecnoKing. Expertos en tecnología comprometidos con la calidad y satisfacción del cliente.',
            'activeMenu' => 'nosotros',
            'team'       => TeamModel::getAll(),
            'values'     => TeamModel::getValues(),
            'timeline'   => TeamModel::getTimeline(),
            'stats'      => ServiceModel::getStats(),
        ];

        $this->render('nosotros', $data);
    }

    public function contacto(): void
    {
        $data = [
            'pageTitle'  => 'Contacto - TecnoKing',
            'metaDesc'   => 'Contáctanos para solicitar cualquiera de nuestros servicios tecnológicos.',
            'activeMenu' => 'contacto',
        ];

        $this->render('contacto', $data);
    }

    public function portafolio(): void
    {
        $data = [
            'pageTitle'  => 'Portafolio - TecnoKing',
            'metaDesc'   => 'Proyectos y trabajos realizados por TecnoKing: páginas web, sistemas, mantenimientos y más.',
            'activeMenu' => 'portafolio',
            'projects'   => PortfolioModel::getAll(),
            'categories' => PortfolioModel::getCategories(),
            'stats'      => ServiceModel::getStats(),
        ];

        $this->render('portafolio', $data);
    }
}
