
<?php

require_once __DIR__ . '/../../../app/core/bootstrap.php';

verifyCsrfToken();

try {

    require_once __DIR__ . '/../../../app/modules/catalog/actions/contact_actions.php';

} catch (DomainException $e) {

    redirect('contact.php', $e->getMessage());

}
