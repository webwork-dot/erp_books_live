# Database folder (new-vendor starter)

## Layout

```
database/
  bootstrap/           # Used when creating a NEW vendor database
    vendor_schema.sql  # Preferred full schema dump (optional; see below)
    feature_tables.sql
    feature_enforcement.sql
  archive/             # Old loose .sql patches (reference only — do not run for new vendors)
  migrations/          # Optional CLI helpers for existing DBs (php index.php Erp_admin/Schema_migrations/...)
```

## New vendors (what we maintain)

1. Keep **one** current schema dump:
   - Preferred: `database/bootstrap/vendor_schema.sql`
   - Or: `erp_master.sql` in the app root / parent folder (auto-detected)
2. Create vendor in Super Admin → system copies that dump into the new DB, then adds feature tables/routines and fills any missing tables/columns from the live `erp_master` DB.
3. When you change schema, refresh the dump from a good vendor DB, e.g.:

```bash
mysqldump -u root -p --no-data --routines erp_client_YOUR_GOOD_VENDOR > database/bootstrap/vendor_schema.sql
```

Use `--no-data` only (structure). Do not put INSERT seed rows in `vendor_schema.sql`. New-vendor create already strips INSERTs (except `erp_user_roles`), and schema sync copies tables/columns only — never row data from this file.

## Existing live vendors

Update with SQL commands manually (or CLI migrations if you add them). Sync-all-vendors UI is not the current approach.

## Bootstrap files

- `feature_tables.sql` / `feature_enforcement.sql` — still applied on every new vendor create (procedures: `check_feature_enabled`, `check_subcategory_enabled`, function: `is_feature_enabled`).
