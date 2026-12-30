<?php
function escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $path): string {
    return BASE_URL.'/'.$path;
}
function redirect(string $path, string $message = '') {
    if ($message !== '') $_SESSION['flash'] = $message;
    header('Location: '.url($path), true, 303);
    exit;
}
