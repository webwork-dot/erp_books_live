# New-vendor bootstrap

| File | Purpose |
|------|---------|
| `vendor_schema.sql` | Full vendor schema dump (preferred). Create by exporting a current good vendor DB. |
| `feature_tables.sql` | `vendor_features` tables |
| `feature_enforcement.sql` | Stored procedures / function for feature checks |

If `vendor_schema.sql` is missing, the app falls back to `erp_master.sql` next to the app or one folder up.
