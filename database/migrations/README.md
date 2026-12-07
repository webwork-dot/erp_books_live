# Optional CLI migrations (existing DBs)

These PHP migrations are **optional helpers** for patching existing databases via:

```bash
php index.php Erp_admin/Schema_migrations/status
php index.php Erp_admin/Schema_migrations/run
```

**New vendors** do not rely on this folder. They get schema from `database/bootstrap/vendor_schema.sql` (or `erp_master.sql`).

Keep this folder for occasional one-off CLI fixes on live tenants when you choose not to run raw SQL by hand.
