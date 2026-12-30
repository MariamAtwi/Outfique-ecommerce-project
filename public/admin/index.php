
<?php
require_once __DIR__ . '/../../app/core/bootstrap.php';

requireAdmin();

$title = 'Dashboard';

require __DIR__ . '/../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Dashboard</h1>
</div>

<div class="stack">

    <div class="stats">
        <div class="card stat">
            <strong>—</strong>
            Total products
        </div>

        <div class="card stat">
            <strong>—</strong>
            Total customers
        </div>

        <div class="card stat">
            <strong>—</strong>
            Total orders
        </div>

        <div class="card stat">
            <strong>—</strong>
            Total revenue
        </div>
    </div>

    <section class="card">
        <h2>Recent orders</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Order data will be connected later. -->
                </tbody>
            </table>
        </div>

        <p class="empty" data-empty>No orders yet.</p>
    </section>

</div>

<?php
require __DIR__ . '/../../app/views/components/admin_footer.php';
?>
