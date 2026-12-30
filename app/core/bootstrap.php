<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/helpers.php';
require_once __DIR__.'/auth_guard.php';
require_once __DIR__.'/csrf.php';
require_once __DIR__.'/validation.php';

set_exception_handler(function(Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit('Unable to complete this request. Check the server log and database setup.');
});
$root = str_replace('\\','/',realpath(__DIR__.'/../../public'));
$script = str_replace('\\','/',$_SERVER['SCRIPT_FILENAME']);
define('BASE_URL', substr($_SERVER['SCRIPT_NAME'],0,-strlen(substr($script,strlen($root)))));
ini_set('session.use_strict_mode','1');
session_name('outfique');
session_set_cookie_params(['path'=>BASE_URL.'/', 'httponly'=>true, 'samesite'=>'Lax',
    'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
if (isset($_SESSION['user_id'])) {
    if (time() - ($_SESSION['last_activity'] ?? 0) >= 1800 || !currentUser()) {
        clearIdentity();
        $_SESSION['flash'] = 'Please sign in again.';
    } else {
        $_SESSION['last_activity'] = time();
    }
}
