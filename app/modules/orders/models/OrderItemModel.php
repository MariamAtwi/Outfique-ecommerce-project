<?php
namespace Orders;

final class OrderItemModel {
    static function insert(int $order,array $item): void {
        $qty = $item['quantity'];
        if (query('UPDATE product_variants SET stock_quantity=stock_quantity-? WHERE id=? AND stock_quantity>=?',
            [$qty,$item['variant_id'],$qty])->rowCount()!==1) throw new \DomainException('Insufficient stock.');
        query('INSERT INTO order_items(order_id,variant_id,product_name,size,color,image_path,quantity,unit_price,subtotal)
            VALUES(?,?,?,?,?,?,?,?,?)',[$order,$item['variant_id'],$item['product_name'],$item['size'],$item['color'],
            $item['image_path'],$qty,PricingService::decimal($item['unit_price']),PricingService::decimal($item['subtotal'])]);
    }

    static function all(int $id): array {
        return query('SELECT * FROM order_items WHERE order_id=? ORDER BY variant_id',[$id])->fetchAll();
    }
}
