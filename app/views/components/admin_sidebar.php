<aside class="admin-sidebar" id="admin-nav">
  <a class="admin-brand" href="<?= url('admin/index.php') ?>">OUTFIQUE<small>Admin panel</small></a>
  <nav class="admin-nav">
  <a href="<?= url('admin/index.php') ?>">Dashboard</a>
  <a href="<?= url('admin/orders/index.php') ?>">Orders</a>
  <a href="<?= url('admin/products/index.php') ?>">Products</a>
  <a href="<?= url('admin/inventory/index.php') ?>">Inventory</a>
  <a href="<?= url('admin/categories/index.php') ?>">Categories</a>
  <a href="<?= url('admin/sizes/index.php') ?>">Sizes</a>     <!-- new -->
  <a href="<?= url('admin/colors/index.php') ?>">Colors</a>   <!-- new -->
  <a href="<?= url('admin/coupons/index.php') ?>">Coupons</a>
  <a href="<?= url('admin/reports/sales.php') ?>">Reports</a>
    <form method="post" action="<?= url('auth/logout.php') ?>">
      <?= csrfField() ?>
      <button class="btn admin-logout">Logout</button>
    </form>
  </nav>
</aside>