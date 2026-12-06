# Kiwi4art staging

Use **https://stagging.kiwi4art.com** (exact spelling). Set up HTTPS and password-protect the entire staging host before opening it to browsers. Give staging a separate Laravel `public/` document root, database, app key, and persistent storage. Noindex is not access control. Do not reuse production credentials.

Set these in staging's untracked `.env` alongside its own database credentials:

```dotenv
APP_ENV=staging
APP_DEBUG=false
APP_URL=https://stagging.kiwi4art.com
KIWI_LAUNCH_FRONTEND=true
KIWI_LAUNCH_INDEXABLE=false
KIWI_STAGING_NOINDEX=true
KIWI_PUBLIC_URL=https://stagging.kiwi4art.com
SESSION_SECURE_COOKIE=true
MAIL_MAILER=log
```

Use PHP compatible with `composer.lock`, the database's PDO driver, and GD with WebP support. For first provisioning only, create the staging `.env` and generate its own app key. Do not rotate a previously provisioned staging key. Run:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader
php artisan key:generate # first provisioning only
php artisan optimize:clear
php artisan migrate --force # staging database only
php artisan storage:link
```

Create the authorized Filament user and use `php artisan kiwi:grant-admin USERNAME`. Optional: `php artisan kiwi:prepare-neom-draft --apply` creates an empty private draft. This branch does not ship a database or QA records. Keep mail on log until sandbox SMTP and `KIWI_CONTACT_ADMIN_MAIL` are configured. Start a queue worker for testing notifications with test recipients only.

Check that unauthenticated visitors cannot access staging. Then check home, `/work?filter=packaging`, `/contact`, admin login and `X-Robots-Tag: noindex, nofollow`. A missing case is a real 404; a fresh catalogue starts empty.

Do not deploy this branch to production. `scripts/kiwi-predeploy.sh` is the future production content gate and must pass before production activation; first provisioning of protected staging does not need published projects.
