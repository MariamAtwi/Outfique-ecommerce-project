
<?php

require_once __DIR__ . '/../../../app/core/bootstrap.php';

verifyCsrfToken();

require_once __DIR__ . '/../../../app/modules/accounts/models/UserModel.php';
require_once __DIR__ . '/../../../app/modules/accounts/services/AuthService.php';

$action = $_POST['action'] ?? '';

$routes = [

    'login'    => ['auth', 'auth/login.php'],
    'register' => ['auth', 'auth/register.php'],

    'profile'  => ['account', 'account/profile.php'],
    'password' => ['account', 'account/change-password.php'],

    'save'     => ['address', 'account/addresses.php'],
    'delete'   => ['address', 'account/addresses.php'],
    'default'  => ['address', 'account/addresses.php'],

    // Wishlist
    'wishlist_add'    => ['wishlist', 'account/wishlist.php'],
    'wishlist_remove' => ['wishlist', 'account/wishlist.php']

];

if (!is_string($action) || !isset($routes[$action])) {
    http_response_code(400);
    exit;
}

[$module, $back] = $routes[$action];

try {

    require __DIR__ . "/../../../app/modules/accounts/actions/{$module}_actions.php";

} catch (DomainException $e) {

    $_SESSION['old'] = array_intersect_key(
        $_POST,
        array_flip([
            'full_name',
            'area',
            'delivery_notes',
            'first_name',
            'last_name',
            'phone',
            'email',
            'recipient_name',
            'country',
            'city',
            'street',
            'postal_code',
            'building',
            'additional_info'
        ])
    );

    if ($action === 'save' && (int) ($_POST['id'] ?? 0) > 0) {
        $back .= '?edit=' . (int) $_POST['id'];
    }

    redirect($back, $e->getMessage());
}
