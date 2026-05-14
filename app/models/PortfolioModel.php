<?php
/**
 * TecnoKing - PortfolioModel
 * Proyectos y trabajos realizados
 * (Datos hardcoded — migrará a BD en siguiente fase)
 */

class PortfolioModel
{
    /**
     * Todos los proyectos del portafolio
     */
    public static function getAll(): array
    {
        return [
            // ── DESARROLLO WEB ──
            [
                'id'          => 1,
                'category'    => 'web',
                'icon'        => 'bi-globe2',
                'badge'       => 'Desarrollo Web',
                'badge_color' => 'gold',
                'title'       => 'Sitio Web Corporativo',
                'subtitle'    => 'Empresa de servicios — Cali',
                'desc'        => 'Desarrollo de sitio web corporativo con diseño responsivo, sección de servicios, formulario de contacto y SEO básico. Stack: HTML5, CSS3, Bootstrap, JavaScript.',
                'tags'        => ['HTML5', 'CSS3', 'Bootstrap', 'JS'],
                'featured'    => true,
            ],
            [
                'id'          => 2,
                'category'    => 'web',
                'icon'        => 'bi-shop',
                'badge'       => 'Landing Page',
                'badge_color' => 'gold',
                'title'       => 'Landing Page Comercial',
                'subtitle'    => 'Emprendedor local — Cali',
                'desc'        => 'Página de aterrizaje optimizada para conversión, con integración de WhatsApp Business, galería de productos y sección de testimonios.',
                'tags'        => ['HTML5', 'CSS3', 'jQuery', 'WhatsApp API'],
                'featured'    => false,
            ],
            [
                'id'          => 3,
                'category'    => 'web',
                'icon'        => 'bi-layout-text-window-reverse',
                'badge'       => 'SharePoint 365',
                'badge_color' => 'blue',
                'title'       => 'Intranet Empresarial SharePoint',
                'subtitle'    => 'Empresa PYME — Valle del Cauca',
                'desc'        => 'Configuración y personalización de sitio SharePoint 365 para gestión documental interna, flujos de aprobación y comunicación de equipos.',
                'tags'        => ['SharePoint 365', 'Power Automate', 'Microsoft 365'],
                'featured'    => true,
            ],
            [
                'id'          => 4,
                'category'    => 'web',
                'icon'        => 'bi-file-earmark-code',
                'badge'       => 'Sistema Web',
                'badge_color' => 'gold',
                'title'       => 'Sistema de Registro MVC',
                'subtitle'    => 'Proyecto académico / pequeña empresa',
                'desc'        => 'Aplicación web con patrón MVC en PHP, gestión de usuarios, autenticación segura con sesiones y panel administrativo básico.',
                'tags'        => ['PHP', 'MVC', 'MySQL', 'Bootstrap'],
                'featured'    => false,
            ],

            // ── MANTENIMIENTO ──
            [
                'id'          => 5,
                'category'    => 'mantenimiento',
                'icon'        => 'bi-tools',
                'badge'       => 'Mantenimiento',
                'badge_color' => 'gray',
                'title'       => 'Mantenimiento Preventivo Masivo',
                'subtitle'    => 'Empresa de 15 equipos — Cali',
                'desc'        => 'Mantenimiento preventivo completo a 15 equipos de escritorio: limpieza interna, cambio de pasta térmica, actualización de drivers y diagnóstico de hardware.',
                'tags'        => ['Limpieza', 'Pasta Térmica', 'Diagnóstico', 'Hardware'],
                'featured'    => true,
            ],
            [
                'id'          => 6,
                'category'    => 'mantenimiento',
                'icon'        => 'bi-laptop',
                'badge'       => 'Reparación',
                'badge_color' => 'gray',
                'title'       => 'Recuperación de Laptop con Daño Físico',
                'subtitle'    => 'Cliente particular — Cali',
                'desc'        => 'Recuperación de datos, reemplazo de pantalla y reparación de tarjeta madre de laptop HP con daño por líquido. Equipo recuperado al 100%.',
                'tags'        => ['Reparación', 'Recuperación de datos', 'HP', 'Hardware'],
                'featured'    => false,
            ],

            // ── SOFTWARE / FORMATEO ──
            [
                'id'          => 7,
                'category'    => 'software',
                'icon'        => 'bi-hdd-fill',
                'badge'       => 'Formateo',
                'badge_color' => 'gray',
                'title'       => 'Optimización de Equipos para Empresa',
                'subtitle'    => 'Oficina contable — Cali',
                'desc'        => 'Formateo y reinstalación de Windows 11, configuración de Office 365, instalación de software contable y optimización de rendimiento en 8 equipos.',
                'tags'        => ['Windows 11', 'Office 365', 'Optimización', 'Software Contable'],
                'featured'    => false,
            ],
            [
                'id'          => 8,
                'category'    => 'software',
                'icon'        => 'bi-cloud-arrow-up-fill',
                'badge'       => 'Backup & Recuperación',
                'badge_color' => 'blue',
                'title'       => 'Recuperación de Datos Críticos',
                'subtitle'    => 'Cliente particular — Cali',
                'desc'        => 'Recuperación exitosa de más de 50GB de datos desde disco duro con sectores dañados. Backup en nube y configuración de respaldo automático.',
                'tags'        => ['Recuperación', 'Backup', 'Nube', 'Disco Duro'],
                'featured'    => true,
            ],

            // ── ASESORÍA ──
            [
                'id'          => 9,
                'category'    => 'asesoria',
                'icon'        => 'bi-lightbulb-fill',
                'badge'       => 'Asesoría',
                'badge_color' => 'gold',
                'title'       => 'Consultoría Tecnológica para PYME',
                'subtitle'    => 'Pequeña empresa — Valle del Cauca',
                'desc'        => 'Asesoría completa para digitalización de procesos: selección de equipos, implementación de herramientas colaborativas y capacitación del personal.',
                'tags'        => ['Consultoría', 'Digitalización', 'Microsoft 365', 'Capacitación'],
                'featured'    => false,
            ],
        ];
    }

    /**
     * Categorías del portafolio para filtros
     */
    public static function getCategories(): array
    {
        return [
            ['id' => 'todos',          'label' => 'Todos',          'icon' => 'bi-grid-fill'],
            ['id' => 'web',            'label' => 'Desarrollo Web',  'icon' => 'bi-code-slash'],
            ['id' => 'mantenimiento',  'label' => 'Mantenimiento',   'icon' => 'bi-tools'],
            ['id' => 'software',       'label' => 'Software',        'icon' => 'bi-hdd-fill'],
            ['id' => 'asesoria',       'label' => 'Asesoría',        'icon' => 'bi-lightbulb-fill'],
        ];
    }
}
