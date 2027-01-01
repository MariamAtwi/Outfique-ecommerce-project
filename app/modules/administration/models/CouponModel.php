<?php
function allCoupons(): array {
    return queryDb("SELECT c.*, (SELECT COUNT(*) FROM orders o WHERE o.coupon_id = c.id AND o.status <> 'cancelled') AS used
        FROM coupons c ORDER BY c.id DESC")->fetchAll();
}
function findCoupon(int $id): ?array {
    return queryDb("SELECT * FROM coupons WHERE id = ?", [$id])->fetch() ?: null;
}
function saveCoupon(int $id, array $in): void {
    $text = fn(string $key): string => is_string($in[$key] ?? null) ? trim($in[$key]) : '';
    $code = strtoupper($text('code'));
    $type = $text('discount_type');
    $value = $text('discount_value');
    $minimum = $text('minimum_order') === '' ? '0' : $text('minimum_order');
    $uses = $text('max_uses') === '' ? null : filter_var($text('max_uses'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]);
    $starts = strtotime($text('starts_at'));
    $expires = strtotime($text('expires_at'));

    if (!preg_match('/^[A-Z0-9_-]{3,40}$/D', $code)) throw new DomainException('Use 3 to 40 letters, numbers, - or _ for the code.');
    if (!in_array($type, ['fixed', 'percentage'], true)) throw new DomainException('Choose a discount type.');
    if (!is_numeric($value) || $value <= 0 || $value > 99999999 || ($type === 'percentage' && $value > 100)) {
        throw new DomainException('Enter a discount above 0 (a percentage cannot exceed 100).');
    }
    if (!is_numeric($minimum) || $minimum < 0 || $minimum > 99999999) throw new DomainException('Enter a valid minimum order.');
    if ($uses === false) throw new DomainException('Maximum uses must be a whole number, or empty.');
    if (!$starts || !$expires || $expires <= $starts) throw new DomainException('The end date must be after the start date.');

    $values = [$code, $type, $value, $minimum, $uses, date('Y-m-d H:i:s', $starts),
        date('Y-m-d H:i:s', $expires), isset($in['is_active']) ? 1 : 0];
    try {
        if ($id) {
            queryDb("UPDATE coupons SET code=?, discount_type=?, discount_value=?, minimum_order=?, max_uses=?,
                starts_at=?, expires_at=?, is_active=? WHERE id=?", [...$values, $id]);
        } else {
            queryDb("INSERT INTO coupons (code, discount_type, discount_value, minimum_order, max_uses, starts_at, expires_at, is_active)
                VALUES (?,?,?,?,?,?,?,?)", $values);
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') throw new DomainException('That code already exists.');
        throw $e;
    }
}
function toggleCoupon(int $id): void {
    queryDb("UPDATE coupons SET is_active = 1 - is_active WHERE id = ?", [$id]);
}