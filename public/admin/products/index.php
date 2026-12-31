<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/models/ProductModel.php';

$products = allProducts();
$title = 'Products';

require __DIR__.'/../../../app/views/components/admin_header.php';
?>

<div class="page-header">
    <h1>Products</h1>
    <a class="btn" href="create.php">+ Add product</a>
</div>

<section class="card">
    <div class="toolbar" data-filter="#list">
        <input type="search" data-key="search" placeholder="Search…" aria-label="Search">

        <select data-key="stock" aria-label="Stock">
            <option value="">All stock levels</option>
            <option value="in">In stock</option>
            <option value="out">Out of stock</option>
        </select>
    </div>

    <div class="table-wrap">
        <table id="list">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr data-stock="<?= $p['stock'] > 0 ? 'in' : 'out' ?>">
                        <td><?= escape($p['name']) ?></td>

                        <td><?= escape($p['category']) ?></td>

                        <td>$<?= escape($p['base_price']) ?></td>

                        <td>
                            <?= $p['sale_price'] === null
                                ? '—'
                                : '$'.escape($p['sale_price']) ?>
                        </td>

                        <td><?= (int)$p['stock'] ?></td>

                        <td><?= $p['is_active'] ? 'Active' : 'Archived' ?></td>

                        <td>
                            <div class="actions">

                                <a class="btn btn-secondary btn-sm"
                                   href="edit.php?id=<?= (int)$p['id'] ?>">
                                    Edit
                                </a>

                                <a class="btn btn-secondary btn-sm"
                                   href="images.php?id=<?= (int)$p['id'] ?>">
                                    Images
                                </a>
                                <a class="btn btn-secondary btn-sm" href="variants.php?id=<?= (int)$p['id'] ?>">Variants</a>

                                <form method="post"
                                      action="<?= url('actions/administration/products.php') ?>">

                                    <?= csrfField() ?>

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$p['id'] ?>">

                                    <button class="btn btn-secondary btn-sm"
                                            name="action"
                                            value="toggle">
                                        <?= $p['is_active'] ? 'Archive' : 'Restore' ?>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

    <p class="empty" data-empty <?= $products ? 'hidden' : '' ?>>
        No products yet.
    </p>
</section>

<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>