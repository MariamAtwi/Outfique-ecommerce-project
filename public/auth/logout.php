<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
verifyCsrfToken();
clearIdentity();
redirect('auth/login.php','Signed out.');
