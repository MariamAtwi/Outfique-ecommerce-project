<?php
define('ADDRESS_FIELDS', queryDb("SHOW COLUMNS FROM addresses LIKE 'area'")->fetch()
    ? ['recipient_name'=>100,'phone'=>25,'city'=>100,'area'=>100,'street'=>150,
       'building'=>100,'delivery_notes'=>255]
    :['recipient_name'=>100,'phone'=>25,'country'=>80,'city'=>100,'street'=>200,
    'building'=>100,'postal_code'=>20,'additional_info'=>255]);

function changeAddress(int $owner, string $action, int $id): void {
    db()->beginTransaction();
    try {
        queryDb('SELECT id FROM users WHERE id=? FOR UPDATE',[$owner]);
        $rows=queryDb('SELECT id,is_default FROM addresses WHERE user_id=? ORDER BY id FOR UPDATE',[$owner])->fetchAll(PDO::FETCH_KEY_PAIR);
        if (($id || $action!=='save') && !isset($rows[$id])) throw new DomainException('Address unavailable.');
        if ($action==='delete') {
            queryDb('DELETE FROM addresses WHERE id=? AND user_id=?',[$id,$owner]);
            $wasDefault=$rows[$id];
            unset($rows[$id]);
            if ($wasDefault && $rows) queryDb('UPDATE addresses SET is_default=1 WHERE id=? AND user_id=?',[array_key_first($rows),$owner]);
        } else {
            if ($action==='save') {
                $data=[];
                foreach (ADDRESS_FIELDS as $name=>$max) $data[]=fieldValue($name,$max,count($data)<5);
                $set=implode('=?, ',array_keys(ADDRESS_FIELDS)).'=?';
                if ($id) queryDb("UPDATE addresses SET $set WHERE id=? AND user_id=?",[...$data,$id,$owner]);
                else {
                    queryDb("INSERT INTO addresses SET $set, user_id=?",[...$data,$owner]);
                    $id=(int)db()->lastInsertId();
                }
            }
            if (!$rows || $action==='default' || isset($_POST['is_default'])) {
                queryDb('UPDATE addresses SET is_default=0 WHERE user_id=?',[$owner]);
                queryDb('UPDATE addresses SET is_default=1 WHERE id=? AND user_id=?',[$id,$owner]);
            }
        }
        db()->commit();
    } catch (Throwable $e) {
        db()->rollBack();
        throw $e;
    }
}
