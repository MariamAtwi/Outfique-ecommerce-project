<?php
namespace Orders;

final class CartService {
    private const AVAILABLE = ' FROM product_variants v
        JOIN products p ON p.id=v.product_id
        JOIN categories cat ON cat.id=p.category_id
        LEFT JOIN categories parent ON parent.id=cat.parent_id
        JOIN sizes s ON s.id=v.size_id JOIN colors c ON c.id=v.color_id
        WHERE p.is_active=1 AND v.is_active=1 AND s.is_active=1 AND c.is_active=1 AND cat.is_active=1 AND COALESCE(parent.is_active,1)=1';

    static function variants(int $product): array {
        return query('SELECT v.id,s.name size,c.name color,v.stock_quantity stock'.self::AVAILABLE.
            ' AND v.product_id=? AND v.stock_quantity>0',[$product])->fetchAll();
    }

    static function item(int $id,int $quantity,bool $lock=false): array {
        $row = query('SELECT v.id variant_id,v.stock_quantity stock,p.name product_name,
            COALESCE(p.sale_price,p.base_price) price,s.name size,c.name color,
            (SELECT image_path FROM product_images WHERE product_id=p.id
             ORDER BY is_primary DESC,id LIMIT 1) image_path'.self::AVAILABLE.
            ' AND v.id=?'.($lock?' FOR UPDATE':''),[$id])->fetch();
        if (!$row || $quantity<1 || $quantity>min(999,$row['stock'])) {
            throw new \DomainException('Variant unavailable or quantity exceeds stock (maximum 999).');
        }
        $price = PricingService::cents($row['price']);
        return $row + ['quantity'=>$quantity,'unit_price'=>$price,'subtotal'=>$price*$quantity];
    }

    static function items(bool $lock=false): array {
        $bag = $_SESSION['bag'] ?? [];
        ksort($bag);
        $items = [];
        foreach ($bag as $id=>$quantity) $items[] = self::item($id,$quantity,$lock);
        return $items;
    }

    static function change(string $action,array $data): void {
        if ($action==='clear') {
            unset($_SESSION['bag'],$_SESSION['coupon']);
        } elseif ($action==='coupon') {
            $code = field($data,'code');
            PricingService::quote(self::items(),$code);
            $_SESSION['coupon']=$code;
        } else {
            $id = positive($data['variant_id'] ?? null);
            if ($action==='remove') {
                unset($_SESSION['bag'][$id]);
            } else {
                $qty = positive($data['quantity'] ?? null);
                if ($action==='add') $qty += $_SESSION['bag'][$id] ?? 0;
                elseif ($action!=='update' || !isset($_SESSION['bag'][$id])) throw new \DomainException('Unknown item.');
                self::item($id,$qty);
                $_SESSION['bag'][$id]=$qty;
            }
        }
        if (empty($_SESSION['bag'])) unset($_SESSION['coupon']);
        $_SESSION['cart']=$_SESSION['bag'] ?? [];
        unset($_SESSION['checkout_key']);
    }
}


