<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($metaDesc ?? 'TecnoKing - Expertos en tecnología') ?>">
    <title><?= htmlspecialchars($pageTitle ?? 'TecnoKing') ?></title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Rajdhani + Exo 2 (marca tech premium) -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <!-- CSS principal -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/main.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/animations.css">
</head>
<body>

    <!-- ====== HEADER ====== -->
    <?php require_once VIEWS_PATH . '/partials/header.php'; ?>

    <!-- ====== BANDA DE MARCA ====== -->
    <?php require_once VIEWS_PATH . '/partials/banda.php'; ?>

    <!-- ====== CONTENIDO PRINCIPAL ====== -->
    <main id="main-content">
        <?php require_once $content; ?>
    </main>

    <!-- ====== FOOTER ====== -->
    <?php require_once VIEWS_PATH . '/partials/footer.php'; ?>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery 3.7 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- JS Principal -->
    <script src="<?= SITE_URL ?>/public/js/main.js"></script>
</body>
</html>
