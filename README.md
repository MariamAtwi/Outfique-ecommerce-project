# Outfique

## Accounts on WampServer

1. Start Apache and MySQL. Use PHP 8.2+ with pdo_mysql and mbstring.
2. In phpMyAdmin import database/schema/01_create_database.sql. Select clothing_store_db, then import database/schema/02_create_users.sql. These scripts create missing tables only. Compare any existing tables before import.
3. Copy app/config/local.example.php to app/config/local.php and set the local credentials. The example defaults to Wamp's local root account without a password. Keep local.php untracked. Use a dedicated database user outside local development.
4. Open http://localhost/Outfique-ecommerce-project/public/auth/register.php and register. For a local administrator, change the role of a trusted test account to admin in phpMyAdmin and sign in again.

The public index currently routes to accounts until the storefront is available. The admin index is a guarded placeholder. Keep app and database inaccessible over HTTP. Use public as the web root for deployment. Never expose the local setup to the internet.

## Shared PHP interface

Require app/core/bootstrap.php before output. Use db() for PDO or queryDb($sql, $parameters) for prepared statements. Use url() with a path relative to public. Use escape() for HTML text. Check requireCustomer() or requireAdmin() on every protected route, including actions. Use currentUser() for active identity and role. Include csrfField() in POST forms and call verifyCsrfToken() before changes.

Session user_id references users.id (INT UNSIGNED). Guest cart data in the cart key survives sign-in. Logout and 30 minutes of inactivity clear the session. Persist customer carts separately if needed. Checkout must filter addresses by authenticated user_id and copy delivery details into the order. Add links to orders and wishlist once those routes are implemented.

The CLI smoke test in tests/accounts requires an isolated fresh outfique_test database, a matching local.php, and a loopback PHP server on port 38519 rooted at a disposable project copy. Set OUTFIQUE_TEST=isolated only in that environment. It writes fixture users, addresses and roles.
