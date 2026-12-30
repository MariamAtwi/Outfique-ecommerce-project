<?php
require_once __DIR__ . '/../../core/bootstrap.php';

requireAdmin();

$title = $title ?? 'Admin';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= escape($title) ?> | OUTFIQUE Admin</title>

    <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
    <script src="<?= url('assets/js/admin.js') ?>" defer></script>
</head>
<body>

<div class="admin">

    <?php require __DIR__ . '/admin_sidebar.php'; ?>

    <main class="admin-main">

        <button
            type="button"
            class="btn btn-secondary admin-menu"
            aria-controls="admin-nav"
            aria-expanded="false"
        >
            ☰ Menu
        </button>

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="alert" role="status">
                <?= escape($_SESSION['flash']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>