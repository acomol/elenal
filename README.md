# Elenal Website

WordPress website **www.elenal.co.il**.

## Project Structure

```
elenal/
├── wp-content/
│   ├── plugins/          # WordPress plugins
│   ├── themes/           # WordPress themes
│   ├── mu-plugins/       # Must-use plugins
│   └── languages/        # Translations
├── database/
│   └── database.sql      # Database dump
└── backup_*/             # Original backup archives (Git LFS)
```

## Development Setup

1. Install WordPress locally (XAMPP, LocalWP, Docker, etc.)
2. Copy `wp-content/` to your WordPress installation
3. Import `database/database.sql` into MySQL
4. Update `wp-config.php` with database credentials
5. Update site URLs in database if needed:
   ```sql
   UPDATE wp_options SET option_value = 'http://localhost/elenal' WHERE option_name IN ('siteurl', 'home');
   ```

## Git Workflow

```bash
# Pull latest changes
git pull

# Make changes to themes/plugins

# Commit changes
git add .
git commit -m "Description of changes"
git push
```

## Notes

- Media files (`wp-content/uploads/`) are excluded from Git (too large)
- Original backup archives are stored with Git LFS
- Database dump is included for reference/restore

## Backup Date

2026-01-21
