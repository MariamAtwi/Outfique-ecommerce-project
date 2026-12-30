<?php
function allCategories(): array {
    return queryDb("SELECT c.*, p.name AS parent_name
        FROM categories c LEFT JOIN categories p ON p.id = c.parent_id
        ORDER BY COALESCE(p.name, c.name), c.parent_id IS NOT NULL, c.name")->fetchAll();
}
function findCategory(int $id): ?array {
    return queryDb("SELECT * FROM categories WHERE id = ?", [$id])->fetch() ?: null;
}
function saveCategory(int $id, string $name, ?int $parentId, int $active): void {
    if ($name === '' || strlen($name) > 100) {
        throw new DomainException('Enter a name of up to 100 characters.');
    }
    if ($id && !findCategory($id)) throw new DomainException('Category not found.');

    $prefix = '';
    if ($parentId) {
        $parent = findCategory($parentId);
        $hasChildren = $id && queryDb("SELECT 1 FROM categories WHERE parent_id = ?", [$id])->fetch();
        if (!$parent || $parent['parent_id'] || $parentId === $id || $hasChildren) {
            throw new DomainException('That parent category is not allowed.');
        }
        $prefix = $parent['slug'].'-';
    }
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');
    if ($slug === '') throw new DomainException('Use English letters or numbers in the name.');

    $values = [$parentId, $name, $prefix.$slug, $active];
    try {
        if ($id) {
            queryDb("UPDATE categories SET parent_id=?, name=?, slug=?, is_active=? WHERE id=?", [...$values, $id]);
        } else {
            queryDb("INSERT INTO categories (parent_id, name, slug, is_active) VALUES (?,?,?,?)", $values);
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') throw new DomainException('This category already exists.');
        throw $e;
    }
}
function toggleCategory(int $id): void {
    queryDb("UPDATE categories SET is_active = 1 - is_active WHERE id = ?", [$id]);
}