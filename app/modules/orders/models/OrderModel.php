<?php
namespace Orders;

final class OrderModel {
    static function find(int $id,int $owner,bool $admin=false,bool $lock=false): array {
        $row = query('SELECT * FROM orders WHERE id=?'.($admin?'':' AND user_id=?').($lock?' FOR UPDATE':''),
            $admin?[$id]:[$id,$owner])->fetch();
        if (!$row) throw new \DomainException('Order unavailable.');
        return $row;
    }

    static function listing(int $owner,bool $admin,string $search,string $status,int $page): array {
        $where = $admin ? '1=1' : 'user_id=?';
        $params = $admin ? [] : [$owner];
        if ($admin && $search!=='') {
            $where .= ' AND (id=? OR full_name LIKE ? OR phone LIKE ?)';
            array_push($params,(int)$search,"%$search%","%$search%");
        }
        if ($admin && $status!=='') {
            $where .= ' AND status=?';
            $params[]=$status;
        }
        $offset = 10*max(0,$page-1);
        return query("SELECT * FROM orders WHERE $where ORDER BY id DESC LIMIT 11 OFFSET $offset",$params)->fetchAll();
    }

    static function history(int $id,?string $from,string $to,int $user): void {
        query('INSERT INTO order_status_history(order_id,old_status,new_status,changed_by) VALUES(?,?,?,?)',
            [$id,$from,$to,$user]);
    }
}
