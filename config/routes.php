<?php
/**
 * TecnoKing - Definición de Rutas
 * Aquí se registran todas las rutas de la aplicación
 */

require_once CONFIG_PATH . '/config.php';

// Rutas principales
$router->add('/', 'HomeController', 'index');
$router->add('/servicios', 'HomeController', 'servicios');
$router->add('/nosotros', 'HomeController', 'nosotros');
$router->add('/contacto', 'HomeController', 'contacto');
$router->add('/portafolio', 'HomeController', 'portafolio');
