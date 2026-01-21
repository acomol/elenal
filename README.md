# Elenal Website Backup

Backup archive of the WordPress website **www.elenal.co.il**.

## Contents

| File | Description |
|------|-------------|
| `*-db.gz` | Database backup (MySQL dump) |
| `*-plugins.zip` | WordPress plugins |
| `*-themes.zip` | WordPress themes |
| `*-uploads.zip` | Media files (uploads folder) |
| `*-uploads2.zip` | Additional media files |
| `*-others.zip` | Other WordPress files |
| `*-mu-plugins.zip` | Must-use plugins |
| `log.*.txt` | Backup log file |

## Backup Date

2026-01-21

## Restore Instructions

1. Create a new WordPress installation
2. Import the database from `*-db.gz`
3. Extract plugins to `wp-content/plugins/`
4. Extract themes to `wp-content/themes/`
5. Extract uploads to `wp-content/uploads/`
6. Extract mu-plugins to `wp-content/mu-plugins/`
7. Update `wp-config.php` with new database credentials

## Note

Large files (uploads) are stored using Git LFS.
