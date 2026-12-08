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

## Source of truth

Keep **`database/bootstrap/vendor_schema.sql`** current (structure-only mysqldump).

| Action | Flow |
|--------|------|
| **New vendor** | Import `vendor_schema.sql` → feature tables/routines → fill gaps from live `erp_master` |
| **Sync All / Sync one** | 1) Apply `vendor_schema.sql` → live `erp_master` (ADD tables/columns only) 2) Sync `erp_master` → vendor DB(s) (ADD only) |

Sync never drops tables or overwrites row data. It uses a temp DB (`erp_tmp_vendor_schema`) to load the dump, then copies missing structure into `erp_master`.

## Refresh the dump after schema changes

From a good vendor DB (or after you’ve applied ALTERs somewhere):

```bash
mysqldump -u root -p --no-data --routines --triggers erp_client_YOUR_GOOD_VENDOR \
  > database/bootstrap/vendor_schema.sql
```

Then click **Sync All Structures** in Super Admin → Vendors so `erp_master` and all tenants pick up the new columns/tables.

Use `--no-data` only. Do not put INSERT seed rows in `vendor_schema.sql`.

## Bootstrap files

- `feature_tables.sql` / `feature_enforcement.sql` — still applied on every new vendor create (procedures: `check_feature_enabled`, `check_subcategory_enabled`, function: `is_feature_enabled`).
