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
<div id="toast" role="status" style="position:fixed; bottom:24px; left:50%; transform:translateX(-50%); z-index:100; width:max-content; max-width:calc(100vw - 32px); padding:12px 24px; background:#702F3E; color:#FFFFFF; border-radius:6px; box-shadow:0 4px 16px rgba(28,28,28,.2); text-align:center;">
  <?= escape($_SESSION['flash']) ?>
</div>
<script>
  setTimeout(function () {
    var toast = document.getElementById('toast');
    if (toast) toast.remove();
  }, 4000);
</script>
<?php unset($_SESSION['flash']); endif ?>