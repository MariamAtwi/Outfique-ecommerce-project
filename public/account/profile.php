<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
requireCustomer();
$title='My profile';
require __DIR__.'/../../app/views/components/header.php';
startForm('profile');
?>

<p>Member since <?= escape(substr(currentUser()['created_at'],0,10)) ?></p>
<?php detailsFields(currentUser()); inputBox('current_password','Current password · only for email changes','password','',false); ?>
<button>Save changes</button></form>
<?php require __DIR__.'/../../app/views/components/footer.php'; ?>
