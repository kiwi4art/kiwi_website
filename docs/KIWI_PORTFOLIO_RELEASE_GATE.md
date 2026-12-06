# Portfolio pre-deployment gate

1. Configure a distinct staging database and private preview environment with `APP_ENV=staging` and `KIWI_STAGING_NOINDEX=true`. Noindex is not authentication: protect the staging host separately. Install PHP GD with WebP support.
2. Apply migrations only to that database. The release migration does not create sample projects.
3. Apply the Neom Gardens draft only after confirming that the target database is the dedicated staging database:
   - Review: `php artisan kiwi:prepare-neom-draft`
   - Create: `php artisan kiwi:prepare-neom-draft --apply`
   - The command is idempotent, never overwrites an existing record, and leaves the draft unpublished and unfeatured with no fabricated images or claims. Open the project in Filament and add licensed/approved project media and case copy when available. Do not publish a placeholder to pass a gate.
4. Run `php artisan storage:link` if needed. Check that a real cover requested at its public `/storage/portfolio/…webp` URL returns actual image bytes and HTTP 200. The CLI gate checks the filesystem mapping but cannot verify webserver permissions, reverse proxies, or CDN behavior.
5. Before promotion, run `php artisan kiwi:check-release` with the **same database and media** intended for deployment. It is read-only and returns nonzero when any title has a marker (including unpublished projects), any published project has an inactive/missing category or a missing/invalid cover, there are fewer than three valid published projects, or packaging is not a strict majority of all published projects. Halt promotion on nonzero. Do not use synthetic fixtures in deployment data.

This is a portfolio gate, not a replacement for separate SMTP, accessibility, device, and redirects smoke tests. A draft title documents what has been requested; it is not approval to publish the title or client name. A passing command does not deploy anything.
