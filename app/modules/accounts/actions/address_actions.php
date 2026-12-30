<?php
requireCustomer();
require_once __DIR__.'/../models/AddressModel.php';
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if ($id===false || $id===null) throw new DomainException('Invalid address.');
changeAddress(currentUser()['id'],$action,$id);
redirect('account/addresses.php','Addresses updated.');
