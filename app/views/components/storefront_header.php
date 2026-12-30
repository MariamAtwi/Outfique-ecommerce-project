<?php
$pageTitle = $pageTitle ?? 'OUTFIQUE | Fashion • Style • You';
$baseUrl = $baseUrl ?? '/Outfique-ecommerce-project/public';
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

    <link rel="stylesheet"
          href="<?= $baseUrl ?>/assets/css/storefront-base.css">

    <link rel="stylesheet"
          href="<?= $baseUrl ?>/assets/css/storefront.css">
</head>

<body>