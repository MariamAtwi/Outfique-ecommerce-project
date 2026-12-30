
<?php
require_once __DIR__ . '/../../../app/core/bootstrap.php';

$title = 'Add Product';

require __DIR__ . '/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Add product</h1>
</div>

<form class="stack" method="post" enctype="multipart/form-data" data-product>

    <section class="card form-grid">
        <label class="field full">
            Product name
            <input name="name" required>
        </label>

        <label class="field full">
            Description
            <textarea name="description" required></textarea>
        </label>

        <label class="field full">
            Category
            <select name="category_id" required>
                <option value="">Choose a category</option>
            </select>
        </label>

        <label class="field">
            Base price ($)
            <input name="base_price" type="number" min="0" step="0.01" required>
        </label>

        <label class="field">
            Discounted price ($)
            <input name="discount_price" type="number" min="0" step="0.01">
        </label>
    </section>

    <section class="card">
        <h2>Product images</h2>
        <label class="field">
            Add images
            <input type="file" name="images[]" accept="image/*" multiple data-preview="#preview">
        </label>
        <div class="media-grid" id="preview"></div>
    </section>

    <section class="card">
        <h2>Sizes, colors and stock</h2>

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
    </section>

    <div class="actions">
        <button class="btn">Save product</button>
        <a class="btn btn-secondary" href="index.php">Cancel</a>
    </div>

</form>

<?php
require __DIR__ . '/../../../app/views/components/admin_footer.php';
?>
