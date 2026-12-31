<?php
namespace Orders;

final class OrderStatusService {
    const NEXT=[
        'pending'=>['confirmed','cancelled'],
        'confirmed'=>['processing','cancelled'],
        'processing'=>['shipped','cancelled'],
        'shipped'=>['delivered'],
        'delivered'=>[], 'cancelled'=>[]
    ];

    static function options(string $status,bool $admin): array {
        return $admin ? self::NEXT[$status] : ($status==='pending'?['cancelled']:[]);
    }

    static function change(int $id,string $next,bool $admin): void {
        $user=actor($admin);
        transaction(function () use($id,$next,$admin,$user) {
            $old=OrderModel::find($id,$user,$admin,true)['status'];
            if (!in_array($next,self::options($old,$admin),true)) throw new \DomainException('Status change unavailable.');
            if ($next==='cancelled') {
                foreach (OrderItemModel::all($id) as $item) {
                    query('UPDATE product_variants SET stock_quantity=stock_quantity+? WHERE id=?',[$item['quantity'],$item['variant_id']]);
                }
            }
            query("UPDATE orders SET status=?,payment_status=IF(payment_method='cash_on_delivery' AND ?='delivered','paid',payment_status) WHERE id=?",
                [$next,$next,$id]);
            OrderModel::history($id,$old,$next,$user);
        });
    }
}


