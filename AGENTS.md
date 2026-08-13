# AGENTS.md

## Cursor Cloud specific instructions

This repo is **ATHENA**, a French workforce time-tracking / planning web app built on a
**bundled CakePHP 2.10 framework** (`lib/Cake/`) with the application in `app/`. It requires
**PHP 7.4** (the code is not PHP 8 compatible) and **MySQL/MariaDB**.

### Services

There is a single web service (the CakePHP app) plus a MySQL/MariaDB database. No Redis/Memcached/queue
workers are needed (cache engine is `File`). The `app/Console/door.php` / `device.php` scripts and the
`add()` employee flow call an **external ZKBio access-control API** over the network; those calls fail
harmlessly in this sandbox (egress blocked) and the app continues normally — do not treat those curl
errors as a setup problem.

### Runtime prerequisites (already provisioned in the VM snapshot)

- PHP 7.4 CLI + extensions: `mysql, mbstring, gd, curl, xml, intl, mcrypt, bcmath, zip` (via the
  `ppa:ondrej/php` PPA — the distro is Ubuntu 24.04 which has no native PHP 7.4).
- Composer 2.x, MariaDB server.
- The `update script` runs `composer install` and (re)creates the writable `app/tmp` tree.

### Database (NOT in the repo — reverse-engineered)

The repo ships **no SQL schema for the business tables** (only CakePHP helper schemas). A
reverse-engineered dev schema and seed live in `app/Config/Schema/`:

- `app/Config/Schema/dev_reverse_engineered.sql` — all ~36 business tables.
- `app/Config/Schema/dev_seed.sql` — reference data, an admin login, and a sample employee.

Start the DB and (re)load them only if the database is empty (MariaDB is not auto-started on boot):

```
sudo service mariadb start
# one-time DB + user (idempotent):
sudo mysql -e "CREATE DATABASE IF NOT EXISTS cakepointage CHARACTER SET utf8; \
  CREATE USER IF NOT EXISTS 'cake'@'127.0.0.1' IDENTIFIED BY 'cakepass'; \
  GRANT ALL PRIVILEGES ON cakepointage.* TO 'cake'@'127.0.0.1'; FLUSH PRIVILEGES;"
mysql -ucake -pcakepass -h127.0.0.1 cakepointage < app/Config/Schema/dev_reverse_engineered.sql
mysql -ucake -pcakepass -h127.0.0.1 cakepointage < app/Config/Schema/dev_seed.sql
```

`app/Config/database.php` is **gitignored** and must exist (points `default`/`test` at the local
`cake`/`cakepass` MariaDB). It is created during setup; if it is ever missing, recreate it with a
`DATABASE_CONFIG` class whose `default` uses `datasource => 'Database/Mysql'`, host `127.0.0.1`,
login `cake`, password `cakepass`, database `cakepointage`.

Non-obvious DB caveats:
- Passwords are `sha1(Security.salt . plaintext)` where `Security.salt = 'koko'` (`app/Config/core.php`).
  Admin login is **`admin` / `admin123`**.
- Authorization is custom (`AppController::isAuthorized`): a user only sees a `Controller|action` if a
  matching row exists in the `droits` table, and **droits are loaded into the session at login time** —
  after changing `droits` you must log in again. Actions containing an underscore bypass the check.
- The employee list (`/users`) filters `User.archive = 1 AND User.departement_id NOT IN (129,1)`, so a
  new employee only appears if it is active and has a real department. The dev schema defaults
  `users.archive` to 1 so form-created employees show up.

### Run the app (development)

MariaDB must be running first (see above), then serve the webroot with PHP's built-in server:

```
php -S 127.0.0.1:8765 -t app/webroot app/webroot/index.php
```

Open http://127.0.0.1:8765/ (redirects to `/users/login`). Debug mode is on (`core.php` debug=2).

### Lint

phpcs uses the bundled CakePHP standard (old phpcs 1.x — noisy PHP 7.4 deprecation notices, still works):

```
php -d error_reporting=0 app/Vendor/bin/phpcs --config-set installed_paths app/Vendor/cakephp/cakephp-codesniffer
php -d error_reporting=0 app/Vendor/bin/phpcs -p --extensions=php --standard=CakePHP ./lib/Cake
```

### Tests

There are **no application tests** (`app/Test/Case` is empty); the only suite is the bundled CakePHP
core tests. The committed `phpunit/phpunit ^3.7` is **incompatible with PHP 7.4** — as `.travis.yml`
does for PHP 7.x, install PHPUnit 5.7 first, then run via the cake console:

```
composer config policy.advisories.block false        # composer 2.x blocks the old advisory
composer require --dev -W "phpunit/phpunit:~5.7.0"
./lib/Cake/Console/cake test core Utility/Inflector --stderr   # or: core AllTests
```

(The `cake` script needs its executable bit or run it as `sh lib/Cake/Console/cake ...`. Consider
reverting the composer changes afterward to keep the tree clean.)
