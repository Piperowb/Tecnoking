<?php
if (!defined('SITE_URL') && defined('CONFIG_PATH')) {
    require_once CONFIG_PATH . '/config.php';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($metaDesc ?? 'TecnoKing') ?>">
    <title><?= htmlspecialchars($pageTitle ?? 'TecnoKing') ?></title>
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700;800&family=Exo+2:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <!-- CSS principales -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/main.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/animations.css">
    <link rel="icon" type="image/x-icon" href="<?= SITE_URL ?>/public/images/icono_tk.png">
</head>
<body>

    <!-- HEADER -->
    <?php require_once VIEWS_PATH . '/partials/header.php'; ?>

    <!-- CONTENIDO PRINCIPAL (YA NO SE INCLUYE banda.php) -->
    <main id="main-content">
        <?php require_once $content; ?>
    </main>

    <!-- FOOTER -->
    <?php require_once VIEWS_PATH . '/partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= SITE_URL ?>/public/js/main.js"></script>
</body>
</html>