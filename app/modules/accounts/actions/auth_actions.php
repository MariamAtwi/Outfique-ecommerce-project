<?php
/** @var string $action  set by public/actions/accounts/index.php */
$action = $action ?? '';

requireGuest();
if ($action==='register') {
    saveUser(null);
    redirect('auth/login.php','Account created. Sign in to continue.');
}
$user = authenticate(emailInput(),secretInput());
$cart = $_SESSION['cart'] ?? [];
clearIdentity();
$_SESSION = ['user_id'=>$user['id'],'role'=>$user['role'],'first_name'=>$user['first_name'],
    'last_activity'=>time(),'cart'=>$cart];
redirect($user['role']==='admin' ? 'admin/index.php' : 'account/profile.php');