<?php
require_once __DIR__.'/../models/CategoryModel.php';

$id = (int)($_POST['id'] ?? 0);
if (($_POST['action'] ?? '') === 'toggle') {
    toggleCategory($id);
    return 'Category status updated.';
}
$name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
saveCategory($id, $name, (int)($_POST['parent_id'] ?? 0) ?: null, isset($_POST['is_active']) ? 1 : 0);
return 'Category saved.';