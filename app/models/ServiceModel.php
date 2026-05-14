<?php
/**
 * TecnoKing - ServiceModel
 * Modelo de datos para los servicios de la empresa
 * (En producción esto conectaría a una BD via PDO)
 */

class ServiceModel
{
    /**
     * Retorna los servicios destacados para el hero
     */
    public static function getHeroServices(): array
    {
        return [
            ['icon' => 'bi-laptop', 'label' => 'Mantenimiento'],
            ['icon' => 'bi-code-slash', 'label' => 'Desarrollo Web'],
            ['icon' => 'bi-gear', 'label' => 'Formateo'],
            ['icon' => 'bi-shield-check', 'label' => 'Soporte Técnico'],
        ];
    }

    /**
     * Retorna todos los servicios con detalle
     */
    public static function getAll(): array
    {
        return [
            [
                'id'          => 1,
                'icon'        => 'bi-tools',
                'category'    => 'hardware',
                'title'       => 'Mantenimiento de Equipos',
                'description' => 'Limpieza profunda, cambio de pasta térmica, diagnóstico y reparación de hardware para laptops y PCs.',
                'items'       => ['Limpieza interna', 'Cambio de pasta térmica', 'Reparación de hardware', 'Diagnóstico completo'],
            ],
            [
                'id'          => 2,
                'icon'        => 'bi-hdd',
                'category'    => 'software',
                'title'       => 'Formateo e Instalación',
                'description' => 'Formateo profesional, instalación de sistemas operativos y configuración de programas esenciales.',
                'items'       => ['Windows 10/11', 'Instalación de programas', 'Drivers actualizados', 'Respaldo de datos'],
            ],
            [
                'id'          => 3,
                'icon'        => 'bi-code-slash',
                'category'    => 'software',
                'title'       => 'Desarrollo de Software',
                'description' => 'Creación de páginas web, aplicaciones a medida y soluciones en SharePoint 365.',
                'items'       => ['Páginas web', 'SharePoint 365', 'Aplicaciones a medida', 'APIs REST'],
            ],
            [
                'id'          => 4,
                'icon'        => 'bi-headset',
                'category'    => 'soporte',
                'title'       => 'Soporte Técnico',
                'description' => 'Solución rápida de problemas técnicos, soporte remoto y asesoría personalizada.',
                'items'       => ['Soporte remoto', 'Solución de problemas', 'Asesoría tecnológica', 'Optimización de PC'],
            ],
            [
                'id'          => 5,
                'icon'        => 'bi-cloud-arrow-up',
                'category'    => 'soporte',
                'title'       => 'Respaldo y Recuperación',
                'description' => 'Backup seguro de tu información y recuperación de datos en discos dañados o formateados.',
                'items'       => ['Backup en la nube', 'Recuperación de datos', 'Migración de información', 'Discos externos'],
            ],
            [
                'id'          => 6,
                'icon'        => 'bi-cart-check',
                'category'    => 'asesoria',
                'title'       => 'Asesoría en Compras',
                'description' => 'Te ayudamos a elegir el equipo ideal según tu presupuesto y necesidades tecnológicas.',
                'items'       => ['Selección de equipos', 'Mejor precio-calidad', 'Configuración inicial', 'Garantía de acompañamiento'],
            ],
        ];
    }

    /**
     * Categorías de servicios (para filtro en vista)
     */
    public static function getCategories(): array
    {
        return [
            ['id' => 'todos',       'label' => 'Todos',           'icon' => 'bi-grid-fill'],
            ['id' => 'hardware',    'label' => 'Hardware',        'icon' => 'bi-cpu-fill'],
            ['id' => 'software',    'label' => 'Software',        'icon' => 'bi-code-slash'],
            ['id' => 'soporte',     'label' => 'Soporte',         'icon' => 'bi-headset'],
            ['id' => 'asesoria',    'label' => 'Asesoría',        'icon' => 'bi-lightbulb-fill'],
        ];
    }

    /**
     * Preguntas frecuentes
     */
    public static function getFaqs(): array
    {
        return [
            [
                'q' => '¿Cuánto tiempo tarda un mantenimiento de PC?',
                'a' => 'Un mantenimiento preventivo completo (limpieza + pasta térmica) tarda entre 1 y 2 horas. Si hay reparación de hardware, el tiempo varía según el diagnóstico.',
            ],
            [
                'q' => '¿Hacen servicio a domicilio?',
                'a' => 'Sí, ofrecemos servicio a domicilio en Cali y municipios aledaños. Contáctanos para coordinar la visita técnica.',
            ],
            [
                'q' => '¿Qué pasa con mis datos cuando formatean mi equipo?',
                'a' => 'Siempre realizamos un respaldo de tus datos antes de cualquier formateo. Tu información está segura con nosotros.',
            ],
            [
                'q' => '¿Trabajan con laptops de todas las marcas?',
                'a' => 'Sí, trabajamos con todas las marcas: HP, Dell, Lenovo, Asus, Acer, Apple, Samsung y más.',
            ],
            [
                'q' => '¿Cuánto cuesta desarrollar una página web?',
                'a' => 'El precio varía según el tipo de proyecto. Contáctanos para recibir una cotización personalizada sin compromiso.',
            ],
            [
                'q' => '¿Ofrecen soporte remoto?',
                'a' => 'Sí, brindamos soporte remoto mediante herramientas seguras. Ideal para solucionar problemas de software rápidamente.',
            ],
        ];
    }

    /**
     * Estadísticas de la empresa
     */
    public static function getStats(): array
    {
        return [
            ['number' => '500+', 'label' => 'Clientes Atendidos'],
            ['number' => '3+',   'label' => 'Años de Experiencia'],
            ['number' => '98%',  'label' => 'Satisfacción'],
            ['number' => '24/7', 'label' => 'Soporte'],
        ];
    }
}
