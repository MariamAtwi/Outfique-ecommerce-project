<?php
$old=$_SESSION['old'] ?? [];
unset($_SESSION['old']);
function startForm(string $action): void {
    echo '<form method="post" action="'.url('actions/accounts/index.php').'">'.csrfField().
        '<input type="hidden" name="action" value="'.escape($action).'">';
}
function inputBox($name,$label,$type='text',$value='',$required=true,$max=150): void {
    global $old;
    $value=is_string($old[$name] ?? null)?$old[$name]:$value;
    $password=$type==='password';
    $auto=$name==='current_password' || ($password && ($GLOBALS['title'] ?? '')==='Welcome back')?'current-password':'new-password';
    ?>
    <div class="control control-<?= escape($name) ?>">
        <label for="<?= escape($name) ?>"><?= escape($label) ?></label>
        <div class="field">
            <input id="<?= escape($name) ?>" type="<?= $type ?>" name="<?= $name ?>" value="<?= escape($value) ?>"
                maxlength="<?= $max ?>" <?= $required?'required':'' ?> <?= $password?'autocomplete="'.$auto.'"':'' ?>
                placeholder="<?= $password?'••••••••':($type==='email'?'you@example.com':'') ?>">
            <?php if ($password): ?>
            <button type="button" data-show aria-label="Show password" aria-controls="<?= escape($name) ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M3 3L21 21"/></svg>
            </button>
            <?php endif ?>
        </div>
    </div>
    <?php
}
function detailsFields(array $user=[]): void {
    if (usesFullName()) {
        inputBox('full_name','Full name','text',$user['full_name'] ?? '',true,100);
    } else {
        inputBox('first_name','First name','text',$user['first_name'] ?? '',true,50);
        inputBox('last_name','Last name','text',$user['last_name'] ?? '',true,50);
    }
    inputBox('email','Email','email',$user['email'] ?? '');
    inputBox('phone','Phone (optional)','tel',$user['phone'] ?? '',false,25);
}
function passwordFields(): void {
    inputBox('password','New password (10 characters minimum)','password');
    inputBox('confirm_password','Confirm password','password');
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= escape($title) ?> | Outfique</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&amp;display=swap">
<link rel="stylesheet" href="<?= url('assets/css/accounts.css') ?>">
<script defer src="<?= url('assets/js/accounts.js') ?>"></script>
</head><body>
<?php require __DIR__.'/navbar.php'; ?>
<main>
<aside aria-hidden="true">
    <img src="<?= url('assets/images/outfique-editorial.png') ?>" alt="">
    <p>Dress Beyond<br><em>Ordinary.</em></p>
</aside>
<section>
<div class="eyebrow"><?= isLoggedIn() ? 'My account' : 'Outfique members' ?></div>
<h1><?= escape($title) ?></h1>
<?php require __DIR__.'/flash_message.php'; ?>
