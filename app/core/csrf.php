<?php
function csrfField(): string {
    $token = $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.$token.'">';
}
function verifyCsrfToken(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
    if (!isset($_SESSION['csrf_token']) || !is_string($_POST['csrf'] ?? null)
        || !hash_equals($_SESSION['csrf_token'], $_POST['csrf'])) {
        http_response_code(403);
        exit('Form expired. Reload and try again.');
    }
}
