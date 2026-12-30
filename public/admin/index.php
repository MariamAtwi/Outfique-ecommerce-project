<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
requireAdmin();
$title='Administration';
require __DIR__.'/../../app/views/components/header.php';
?>
<p>Signed in as <?= escape(currentUser()['email']) ?>. The store dashboard is pending integration.</p>
<?php require __DIR__.'/../../app/views/components/footer.php'; ?>
