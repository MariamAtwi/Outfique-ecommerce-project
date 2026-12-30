
<?php
require_once __DIR__ . '/../../../app/core/bootstrap.php';

$title = 'Sales Reports';

require __DIR__ . '/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Sales reports</h1>
</div>

<div class="stack">

    <!-- Date filters -->
    <form class="card toolbar" method="get" data-range>

        <label class="field">
            From
            <input type="date" name="from">
        </label>

        <label class="field">
            To
            <input type="date" name="to">
        </label>

        <button class="btn">Show report</button>

    </form>

    <!-- Statistics -->
    <div class="stats">

        <div class="card stat">
            <strong>—</strong>
            Total revenue
        </div>

        <div class="card stat">
            <strong>—</strong>
            Total orders
        </div>

        <div class="card stat">
            <strong>—</strong>
            Average order value
        </div>

        <div class="card stat">
            <strong>—</strong>
            Items sold
        </div>

    </div>

    <!-- Sales over time -->
    <section class="card">
        <h2>Sales over time</h2>
        <p class="empty">No sales data for this period.</p>
    </section>

    <div class="split">

        <!-- Best-selling products -->
        <section class="card">

            <h2>Best-selling products</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Units sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Row format for the backend:
                        <tr>
                            <td>Name</td>
                            <td>Units</td>
                            <td>Revenue</td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>

            <p class="empty" data-empty>
                No products sold in this period.
            </p>

        </section>

        <!-- Sales by category -->
        <section class="card">

            <h2>Sales by category</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Row format for the backend:
                        <tr>
                            <td>Name</td>
                            <td>Revenue</td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>

            <p class="empty" data-empty>
                No category sales yet.
            </p>

        </section>

    </div>

</div>

<?php
require __DIR__ . '/../../../app/views/components/admin_footer.php';
?>
