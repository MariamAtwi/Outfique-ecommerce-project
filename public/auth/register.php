<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
requireGuest();
$title='Create account';
require __DIR__.'/../../app/views/components/header.php';
startForm('register');
?>
<?php detailsFields(); passwordFields(); ?>
<button>Create account</button></form><p>Already registered? <a href="login.php">Sign in</a></p>
<?php require __DIR__.'/../../app/views/components/footer.php'; ?>
