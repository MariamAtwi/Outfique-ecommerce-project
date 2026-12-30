<?php
function currentUser(): ?array {
    static $user;
    if (!isset($_SESSION['user_id'])) return null;
    return $user ??= queryDb("SELECT ".accountColumns()." FROM users WHERE id=? HAVING enabled=1", [$_SESSION['user_id']])->fetch() ?: null;
}
function clearIdentity(): void {
    $_SESSION = [];
    session_regenerate_id(true);
}
function isLoggedIn(): bool { return currentUser() !== null; }
function isAdmin(): bool { return (currentUser()['role'] ?? '') === 'admin'; }
function requireLogin(): void {
    if (!isLoggedIn()) redirect('auth/login.php');
}
function requireGuest(): void {
    if (isLoggedIn()) redirect(isAdmin() ? 'admin/index.php' : 'account/profile.php');
}
function requireAdmin(): void {
    requireLogin();
    if (!isAdmin()) { http_response_code(403); exit('Access denied.'); }
}
function requireCustomer(): void {
    requireLogin();
    if (isAdmin()) { http_response_code(403); exit('Customer access only.'); }
}
