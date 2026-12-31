<?php
namespace Orders;

final class CouponValidator {
    static function apply(string $code,int $subtotal,bool $lock): array {
        if ($code==='') return [null,0];

        // Checkout serializes redemptions on the coupon row before counting orders.
        $suffix=$lock ? ' FOR UPDATE' : '';
        $row=query('SELECT id,minimum_order,max_uses,discount_type,discount_value
            FROM coupons WHERE code=? AND is_active=1 AND starts_at<=NOW() AND expires_at>NOW()
            AND minimum_order>=0 AND discount_value>0
            AND (discount_type=\'fixed\' OR discount_value<=100)'.$suffix,[$code])->fetch();
        if (!$row || $subtotal < PricingService::cents($row['minimum_order'])) {
            throw new \DomainException('This coupon is invalid, expired or unavailable for this bag.');
        }
        if ($row['max_uses']!==null) {
            // A locking read sees the latest committed order even under REPEATABLE READ.
            $used=query('SELECT COUNT(*) FROM orders WHERE coupon_id=?'.$suffix,[$row['id']])->fetchColumn();
            if ($used >= $row['max_uses']) throw new \DomainException('This coupon has reached its usage limit.');
        }
        $value=PricingService::cents($row['discount_value']);
        $discount=match ($row['discount_type']) {
            'fixed' => min($subtotal,$value),
            'percentage' => intdiv($subtotal*$value+5000,10000),
            default => throw new \DomainException('Unsupported coupon.')
        };
        return [$row['id'],$discount];
    }
}
