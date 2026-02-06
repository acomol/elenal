# CLAUDE.md

Guide for AI assistants working on the Elenal website repository.

## Project Overview

This is a **WordPress website backup** for **www.elenal.co.il**, an elderly care consulting/guidance service in Israel. The site is built in **Hebrew** (RTL) with partial Russian (Tatar) support.

**Stack:** WordPress 6.6.2 | PHP 7.4.33 (LiteSpeed) | MySQL 8.0.44 | Woodmart theme + Elementor

## Repository Structure

```
elenal/
├── CLAUDE.md                    # This file
├── README.md                    # Project overview and setup
├── .gitignore                   # Excludes uploads, cache, secrets
├── .gitattributes               # Git LFS for .zip and .gz files
├── database/
│   └── database.sql             # WordPress DB dump (UpdraftPlus, table prefix: wpug_)
├── wp-content/
│   ├── themes/
│   │   ├── woodmart/            # Parent theme (Woodmart e-commerce)
│   │   ├── woodmart-child/      # Active child theme (custom code lives here)
│   │   ├── hello-elementor/     # Elementor minimal theme
│   │   ├── oceanwp/             # OceanWP theme
│   │   └── twentytwentyfour/    # WordPress default theme
│   ├── plugins/                 # 39 installed plugins (see Key Plugins below)
│   ├── mu-plugins/              # Must-use plugins (auto-loaded by WordPress)
│   │   ├── automation-by-installatron.php  # Disables WP auto-updates
│   │   └── elementor-safe-mode.php         # Elementor troubleshooting mode
│   └── languages/               # Translations (he_IL, tt_RU)
└── backup_*/                    # Original backup archives (Git LFS pointers)
```

## Custom Code Location

Nearly all custom code lives in the **child theme**: `wp-content/themes/woodmart-child/`

### `functions.php` - Custom Functions

| Function | Type | Purpose |
|----------|------|---------|
| `woodmart_child_enqueue_styles()` | Action (wp_enqueue_scripts) | Enqueues child theme stylesheet |
| `rita_echo_wc_sku()` | Shortcode `[rita_echo_wc_sku]` | Displays WooCommerce product SKU in Hebrew |
| `rita_product_reviews_shortcode()` | Shortcode `[rita_product_reviews_shortcode id="X"]` | Renders product reviews for a given product ID |
| `__ZGV2Uml0YVJhdmluc2t5()` | Action (wp_head) | Developer watermark (base64: "devRitaRavinsky") |

### `style.css` - Custom Styles

- Imports Google Fonts "Assistant" family (weights 300-800) for Hebrew typography
- Child theme of `woodmart` (Template: woodmart)

## Key Plugins

| Plugin | Purpose |
|--------|---------|
| **elementor** / **elementor-pro** | Visual page builder (primary content editing tool) |
| **woodmart-core** | Woodmart theme core functionality |
| **polylang** | Multilingual support (Hebrew + Russian) |
| **connect-polylang-elementor** | Bridge between Polylang and Elementor |
| **wordpress-seo** (Yoast) | SEO optimization |
| **wordfence** | Security and firewall |
| **wp-rocket** | Caching and performance |
| **updraftplus** | Automated backups |
| **contact-form-7** | Contact forms |
| **contact-form-cfdb7** | Form submission database storage |
| **wpcf7-redirect** | Post-submission redirects for CF7 |
| **click-to-chat-for-whatsapp** / **creame-whatsapp-me** | WhatsApp integration |
| **wp-mail-smtp** | Outgoing email SMTP configuration |
| **pojo-accessibility** | WCAG accessibility compliance |
| **really-simple-ssl** | SSL/HTTPS management |
| **cleantalk-spam-protect** | Anti-spam |
| **redirection** | URL redirects and 404 monitoring |
| **popup-builder** | Popup creation |
| **imagify** | Image optimization |
| **google-site-kit** | Google Analytics/Search Console |
| **leader-integration** / **lenix-elementor-leads-addon** | CRM and lead capture |

## Development Setup

1. Install WordPress locally (LocalWP, XAMPP, Docker, etc.)
2. Copy `wp-content/` into your WordPress installation
3. Import `database/database.sql` into MySQL
4. Configure `wp-config.php` with your local DB credentials
5. Update site URLs:
   ```sql
   UPDATE wpug_options SET option_value = 'http://localhost/elenal'
     WHERE option_name IN ('siteurl', 'home');
   ```

**Note:** The table prefix is `wpug_` (not the default `wp_`).

## Conventions and Patterns

### WordPress Coding Patterns
- Use WordPress hooks: `add_action()`, `add_filter()`, `add_shortcode()`
- Child theme `functions.php` is the entry point for custom PHP
- Shortcodes follow the pattern: register with `add_shortcode('name', 'callback')`, callback returns HTML string
- Enqueue scripts/styles via `wp_enqueue_scripts` action (child theme uses priority `10010`)

### Naming Conventions
- Custom functions use `rita_` prefix (original developer namespace)
- WordPress table prefix: `wpug_`
- Theme text domain: `woodmart`

### RTL / Hebrew
- The site is Hebrew-first (RTL layout)
- Font: "Assistant" from Google Fonts
- Any new CSS must account for RTL direction
- Hebrew strings appear directly in PHP (e.g., `'מק"ט: '` for "SKU:")

### Security Considerations
- `wp-config.php`, `.env`, and `.htaccess` are gitignored (contain secrets)
- Never commit database credentials or API keys
- Wordfence provides security monitoring
- Auto-updates are disabled (managed by Installatron)

## Git Workflow

### What's in the Repo
- `wp-content/` (themes, plugins, mu-plugins, languages)
- `database/database.sql` (DB structure dump)
- Backup archives tracked via Git LFS

### What's Excluded (.gitignore)
- `wp-content/uploads/` - media files (too large)
- Cache directories (`cache/`, `nitropack/`, `wp-rocket-config/`)
- Security logs (`wflogs/`)
- Config files (`wp-config.php`, `.htaccess`, `.env`)
- IDE/OS files (`.idea/`, `.vscode/`, `.DS_Store`)

### Git LFS
`.zip` and `.gz` files are tracked with Git LFS. Ensure Git LFS is installed before cloning.

## No Build System

This is a standard WordPress installation. There is:
- No npm/yarn/package.json
- No webpack or bundler
- No automated test suite
- No CI/CD pipeline
- No linting configuration

Changes are made directly to PHP/CSS files and take effect immediately in a WordPress environment.

## Database

- **Dump tool:** UpdraftPlus v1.26.1
- **Table prefix:** `wpug_`
- **DB name:** `elenalco_db`
- **Backup date:** 2026-01-21
- The dump in `database/database.sql` contains table structures; some content tables may be partial

## Making Changes

1. **Theme customizations** go in `wp-content/themes/woodmart-child/`
2. **New shortcodes** should be added to `wp-content/themes/woodmart-child/functions.php` using the `rita_` prefix
3. **Plugin changes** should avoid modifying plugin source directly (updates will overwrite them); use hooks in the child theme instead
4. **Database changes** should be exported and committed as an updated `database/database.sql`
5. **Never commit** `wp-config.php`, `.htaccess`, credentials, or upload directories
