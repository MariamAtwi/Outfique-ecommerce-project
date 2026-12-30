<?php if (isset($_SESSION['flash'])): ?>
<p class="notice" role="status"><?= escape($_SESSION['flash']) ?></p>
<?php unset($_SESSION['flash']); endif ?>
