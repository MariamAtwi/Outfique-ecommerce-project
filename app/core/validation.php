<?php
function fieldValue(string $key, int $max, bool $required=true): string {
    $raw = $_POST[$key] ?? '';
    $v = is_string($raw) ? trim($raw) : '';
    if (($required && $v === '') || mb_strlen($v)>$max)
        throw new DomainException('Check the '.str_replace('_',' ',$key).' field.');
    if ($key==='phone' && $v!=='' && !preg_match('/^(?=(?:\D*\d){6})[+0-9 ()-]+$/D',$v))
        throw new DomainException('Enter a valid phone number.');
    return $v;
}
function emailInput(): string {
    $email = strtolower(fieldValue('email',150));
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new DomainException('Enter a valid email address.');
    return $email;
}
function secretInput(string $key='password'): string {
    $value = $_POST[$key] ?? null;
    if (!is_string($value) || $value==='' || strlen($value)>72 || str_contains($value,"\0"))
        throw new DomainException('Check your password. Maximum length is 72 bytes.');
    return $value;
}
function newPasswordHash(): string {
    $password = secretInput();
    if (mb_strlen($password)<10) throw new DomainException('Use at least 10 characters.');
    if ($password!==secretInput('confirm_password')) throw new DomainException('Passwords must match.');
    return password_hash($password,PASSWORD_DEFAULT);
}
