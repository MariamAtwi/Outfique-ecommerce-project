<?php
function allAttributes(string $type): array {
    return queryDb($type === 'size'
        ? "SELECT * FROM sizes ORDER BY sort_order, name"
        : "SELECT * FROM colors ORDER BY name")->fetchAll();
}
function saveAttribute(string $type, int $id, string $name, string $value): void {
    if ($name === '' || strlen($name) > ($type === 'size' ? 30 : 50)) {
        throw new DomainException('Enter a valid name.');
    }
    if ($type === 'size') {
        $table = 'sizes'; $column = 'sort_order'; $value = max(0, (int)$value);
    } else {
        $table = 'colors'; $column = 'hex_code';
        if (!preg_match('/^#[0-9a-f]{6}$/i', $value)) throw new DomainException('Choose a valid color.');
    }
    try {
        if ($id) queryDb("UPDATE $table SET name=?, $column=? WHERE id=?", [$name, $value, $id]);
        else queryDb("INSERT INTO $table (name, $column) VALUES (?,?)", [$name, $value]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') throw new DomainException('That name already exists.');
        throw $e;
    }
}
function toggleAttribute(string $type, int $id): void {
    $table = $type === 'size' ? 'sizes' : 'colors';
    queryDb("UPDATE $table SET is_active = 1 - is_active WHERE id=?", [$id]);
}