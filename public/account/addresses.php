<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
requireCustomer();
$title='Delivery addresses';
require __DIR__.'/../../app/views/components/header.php';

?>
<?php
require_once __DIR__.'/../../app/modules/accounts/models/AddressModel.php';
$editing=[];
$editId=filter_input(INPUT_GET,'edit',FILTER_VALIDATE_INT);
$addresses=queryDb('SELECT * FROM addresses WHERE user_id=? ORDER BY is_default DESC,id',[currentUser()['id']]);
foreach ($addresses as $address):
    if ($address['id']===$editId) $editing=$address;
?>
<article>
<strong><?= escape($address['recipient_name']) ?></strong> <?= $address['is_default']?' · Default':'' ?>
<p><?= escape(implode(', ',array_filter(array_intersect_key($address,ADDRESS_FIELDS)))) ?></p>
<form class="inline" method="post" action="<?= url('actions/accounts/index.php') ?>">
<?= csrfField() ?><input type="hidden" name="id" value="<?= $address['id'] ?>">
<a href="?edit=<?= $address['id'] ?>#editor">Edit</a>
<?php if (!$address['is_default']): ?><button name="action" value="default">Make default</button><?php endif ?>
<button name="action" value="delete" data-delete>Delete</button>
</form></article>
<?php endforeach ?>
<h2 id="editor"><?= $editing?'Edit address':'Add address' ?></h2>
<?php startForm('save'); ?>
<input type="hidden" name="id" value="<?= $editing['id'] ?? 0 ?>">


<?php foreach (ADDRESS_FIELDS as $key=>$length) {
    $optional=in_array($key,['building','postal_code','additional_info','delivery_notes']);
    inputBox($key,ucfirst(str_replace('_',' ',$key)).($optional?' (optional)':''),'text',$editing[$key] ?? '',!$optional,$length);
} ?>
<label><input type="checkbox" name="is_default"> Use as default</label>
<button>Save address</button>
<?php if ($editing): ?><a href="addresses.php">Cancel</a><?php endif ?>
</form>
<?php require __DIR__.'/../../app/views/components/footer.php'; ?>
