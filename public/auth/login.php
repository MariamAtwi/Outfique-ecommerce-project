<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
requireGuest();
$title='Welcome back';
require __DIR__.'/../../app/views/components/header.php';
startForm('login');
?>

<?php inputBox('email','Email','email'); inputBox('password','Password','password'); ?>
<button>Sign in</button></form><p>New here? <a href="register.php">Create an account</a></p>
<?php require __DIR__.'/../../app/views/components/footer.php'; ?>
