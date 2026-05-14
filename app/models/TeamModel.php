<?php
/**
 * TecnoKing - TeamModel
 * Modelo de datos del equipo y valores corporativos
 * (Datos hardcoded — migrará a BD en siguiente fase)
 */

class TeamModel
{
    /**
     * Integrantes del equipo
     */
    public static function getAll(): array
    {
        return [
            [
                'id'         => 1,
                'name'       => 'Germán Felipe Rodríguez Beltrán',
                'role'       => 'Desarrollador Líder & Fundador',
                'bio'        => 'Apasionado por la tecnología y el desarrollo de software. Especialista en mantenimiento de equipos, desarrollo web full-stack y soluciones empresariales con SharePoint 365. Comprometido con brindar soluciones tecnológicas de calidad a cada cliente.',
                'email'      => 'gfrodriguezb.210812@gmail.com',
                'phone'      => '3194929976',
                'skills'     => [
                    ['name' => 'PHP / MVC',       'level' => 90],
                    ['name' => 'JavaScript',      'level' => 88],
                    ['name' => 'Bootstrap / CSS', 'level' => 92],
                    ['name' => 'jQuery',          'level' => 85],
                    ['name' => 'SharePoint 365',  'level' => 80],
                    ['name' => 'Mantenimiento PC','level' => 95],
                ],
                'socials'    => [
                    ['icon' => 'bi-envelope-fill',  'url' => 'mailto:gfrodriguezb.210812@gmail.com', 'label' => 'Email'],
                    ['icon' => 'bi-whatsapp',        'url' => 'https://wa.me/573194929976',           'label' => 'WhatsApp'],
                ],
                'avatar'     => null, // Se reemplaza con foto real cuando esté disponible
                'initials'   => 'GR',
            ],
        ];
    }

    /**
     * Valores corporativos de TecnoKing
     */
    public static function getValues(): array
    {
        return [
            [
                'icon'  => 'bi-shield-fill-check',
                'title' => 'Confianza',
                'desc'  => 'Trabajamos con total transparencia. Tu equipo y tu información están siempre seguros con nosotros.',
            ],
            [
                'icon'  => 'bi-lightning-charge-fill',
                'title' => 'Rapidez',
                'desc'  => 'Sabemos que tu tiempo es valioso. Nos comprometemos con tiempos de respuesta y entrega ágiles.',
            ],
            [
                'icon'  => 'bi-star-fill',
                'title' => 'Calidad',
                'desc'  => 'Cada trabajo lo realizamos con los más altos estándares técnicos y atención al detalle.',
            ],
            [
                'icon'  => 'bi-people-fill',
                'title' => 'Atención Personalizada',
                'desc'  => 'No somos una empresa genérica. Entendemos tu caso específico y ofrecemos la mejor solución.',
            ],
            [
                'icon'  => 'bi-arrow-repeat',
                'title' => 'Compromiso',
                'desc'  => 'Nuestro trabajo no termina con la entrega. Hacemos seguimiento para asegurar tu satisfacción.',
            ],
            [
                'icon'  => 'bi-mortarboard-fill',
                'title' => 'Aprendizaje Continuo',
                'desc'  => 'Nos mantenemos actualizados con las últimas tecnologías para ofrecerte siempre lo mejor.',
            ],
        ];
    }

    /**
     * Línea de tiempo / historia de la empresa
     */
    public static function getTimeline(): array
    {
        return [
            [
                'year'  => '2022',
                'icon'  => 'bi-rocket-takeoff-fill',
                'title' => 'Nace TecnoKing',
                'desc'  => 'Iniciamos operaciones en Cali ofreciendo servicios de mantenimiento de equipos y soporte técnico a clientes particulares.',
            ],
            [
                'year'  => '2023',
                'icon'  => 'bi-graph-up-arrow',
                'title' => 'Expansión de Servicios',
                'desc'  => 'Ampliamos el portafolio incorporando desarrollo web, instalación de programas empresariales y asesoría tecnológica.',
            ],
            [
                'year'  => '2024',
                'icon'  => 'bi-buildings-fill',
                'title' => 'Clientes Empresariales',
                'desc'  => 'Comenzamos a trabajar con pequeñas y medianas empresas, ofreciendo soluciones en SharePoint 365 y automatización de procesos.',
            ],
            [
                'year'  => '2025',
                'icon'  => 'bi-trophy-fill',
                'title' => 'Crecimiento y Reconocimiento',
                'desc'  => 'Superamos los 500 clientes atendidos y consolidamos nuestra reputación como referente tecnológico en Cali.',
            ],
        ];
    }
}
