
<?php
require_once __DIR__ . '/../../core/bootstrap.php';

$pageTitle = $pageTitle ?? 'OUTFIQUE | Fashion • Style • You';
$baseUrl = $baseUrl ?? BASE_URL;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <!-- Main storefront styles -->
    <link rel="stylesheet"
          href="<?= $baseUrl ?>/assets/css/storefront-base.css">

    <link rel="stylesheet"
          href="<?= $baseUrl ?>/assets/css/storefront.css">

    <!-- Page-specific stylesheet -->
    <?php if (!empty($pageStylesheet)): ?>
        <link rel="stylesheet"
              href="<?= htmlspecialchars($pageStylesheet, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

</head>

<body>
