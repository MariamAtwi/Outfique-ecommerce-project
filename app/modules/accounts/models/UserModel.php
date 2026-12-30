<?php
function saveUser(?array $user): void {
    $fields = usesFullName()
        ? ['full_name'=>fieldValue('full_name',100)]
        : ['first_name'=>fieldValue('first_name',50),'last_name'=>fieldValue('last_name',50)];
    $fields['email']=emailInput();
    $fields['phone']=fieldValue('phone',25,false);
    try {
        if (!$user) {
            $fields[passwordColumn()]=newPasswordHash();
        } elseif ($user['email']!==$fields['email']) {
            confirmIdentity($user);
        }
        // Keys are selected above, never supplied by the request.
        $set=implode('=?, ',array_keys($fields)).'=?';
        if (!$user) {
            queryDb("INSERT INTO users SET $set",array_values($fields));
        } else {
            queryDb("UPDATE users SET $set WHERE id=?",[...array_values($fields),$user['id']]);
            $_SESSION['first_name']=$fields['first_name'] ?? explode(' ',$fields['full_name'])[0];
        }
    } catch (PDOException $e) {
        if (($e->errorInfo[1] ?? 0)===1062) throw new DomainException('That email is already registered.');
        throw $e;
    }
}
