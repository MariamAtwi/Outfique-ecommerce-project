
<?php
require_once __DIR__ . '/../../../app/core/bootstrap.php';

$title = 'Inventory';

require __DIR__ . '/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Inventory</h1>
</div>

<section class="card">

    <div class="toolbar" data-filter="#list">
        <input
            type="search"
            data-key="search"
            placeholder="Search…"
            aria-label="Search"
        >

        <select data-key="stock" name="stock" aria-label="All stock levels">
            <option value="">All stock levels</option>
            <option value="in">In stock</option>
            <option value="low">Low stock</option>
            <option value="out">Out of stock</option>
        </select>
    </div>

    <form method="post">

        <div class="table-wrap">
            <table id="list">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>SKU</th>
                        <th>Quantity</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Row format for the backend:
                    <tr data-stock="in">
                        <td>Name</td>
                        <td>M</td>
                        <td>Color</td>
                        <td>SKU</td>
                        <td>
                            <input type="number" min="0"
                                name="stock[ID]" value="0"
                                data-qty aria-label="Quantity">
                        </td>
                        <td><span class="badge" data-status></span></td>
                    </tr>
                    -->
                </tbody>
            </table>
        </div>

        <p class="empty" data-empty>No stock records yet.</p>

        <div class="actions">
            <button class="btn">Update stock</button>
        </div>

    </form>

</section>

<?php
require __DIR__ . '/../../../app/views/components/admin_footer.php';
?>
