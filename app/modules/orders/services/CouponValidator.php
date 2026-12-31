<?php
namespace Orders;

final class CouponValidator {
    static function apply(string $code,int $subtotal,bool $lock): array {
        if ($code==='') return [null,0];
        $row = query('SELECT * FROM coupons WHERE code=? AND active=1
            AND (expires_at IS NULL OR expires_at>NOW())
            AND (usage_limit IS NULL OR used_count<usage_limit)'.($lock?' FOR UPDATE':''),[$code])->fetch();
        if (!$row || $subtotal < PricingService::cents($row['min_subtotal'])) {
            throw new \DomainException('This coupon is invalid, expired or unavailable for this bag.');
        }
        $value = PricingService::cents($row['amount']);
        $discount = match ($row['kind']) {
            'fixed' => min($subtotal,$value),
            'percent' => intdiv($subtotal*min(10000,$value)+5000,10000),
            default => throw new \DomainException('Unsupported coupon.')
        };
        return [$row['id'],$discount];
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> main
