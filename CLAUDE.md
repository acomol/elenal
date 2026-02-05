# CLAUDE.md - AI Assistant Guide for Elenal

## Project Overview

This repository is a **WordPress website backup** for **www.elenal.co.il**, an Israeli senior living consulting and lead generation service (Hebrew: "ייעוץ והכוונה לבתי אבות"). It contains the `wp-content/` directory, a MySQL database dump, and backup archives — but **not** WordPress core files or `wp-config.php`.

**Primary language:** PHP (WordPress)
**Content languages:** Hebrew (primary), Russian (secondary via Polylang)
**Backup date:** 2026-01-21

## Repository Structure

```
elenal/
├── CLAUDE.md                    # This file
├── README.md                    # Project setup documentation
├── .gitattributes               # Git LFS config (*.zip, *.gz)
├── .gitignore                   # Excludes uploads, cache, config, logs
├── database/
│   └── database.sql             # Full MySQL dump (~86MB, prefix: wpug_)
├── wp-content/
│   ├── plugins/                 # 39 plugins (see list below)
│   ├── themes/                  # 5 themes
│   │   ├── woodmart/            # Premium parent theme (active)
│   │   ├── woodmart-child/      # Active child theme (custom code here)
│   │   ├── hello-elementor/     # Minimal Elementor theme
│   │   ├── oceanwp/             # Alternative theme
│   │   └── twentytwentyfour/    # Default WP theme
│   ├── mu-plugins/              # 2 must-use plugins
│   └── languages/               # he_IL and tt_RU locale files
└── backup_*.{zip,gz}            # Original backup archives (Git LFS)
```

## Custom Code (Editable)

These are the only files with project-specific custom code. All other plugin/theme files are third-party and should not be modified directly.

### 1. Leader Integration Plugin

**Path:** `wp-content/plugins/leader-integration/`

A custom plugin that captures leads and sends them to the Leader Lead Management System API (`app.weallleaders.co.il`).

| File | Purpose |
|------|---------|
| `leader-integration.php` | Main plugin file, activation hook, creates `wpug_leader_logs` table |
| `includes/class-leader-api.php` | API client for Leader lead management service |
| `includes/class-leader-settings.php` | WordPress admin settings page (singleton pattern) |
| `includes/class-leader-logger.php` | Database logger for lead submissions with UTM/referrer tracking |
| `includes/class-leader-elementor-action.php` | Elementor form action integration |
| `includes/class-leader-setup-wizard.php` | Initial configuration wizard |

**Key details:**
- Uses singleton pattern for settings management
- Sends leads to `https://app.weallleaders.co.il/index_api/leads`
- Logs all submissions to custom DB table `wpug_leader_logs`
- Integrates with Elementor forms via custom action
- Version: 1.0.0, Author: meame69

### 2. Woodmart Child Theme

**Path:** `wp-content/themes/woodmart-child/`

| File | Purpose |
|------|---------|
| `functions.php` | Custom shortcodes and child theme styles |
| `style.css` | Child theme stylesheet |

**Custom shortcodes defined in `functions.php`:**
- `[rita_echo_wc_sku]` — Displays WooCommerce product SKU (Hebrew label "מק"ט")
- `[rita_product_reviews_shortcode id="..."]` — Renders product reviews by post ID
- Developer watermark function (`__ZGV2Uml0YVJhdmluc2t5`) — Hidden `<h3>` in `wp_head`

### 3. Must-Use Plugins

**Path:** `wp-content/mu-plugins/`

| File | Purpose |
|------|---------|
| `automation-by-installatron.php` | Auto-update management via hosting control panel (26 lines) |
| `elementor-safe-mode.php` | Troubleshooting mode that selectively disables plugins/theme (135 lines) |

## Database

- **Dump location:** `database/database.sql`
- **Table prefix:** `wpug_`
- **Engine:** MySQL 8.0
- **Key custom table:** `wpug_leader_logs` (created by Leader Integration plugin)
- **Site owner:** Single user "Elena"
- **Site URLs stored in:** `wpug_options` table (`siteurl`, `home`)

## Plugin Ecosystem

### By Category

**Page Building:** Elementor, Elementor Pro, Happy Elementor Addons, Premium Addons for Elementor, Lenix Elementor Leads Addon

**Forms & Leads:** Leader Integration (custom), Contact Form 7, CFDB7, WPCf7-Redirect

**Multilingual:** Polylang, Connect Polylang Elementor, Loco Translate

**SEO & Analytics:** Yoast SEO, Google Site Kit, Redirection

**Security:** Wordfence, Akismet, CleanTalk Spam Protect, Really Simple SSL

**Performance:** WP Rocket, NitroPack, Imagify

**Communication:** Click to Chat for WhatsApp, Creame WhatsApp Me

**Utilities:** WP Mail SMTP, Insert Headers & Footers, Header Footer Code Manager, SO CSS, Popup Builder, Duplicate Page, Pojo Accessibility, Classic Editor, Woodmart Core, 10Web Manager, Worker

## Development Setup

1. Install WordPress locally (LocalWP, Docker, XAMPP, etc.)
2. Copy `wp-content/` into the WordPress installation
3. Import `database/database.sql` into MySQL
4. Configure `wp-config.php` with local database credentials
5. Update site URLs:
   ```sql
   UPDATE wpug_options SET option_value = 'http://localhost/elenal'
   WHERE option_name IN ('siteurl', 'home');
   ```

**There is no build system, package manager, test suite, linter, or CI/CD pipeline.** This is a standard WordPress installation managed through the admin dashboard.

## Git Conventions

- **LFS:** Backup archives (`.zip`, `.gz`) are tracked with Git LFS
- **Ignored:** `wp-content/uploads/`, cache directories, `wp-config.php`, `.env`, logs, IDE files
- **Commits:** Use descriptive messages summarizing the change
- **No branching strategy documented** — repository has minimal commit history

## Key Conventions for AI Assistants

1. **Only modify custom code.** Limit edits to the Leader Integration plugin, Woodmart child theme, and mu-plugins. Never modify third-party plugin or theme source files — those should be updated through WordPress admin or Composer.

2. **Respect the database prefix.** All SQL references must use `wpug_` as the table prefix, not the default `wp_`.

3. **WordPress coding standards.** Follow [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/) for any PHP changes:
   - Tabs for indentation (not spaces)
   - Yoda conditions (`if ( 'value' === $var )`)
   - Spaces inside parentheses (`if ( $condition )`)
   - Snake_case for function and variable names

4. **Hebrew content.** The site is primarily in Hebrew (RTL). Text strings in custom code use Hebrew. Be mindful of RTL layout implications.

5. **Security first.** The site handles lead data with PII. Any changes to the Leader Integration plugin must:
   - Sanitize all inputs (`sanitize_text_field()`, `esc_html()`, etc.)
   - Use prepared statements for database queries (`$wpdb->prepare()`)
   - Validate nonces for form submissions
   - Never expose API keys or credentials in client-side code

6. **No `wp-config.php` in repo.** Database credentials and WordPress secrets are excluded from version control. Never commit sensitive configuration.

7. **Elementor dependency.** The site heavily uses Elementor Pro for page building. Custom integrations (like the Leader plugin's Elementor action) must follow Elementor's API patterns.

8. **WooCommerce awareness.** Custom shortcodes in the child theme depend on WooCommerce functions (`$product->get_sku()`, `wc_get_rating_html()`). Ensure WooCommerce is active before calling these.

## Common Tasks

### Adding a new shortcode
Edit `wp-content/themes/woodmart-child/functions.php` and register with `add_shortcode()`.

### Modifying lead capture behavior
Edit files in `wp-content/plugins/leader-integration/includes/`. The API endpoint and field mapping are in `class-leader-api.php`.

### Adding translations
Use Loco Translate plugin via WP admin, or edit `.po`/`.mo` files in `wp-content/languages/`.

### Database changes
Add migration logic in plugin activation hooks (see `leader_integration_activate()` in `leader-integration.php` for the pattern using `dbDelta()`).
