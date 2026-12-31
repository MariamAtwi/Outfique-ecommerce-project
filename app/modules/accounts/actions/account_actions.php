<?php
/** @var string $action  set by public/actions/accounts/index.php */
$action = $action ?? '';

requireCustomer();
$user = currentUser();
if ($action==='profile') {
    saveUser($user);
    redirect('account/profile.php','Profile saved.');
}
confirmIdentity($user);
queryDb('UPDATE users SET '.passwordColumn().'=? WHERE id=?',[newPasswordHash(),$user['id']]);
session_regenerate_id(true);
unset($_SESSION['csrf_token']);
redirect('account/profile.php','Password changed.');