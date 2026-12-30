<?php
function authenticate(string $email,string $password): array {
    $ip = $_SERVER['REMOTE_ADDR'];
    queryDb('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL 15 MINUTE');
    $limits = queryDb('SELECT SUM(email=?) AS account_count, SUM(ip_address=?) AS ip_count FROM login_attempts WHERE email=? OR ip_address=?',
        [$email,$ip,$email,$ip])->fetch();
    if ($limits['account_count']>=5 || $limits['ip_count']>=30)
        throw new DomainException('Too many attempts. Try again in 15 minutes.');
    $row = queryDb('SELECT '.accountColumns().', '.passwordColumn().' AS password FROM users WHERE email=?',[$email])->fetch();
    if (!$row || !password_verify($password,$row['password']) || !$row['enabled']) {
        queryDb('INSERT INTO login_attempts(email,ip_address) VALUES(?,?)',[$email,$ip]);
        throw new DomainException('Unable to sign in. Check your email and password.');
    }
    queryDb('DELETE FROM login_attempts WHERE email=? AND ip_address=?',[$email,$ip]);
    return $row;
}
function confirmIdentity(array $user): void {
    if (authenticate($user['email'],secretInput('current_password'))['id'] !== $user['id'])
        throw new DomainException('Please sign in again.');
}
