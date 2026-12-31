<?php
namespace Orders;

final class PricingService {
    const CURRENCY = 'USD';
    const SHIPPING = 500;
    const FREE_SHIPPING_THRESHOLD = 10000;

    static function cents(string $amount): int {
        if (!preg_match('/^([0-9]{1,8})(?:\.([0-9]{1,2}))?$/D',$amount,$m)) {
            throw new \DomainException('Invalid price.');
        }
        return (int)$m[1]*100 + (int)str_pad($m[2] ?? '',2,'0');
    }

    static function decimal(int $value): string {
        return sprintf('%d.%02d',intdiv($value,100),$value%100);
    }

    static function quote(array $items, string $code, bool $lock=false): array {
        $subtotal = array_sum(array_column($items,'subtotal'));
        if ($subtotal > 9999999999-self::SHIPPING) throw new \DomainException('Order exceeds the purchase limit.');
        [$coupon,$discount] = CouponValidator::apply($code,$subtotal,$lock);
        $shipping = $items && $subtotal-$discount <= self::FREE_SHIPPING_THRESHOLD ? self::SHIPPING : 0;
        $total = $subtotal-$discount+$shipping;
        return compact('subtotal','discount','shipping','total','coupon');
    }
}
