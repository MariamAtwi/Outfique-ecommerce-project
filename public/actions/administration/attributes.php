<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
verifyCsrfToken();
require_once __DIR__.'/../../../app/modules/administration/models/AttributeModel.php';

$type = ($_POST['type'] ?? '') === 'color' ? 'color' : 'size';
$id = (int)($_POST['id'] ?? 0);
try {
    if (($_POST['action'] ?? '') === 'toggle') {
        toggleAttribute($type, $id);
    } else {
        saveAttribute($type, $id, trim((string)($_POST['name'] ?? '')), (string)($_POST['value'] ?? ''));
    }
    $message = 'Saved.';
} catch (DomainException $e) {
    $message = $e->getMessage();
}
redirect("admin/{$type}s/index.php", $message);