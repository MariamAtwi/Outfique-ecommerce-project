
<?php
require_once __DIR__ . '/../../../app/core/bootstrap.php';

$title = 'Variants and Stock';

require __DIR__ . '/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Variants and stock</h1>
    <a class="btn btn-secondary" href="index.php">Back to products</a>
</div>

<form class="card" method="post">

    <div data-builder>

        <fieldset class="choices">
            <legend>Sizes</legend>
            <label><input type="checkbox" data-size value="XS"> XS</label>
            <label><input type="checkbox" data-size value="S"> S</label>
            <label><input type="checkbox" data-size value="M"> M</label>
            <label><input type="checkbox" data-size value="L"> L</label>
            <label><input type="checkbox" data-size value="XL"> XL</label>
        </fieldset>

        <label class="field">
            Colors (separate with commas)
            <input data-colors>
        </label>

        <div class="actions">
            <button type="button" class="btn btn-secondary" data-generate>
                Create combinations
            </button>
        </div>

        <p class="error" role="status" data-message></p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Size</th>
                        <th>Color</th>
                        <th>SKU</th>
                        <th>Stock</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody data-variants></tbody>
            </table>
        </div>

    </div>

    <div class="actions">
        <button class="btn">Save variants</button>
    </div>

</form>

<?php
require __DIR__ . '/../../../app/views/components/admin_footer.php';
?>
