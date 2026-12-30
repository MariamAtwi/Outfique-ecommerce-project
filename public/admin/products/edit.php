
<?php
require_once __DIR__ . '/../../../app/core/bootstrap.php';

$title = 'Edit Product';

require __DIR__ . '/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Edit product</h1>
    <a class="btn btn-secondary" href="variants.php">Manage variants</a>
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

        <label class="full">
            <input type="checkbox" name="is_active" value="1">
            Active (visible in the store)
        </label>

    </section>

    <section class="card">
        <h2>Product images</h2>

        <div class="media-grid" data-current-images></div>

        <label class="field">
            Add images
            <input type="file" name="images[]" accept="image/*" multiple data-preview="#preview">
        </label>

        <div class="media-grid" id="preview"></div>
    </section>

    <div class="actions">
        <button class="btn">Save changes</button>
        <a class="btn btn-secondary" href="index.php">Cancel</a>
    </div>

</form>

<?php
require __DIR__ . '/../../../app/views/components/admin_footer.php';
?>
