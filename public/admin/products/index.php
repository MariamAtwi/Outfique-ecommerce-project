
<?php
require_once __DIR__ . '/../../../app/core/bootstrap.php';

requireAdmin();

$title = 'Products';

require __DIR__ . '/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Products</h1>
    <a class="btn" href="create.php">+ Add product</a>
</div>

<section class="card">

    <div class="toolbar" data-filter="#list">

        <input
            type="search"
            data-key="search"
            placeholder="Search..."
            aria-label="Search products"
        >

        <select data-key="category" name="category" aria-label="Filter by category">
            <option value="">All categories</option>
        </select>

        <select data-key="stock" name="stock" aria-label="Filter by stock">
            <option value="">All stock levels</option>
            <option value="in">In stock</option>
            <option value="low">Low stock</option>
            <option value="out">Out of stock</option>
        </select>

    </div>

    <div class="table-wrap">
        <table id="list">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Discount price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <!-- Product data will be connected to the database. -->
            </tbody>
        </table>
    </div>

    <p class="empty" data-empty>No products yet.</p>

</section>

<?php
require __DIR__ . '/../../../app/views/components/admin_footer.php';
?>
