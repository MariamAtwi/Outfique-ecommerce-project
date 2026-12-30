<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
requireCustomer();
$title='Change password';
require __DIR__.'/../../app/views/components/header.php';
startForm('password');
?>
<?php inputBox('current_password','Current password','password'); passwordFields(); ?>
<button>Update password</button></form>
<?php require __DIR__.'/../../app/views/components/footer.php'; ?>
