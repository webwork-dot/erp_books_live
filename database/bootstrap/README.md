# New-vendor bootstrap

| File | Purpose |
|------|---------|
| `vendor_schema.sql` | Structure-only vendor schema dump (`mysqldump --no-data`). No INSERT seed data. |
| `feature_tables.sql` | `vendor_features` tables |
| `feature_enforcement.sql` | Stored procedures / function for feature checks |

If `vendor_schema.sql` is missing, the app falls back to `erp_master.sql` next to the app or one folder up.
