<?php
/* Read-only statistics. Revenue counts delivered orders only. */

function dashboardTotals(): array {
    return queryDb("SELECT
        (SELECT COUNT(*) FROM products WHERE is_active = 1) AS products,
        (SELECT COUNT(*) FROM users WHERE role = 'customer') AS customers,
        (SELECT COUNT(*) FROM orders) AS orders,
        (SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'delivered') AS revenue")->fetch();
}

function recentOrders(): array {
    return queryDb("SELECT id, full_name, created_at, total, status FROM orders ORDER BY id DESC LIMIT 5")->fetchAll();
}

/* Returns the date if it is a real YYYY-MM-DD date, otherwise an empty string. */
function reportDate($value): string {
    if (!is_string($value) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m)) return '';
    return checkdate((int)$m[2], (int)$m[3], (int)$m[1]) ? $value : '';
}

function salesReport(string $from, string $to): array {
    $where = "o.status = 'delivered'";
    $params = [];
    if ($from !== '') { $where .= " AND o.created_at >= ?"; $params[] = "$from 00:00:00"; }
    if ($to !== '')   { $where .= " AND o.created_at <= ?"; $params[] = "$to 23:59:59"; }
    $items = "FROM orders o
        JOIN order_items i ON i.order_id = o.id
        JOIN product_variants v ON v.id = i.variant_id
        JOIN products p ON p.id = v.product_id
        JOIN categories c ON c.id = p.category_id
        WHERE $where";

    $summary = queryDb("SELECT COUNT(*) AS orders, COALESCE(SUM(o.total), 0) AS revenue,
        COALESCE(AVG(o.total), 0) AS average FROM orders o WHERE $where", $params)->fetch();
    $summary['items'] = queryDb("SELECT COALESCE(SUM(i.quantity), 0) $items", $params)->fetchColumn();

    return [
        'summary' => $summary,
        'days' => queryDb("SELECT DATE(o.created_at) AS day, COUNT(*) AS orders, SUM(o.total) AS revenue
            FROM orders o WHERE $where GROUP BY DATE(o.created_at) ORDER BY day", $params)->fetchAll(),
        'products' => queryDb("SELECT p.name, SUM(i.quantity) AS units, SUM(i.subtotal) AS revenue
            $items GROUP BY p.id, p.name ORDER BY units DESC, revenue DESC LIMIT 5", $params)->fetchAll(),
        'categories' => queryDb("SELECT c.name, SUM(i.subtotal) AS revenue
            $items GROUP BY c.id, c.name ORDER BY revenue DESC", $params)->fetchAll(),
    ];
}

function money($value): string {
    return '$'.number_format((float)$value, 2);
}