<?php
namespace Orders;

final class OrderService {
    static function details(int $id,bool $admin): array {
        $order=OrderModel::find($id,actor($admin),$admin);
        $items=OrderItemModel::all($id);
        $history=query('SELECT * FROM order_status_history WHERE order_id=? ORDER BY id',[$id])->fetchAll();
        return compact('order','items','history');
    }
}
