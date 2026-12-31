<?php
namespace Orders;

final class CheckoutService {
    private const ADDRESS = "SELECT id,recipient_name full_name,phone,city,
        CONCAT_WS(', ',street,NULLIF(building,''),NULLIF(postal_code,''),country,
            NULLIF(additional_info,'')) shipping_address FROM addresses WHERE user_id=?";

    static function addresses(int $user): array {
        return query(self::ADDRESS.' ORDER BY is_default DESC,id',[$user])->fetchAll();
    }

    static function delivery(array $input,int $user): array {
        $saved=field($input,'address_id')!=='';
        if ($saved) {
            $input = query(self::ADDRESS.' AND id=?',[$user,positive($input['address_id'])])->fetch() ?: [];
        }
        $values=[];
        foreach (['full_name'=>150,'phone'=>30,'city'=>100,'shipping_address'=>($saved ? 700 : 500)] as $key=>$max) {
            $value=field($input,$key);
            if (!preg_match('/^.{2,'.$max.'}$/usD',$value) || !preg_match('/[\pL\pN]/u',$value)) {
                throw new \DomainException('Check your '.str_replace('_',' ',$key).'.');
            }
            $values[$key]=$value;
        }
        if (!preg_match('/^\+?[0-9 ()-]+$/D',$values['phone']) ||
            !preg_match('/^[0-9]{7,15}$/D',preg_replace('/\D/','',$values['phone']))) {
            throw new \DomainException('Enter a phone number with 7 to 15 digits.');
        }
        return $values;
    }

    static function review(array $items,array $quote): string {
        $digest=hash('sha256',serialize([$_SESSION['user_id'] ?? null,$items,$quote,PricingService::CURRENCY]));
        if (($_SESSION['review'] ?? '')!==$digest) unset($_SESSION['checkout_key']);
        $_SESSION['review']=$digest;
        return $_SESSION['checkout_key'] ??= bin2hex(random_bytes(32));
    }

    // Only opaque test scenarios cross the browser boundary. No real authorization.
    static function simulation(string $key): array {
        $tokens=[];
        foreach (['visa','mastercard','decline'] as $scenario) {
            $tokens[$scenario]=bin2hex(random_bytes(24));
        }
        $_SESSION['card_simulation']=[
            'key'=>$key, 'user'=>actor(), 'expires'=>time()+600, 'tokens'=>$tokens
        ];
        return $tokens;
    }

    private static function payment(array $input,string $key,int $user): array {
        $method=$input['payment'] ?? null;
        if ($method==='cash_on_delivery' && !isset($input['simulation'])) {
            return [$method,'unpaid'];
        }
        $test=$_SESSION['card_simulation'] ?? null;
        $token=$input['simulation'] ?? null;
        if ($method!=='card' || !is_string($token) || !$test || $test['expires']<=time()
            || $test['user']!==$user || !hash_equals($test['key'],$key)) {
            throw new \DomainException('Choose a payment method and review your checkout again.');
        }
        $scenario=array_search($token,$test['tokens'],true);
        unset($_SESSION['card_simulation']);
        if ($scenario==='decline') {
            throw new \DomainException('Simulated payment declined. No order was placed. Try another test card.');
        }
        if (!in_array($scenario,['visa','mastercard'],true)) {
            throw new \DomainException('Invalid test payment. Please review your order.');
        }
        return ['card','paid'];
    }

    static function place(array $input): int {
        $user=actor();
        $key=field($input,'checkout_key');
        if (!$key || !hash_equals($_SESSION['checkout_key'] ?? '',$key) || empty($_SESSION['bag'])) {
            throw new \DomainException('Review your bag before placing another order.');
        }
        $delivery=self::delivery($input,$user);
        [$method,$status]=self::payment($input,$key,$user);
        $id=transaction(function () use($user,$delivery,$key,$method,$status) {
            $items=CartService::items(true);
            $q=PricingService::quote($items,$_SESSION['coupon'] ?? '',true);
            if (self::review($items,$q)!==$key) throw new \DomainException('Your bag changed. Review the updated total.');
            query('INSERT INTO orders(user_id,checkout_key,currency,coupon_id,full_name,phone,city,shipping_address,
                subtotal,discount,shipping_fee,total,payment_method,payment_status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [$user,$key,PricingService::CURRENCY,$q['coupon'],...array_values($delivery),
                PricingService::decimal($q['subtotal']),PricingService::decimal($q['discount']),
                PricingService::decimal($q['shipping']),PricingService::decimal($q['total']),$method,$status]);
            $id=(int)db()->lastInsertId();
            foreach ($items as $item) OrderItemModel::insert($id,$item);
            OrderModel::history($id,null,'pending',$user);
            return $id;
        });
        CartService::change('clear',[]);
        unset($_SESSION['delivery'],$_SESSION['card_simulation']);
        return $id;
    }
}



