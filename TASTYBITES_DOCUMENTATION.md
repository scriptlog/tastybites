# TastyBites Theme — User & Developer Guide

**Version:** 1.2.1 | **Last Updated:** September 16, 2026

> **TastyBites** is a food blogging theme for Blogware/Scriptlog CMS. It features a warm red-and-mint color palette, Google Fonts (Playfair Display + Poppins), full i18n support (7 languages), password-protected posts, AJAX search, GDPR cookie consent, and a comprehensive download system.

---

## Table of Contents

1. [Theme Evaluation](#1-theme-evaluation)
2. [Quick Start for Users](#2-quick-start-for-users)
3. [Theme Architecture](#3-theme-architecture)
4. [Template Reference](#4-template-reference)
5. [Asset Management](#5-asset-management)
6. [Internationalization (i18n)](#6-internationalization-i18n)
7. [Known Issues & Roadmap](#7-known-issues--roadmap)
8. [Developer Enhancement Guide](#8-developer-enhancement-guide)
9. [Fix Log](#9-fix-log)

---

## 1. Theme Evaluation

### 1.1 General Assessment

| Dimension | Rating | Notes |
|-----------|--------|-------|
| **Template Coverage** | ✅ Complete (24/24) | All required templates present |
| **Security** | ✅ Strong | SCRIPTLOG guards, `htmlout()`, CSRF, htmLawed, `defined()` checks |
| **Accessibility** | ✅ Premium | ARIA labels, `sr-only`, semantic HTML5, `aria-live` regions |
| **i18n** | ✅ Full | 7 languages, `t()` with parameter interpolation, browser detection |
| **Responsiveness** | ✅ Full | Bootstrap 4 grid, mobile breakpoints |
| **Performance** | ✅ Good | Minified assets, lazy loading, CSP-compliant stylesheet links, Google Fonts |
| **Asset Minification** | ✅ Complete | `.min.css`/`.min.js` for all assets |
| **Password Protection** | ✅ Complete | AES-256-CBC + bcrypt, rate limiting, AJAX unlock |
| **Download System** | ✅ Complete | UUID links, expiration, copy-to-clipboard |
| **Search** | ✅ Complete | AJAX sidebar + hero search + standalone results page |
| **Cookie Consent** | ✅ Complete | GDPR-compliant, Accept/Reject/Learn More |
| **Navigation** | ✅ Fixed | Local `theme_navigation()` fallback in `functions-nav.php` (guarded, same `items`/`parents` shape as the global); footer menu items from database |
| **Placeholders** | ✅ Fixed | All external URLs replaced with inline SVGs (brand wordmark / 🍽 emoji) |
| **Listing Consistency** | ✅ Fixed (Aug 2026) | `category.php`, `archive.php`, `blog.php`, `tag.php` share byte-identical card markup + `archive-header` |
| **Author Priority** | ✅ Fixed | All files prefer `user_fullname` over `user_login` |
| **i18n Gaps** | ✅ Fixed | 6 search keys added to `en.json` |
| **Layout** | ✅ Fixed | `blog.php` nested containers flattened |

### 1.2 File Inventory

| File | Status | Notes |
|------|--------|-------|
| `theme.ini` | ✅ Complete | Metadata set |
| `functions.php` | ✅ Complete | Bootstrap for helper modules (see below) |
| `functions-i18n.php` | ✅ Complete | `t()`, locale detection, language switcher helpers |
| `functions-nav.php` | ✅ Complete | Navigation, menus, breadcrumbs |
| `functions-post.php` | ✅ Complete | Post/listing helpers, `theme_text()`, `theme_escape_title()` |
| `functions-media.php` | ✅ Complete | Image/media helpers |
| `functions-comments.php` | ✅ Complete | `render_comments_section()`, comment helpers |
| `partials/comments.php` | ✅ Complete | Shared comments section partial (included by `functions-comments.php`) |
| `header.php` | ✅ Complete | Navigation, CSP-compliant CSS links, language switcher |
| `footer.php` | ✅ Complete | Scripts, cookie consent, footer nav |
| `home.php` | ✅ Complete | Hero, latest posts, gallery |
| `single.php` | ✅ Premium | 404 guard, protected posts, a11y, comment form |
| `page.php` | ✅ Fixed | 404 guard, inline SVG placeholder, author priority |
| `sidebar.php` | ✅ Complete | Search, latest, categories, archives, tags |
| `category.php` | ✅ Premium | Header, SVG placeholder, i18n, a11y |
| `archive.php` | ✅ Premium | Header, SVG placeholder, i18n, a11y |
| `archives.php` | ✅ Premium | Year-grouped, permalink-aware, i18n |
| `tag.php` | ✅ Fixed | Archive header (tag slug h1), shared card markup, empty state |
| `blog.php` | ✅ Fixed | Archive header (`blog.title`), shared card markup, empty state |
| `search.php` | ✅ Complete | AJAX + server-side rendering |
| `404.php` | ✅ Complete | i18n, back-to-home |
| `privacy.php` | ✅ Complete | Database-driven, theme-tokens, a11y |
| `download.php` | ✅ Complete | File info, copy link, expiration |
| `download_file.php` | ✅ Complete | Secure download delivery |
| `cookie-consent.php` | ✅ Complete | GDPR-compliant |
| `render-comments.php` | ⚠️ Legacy | Dead code — defines a guarded duplicate of `render_comments_section()` but is never included; `functions-comments.php` wins |
| `index.php` | ✅ Complete | Empty guard file |
| `lang/en.json` | ✅ Complete | 102 keys (source of truth) |
| `lang/{ar,zh,fr,ru,es,id}.json` | ✅ Complete | Full parity with `en.json` (13 search/archive/category/posted_on keys added Sept 2026) + legacy keys |

### 1.3 Design Tokens

Defined in `assets/css/style.css:root`:

| Token | Value | Usage |
|-------|-------|-------|
| `--primary-color` | `#e63946` | Red accent, buttons, links, headings |
| `--secondary-color` | `#f1faee` | Mint background |
| `--accent-color` | `#a8dadc` | Pale blue, subtle highlights |
| `--dark-color` | `#1d3557` | Deep navy text |
| `--shadow-sm` | `0 2px 10px rgba(0,0,0,0.1)` | Cards |
| `--shadow-md` | `0 5px 15px rgba(0,0,0,0.1)` | Hover states |
| `--shadow-lg` | `0 10px 25px rgba(0,0,0,0.15)` | Elevated |

---

## 2. Quick Start for Users

### 2.1 Installation

1. **Admin Panel** → **Appearance** → **Themes**
2. Click **Activate** on the "TastyBites" theme card
3. Visit the homepage to verify rendering

### 2.2 Setting Up Navigation Menus

1. **Admin Panel** → **Appearance** → **Menus**
2. Create menu items with `menu_visibility`:
   - `public` — appears in the top navigation bar
   - `footer` — appears in the footer Quick Links column
3. Order by drag-and-drop (lower `menu_sort` = higher position)

### 2.3 Adding Footer Social Links

Edit `footer.php` lines 52-56 to replace `#` with your social URLs:

```php
<a href="https://facebook.com/yourpage" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
```

### 2.4 Customizing the Color Palette

Edit CSS custom properties in `assets/css/style.css` lines 6-18. After modifying, regenerate minified files:

```bash
php tmp/minify.php
```

### 2.5 Changing the Hero Fallback Image

In `home.php` line 21, replace the Unsplash URL with your preferred fallback:

```php
'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1920&q=80'
```

### 2.6 Managing Translations

Edit JSON files in `public/themes/tastybites/lang/`. Each file follows this structure:

```json
{
  "nav.home": "Home",
  "nav.blog": "Blog",
  "sidebar.search.title": "Search"
}
```

### 2.7 Supported Languages

| Code | Language | Direction | File |
|------|----------|-----------|------|
| en | English | LTR | `lang/en.json` |
| ar | العربية | RTL | `lang/ar.json` |
| zh | 中文 | LTR | `lang/zh.json` |
| fr | Français | LTR | `lang/fr.json` |
| ru | Русский | LTR | `lang/ru.json` |
| es | Español | LTR | `lang/es.json` |
| id | Bahasa Indonesia | LTR | `lang/id.json` |

---

## 3. Theme Architecture

### 3.1 Request Flow

```
Request → Dispatcher → validates content (404 check) → loads theme:
  1. call_theme_header()   → header.php (HTML head, nav, CSS)
  2. call_theme_content()  → home.php / single.php / page.php / etc.
  3. call_theme_footer()   → footer.php (scripts, close tags, cookie banner)
```

> **CRITICAL**: Never include `call_theme_header()` or `call_theme_footer()` in template files — they are handled automatically.

### 3.2 Template Hierarchy

| Route | Template | Dependencies |
|-------|----------|-------------|
| `/` (home) | `home.php` | `functions.php`, `header.php`, `footer.php` |
| `/post/{id}/{slug}` | `single.php` | `functions.php`, `sidebar.php`, `render-comments.php` |
| `/page/{slug}` | `page.php` | `functions.php`, `sidebar.php` |
| `/category/{slug}` | `category.php` | `functions.php`, `sidebar.php` |
| `/tag/{tag}` | `tag.php` | `functions.php`, `sidebar.php` |
| `/archive/{mm}/{yyyy}` | `archive.php` | `functions.php`, `sidebar.php` |
| `/archives` | `archives.php` | `functions.php`, `sidebar.php` |
| `/blog*` | `blog.php` | `functions.php`, `sidebar.php` |
| `/{keyword}` (search) | `search.php` | `functions.php`, `sidebar.php` |
| `/privacy` | `privacy.php` | `functions.php` |
| `/download/{identifier}` | `download.php` | `functions.php` |
| `/download/{identifier}/file` | `download_file.php` | Bypasses header/footer |
| 404 | `404.php` | `functions.php` |

### 3.3 Dependency Graph

```
header.php
  └── functions.php (required at top)
       ├── functions-i18n.php
       ├── functions-nav.php
       ├── functions-post.php   → theme_text(), theme_escape_title()
       ├── functions-media.php
       └── functions-comments.php
            └── partials/comments.php (ob_start()/ob_get_clean() capture)

Template (home.php, single.php, etc.)
  └── sidebar.php (included in archive templates)
       └── functions.php (already loaded)

footer.php
  └── cookie-consent.php (conditional include)
```

### 3.4 Key Global Functions Available

Provided by `functions.php` (with `function_exists()` guards for safe coexistence with the blog theme):

| Category | Functions |
|----------|-----------|
| **i18n** | `t()`, `locale_url()`, `get_locale()`, `available_locales()`, `get_language_name()`, `language_switcher()` |
| **Locale** | `detect_browser_locale()`, `is_rtl()`, `get_html_dir()`, `get_default_locale()`, `is_locale_prefix_enabled()` |
| **Content** | `featured_post()`, `get_slideshow()`, `sticky_page()`, `random_posts()`, `latest_posts()` |
| **Template** | `retrieve_blog_posts()`, `retrieve_detail_post()`, `posts_by_archive()`, `archive_index()` |
| **Single** | `posts_by_tag()`, `searching_by_tag()`, `posts_by_category()`, `retrieve_page()` |
| **Comments** | `total_comment()`, `block_csrf()`, `render_comments_section()` |
| **Navigation** | `front_navigation()`, `convert_menu_link()`, `link_tag()`, `link_topic()` |
| **Category** | `retrieves_topic_simple()`, `retrieves_topic_prepared()`, `format_topics()`, `sidebar_topics()` |
| **Tags** | `retrieve_tags()`, `link_tag()` |
| **Archives** | `retrieve_archives()`, `posts_by_archive()`, `archive_index()` |
| **Gallery** | `display_galleries()` |
| **Download** | `get_download_page_data()` |
| **Utility** | `htmlout()`, `make_date()`, `nothing_found()`, `retrieve_site_url()` |
| **Navigation** | `previous_post()`, `next_post()` |

Global functions (from `lib/utility/`):
| Function | Source | Purpose |
|----------|--------|---------|
| `theme_navigation()` | `lib/utility/theme-navigation.php` | Menu retrieval by visibility + locale |
| `app_url()` | `lib/utility/app-info.php` | Site base URL |
| `app_sitename()` | `lib/utility/app-info.php` | Site name from settings |
| `app_tagline()` | `lib/utility/app-info.php` | Site tagline from settings |
| `permalinks()` | `lib/utility/permalinks.php` | URL generation |
| `is_permalink_enabled()` | `lib/utility/permalinks.php` | Permalink status check |
| `rewrite_status()` | `lib/utility/permalinks.php` | Rewrite engine status |
| `theme_dir()` | `lib/utility/theme-caller.php` | Theme directory URL |
| `invoke_frontimg()` | `lib/utility/invoke-frontimg.php` | Featured image HTML |
| `invoke_responsive_image()` | `lib/utility/invoke-responsive-image.php` | Responsive `<picture>` element |
| `invoke_gallery_image()` | `lib/utility/invoke-responsive-image.php` | Gallery image with lazy loading |
| `invoke_webp_image()` | `lib/utility/invoke-webp-image.php` | WebP URL with JPEG fallback |
| `htmLawed()` | `lib/vendor/htmLawed/htmLawed.php` | HTML sanitization |
| `escape_html()` | `lib/utility/escape-html.php` | HTML escaping |
| `safe_html()` | `lib/utility/safe-html.php` | Safe HTML output |
| `db_prepared_query()` | `lib/utility/db-mysqli.php` | Prepared database queries |
| `db_instance()` | `lib/utility/db-mysqli.php` | Database connection instance |

### 3.5 Permalink-Aware URL Patterns

All archive templates handle both URL schemes:

| Scheme | Post URL | Page URL | Category URL | Archive URL |
|--------|----------|----------|--------------|-------------|
| **SEO-friendly** | `/post/{id}/{slug}` | `/page/{slug}` | `/category/{slug}` | `/archive/{mm}/{yyyy}` |
| **Query string** | `?p={id}` | `?pg={id}` | `?cat={id}` | `?a={yyyymm}` |

Use `permalinks($id)['post']` / `permalinks($id)['page']` / `permalinks($id)['cat']` / `permalinks($id)['archive']` — the system auto-selects the correct format based on `is_permalink_enabled()`.

---

## 4. Template Reference

### 4.1 home.php — Hero Section

The hero section displays:
- Background image from the featured headline post (or Unsplash fallback)
- Gradient overlay (`rgba(29,53,87,0.8)`)
- Site welcome text
- AJAX search form with `#hero-search-form` and `#hero-search-results`
- Debounced keystroke search (300ms) + submit handler

### 4.2 single.php — Post Detail

Features:
- **404 guard**: Validates post exists before rendering (lines 12-20)
- **Protected posts**: Password form with AJAX unlock, rate limiting (5 attempts/15 min/IP)
- **Content sanitization**: Double `html_entity_decode()`, inline style stripping via regex, `htmLawed()` with `deny_attribute`
- **Author**: Prefers `user_fullname`, falls back to `user_login`
- **Date**: Shows `post_date` (published), not `post_modified`
- **SEO**: `<a rel="bookmark">` with `fa-link` on title
- **Comments**: Full form with CSRF, side-by-side name/email, CTA submit button; list rendered via shared `partials/comments.php`
- **Post navigation**: `previous_post()` / `next_post()` with icons — nav markup renders **only when at least one adjacent post exists** (prevents stray empty-nav borders)

### 4.3 page.php — Static Page

Structure:
- Featured image with responsive support
- Author display, date, tags
- **404 guard**: Validates page exists before rendering (same pattern as `single.php`)

### 4.4 category.php, archive.php, blog.php, tag.php — Archive Templates

Shared structure (byte-identical card region across all four):
- `.archive-header` with `h1` and post count
- 2-column post grid (`.col-xl-6`)
- Card-style posts with hover lift
- Responsive images via `invoke_responsive_image()`
- SVG data URI placeholder (no external requests)
- Empty state widget with icon and `t('archive.empty')`
- Pagination with `aria-label`
- Permalink-aware URLs
- i18n via `t()` for all user-facing strings

### 4.5 archives.php — Archive Index

Features:
- Year-grouped layout
- Month names with post count badges
- Permalink-aware links (`/archive/{mm}/{yyyy}` or `?a={yyyymm}`)
- Singular/plural with `t('archive.post')` / `t('archive.posts')`

### 4.6 tag.php — Tag Archive

Same design as category/archive pages (byte-identical card markup):
- `.archive-header` with the tag slug as `h1` + post count
- 2-column card grid, inline SVG placeholder, sr-only icon labels
- Empty-state widget; pagination only when links exist
- Uses `posts_by_tag()` from `FrontContentModel`

### 4.7 blog.php — Blog Listing

Full blog post listing, same shared card design as category/tag/archive:
- `.archive-header` with `t('blog.title')` + post count
- Cards via `retrieve_blog_posts()`, empty state, conditional pagination

### 4.8 sidebar.php — Widgets

| Widget | Function | Section |
|--------|----------|---------|
| Search | AJAX via `/api/v1/search` | `.widget.search` |
| Latest Posts | `latest_posts(5, 'sidebar')` | `.widget.latest-posts` |
| Categories | `sidebar_topics()` | `.widget.categories` |
| Archives | `retrieve_archives()` | `.widget.categories` (2nd) |
| Tags | `retrieve_tags()` | `.widget.tags` |

### 4.9 search.php — Search Results

Supports:
- Server-side rendering from `SearchController` globals (`$search_results`, `$search_keyword`)
- AJAX fallback via `/api/v1/search` with fetch API
- Dual-mode: inline results + standalone page
- Input for query refinement

### 4.10 download.php — File Download

Features:
- File type detection with appropriate Font Awesome icon
- File info metadata (name, type, size)
- Download button with UUID-based URL
- Copy-to-clipboard with clipboard API + fallback
- Expiration countdown
- Optional support section

### 4.11 privacy.php — Privacy Policy

Sources from database (`PrivacyPolicyDao`) with locale-aware fallback:
- `findByLocale($currentLocale)` → `findDefault()` → static fallback content
- Theme-token styling (no external fonts)
- Entrances animation via `privacyFadeInUp`

### 4.12 404.php — Error Page

- Centered layout with `t('404.title')` and `t('404.message')`
- Back-to-Home button
- `role="alert"` and `aria-live="assertive"`

### 4.13 cookie-consent.php — GDPR Banner

- Hidden by default (`cookie-consent-banner.hidden`)
- JavaScript controls visibility based on consent cookie
- API endpoint for consent management
- Accept / Reject / Learn More buttons with ARIA labels

---

## 5. Asset Management

### 5.1 CSS Files (8 stylesheets + minified twins)

| File | Purpose | Load |
|------|---------|------|
| `style.css` / `.min.css` | Main theme styles | Plain `<link rel="stylesheet">` |
| `custom.css` / `.min.css` | Overrides, password-protected posts, language switcher, listing footer spacing | Same |
| `comment.css` / `.min.css` | Comment section | Same |
| `cookie-consent.css` / `.min.css` | Cookie banner | Same |
| `privacy.css` / `.min.css` | Privacy page | Same |
| `not-found.css` / `.min.css` | 404 page | Same |
| `fonts.css` / `.min.css` | Google Fonts `@import` | Same |
| `rtl.css` / `.min.css` | RTL overrides | Conditional on `is_rtl()` |

> **CSP note (Aug 2026):** Stylesheets are loaded as plain `<link rel="stylesheet">` tags. The old `media="print" onload="this.media='all'"` async pattern was removed because the security hardening (`lib/utility/secure-http-headers.php`) sets `script-src-attr 'none'`, which blocked inline `onload` handlers and left the theme unstyled (white page). See Fix Log #64.

### 5.2 JS Files (13 files)

| File | Purpose | Load |
|------|---------|------|
| `vendor/jquery/jquery.min.js` | DOM foundation | Synchronous (required first) |
| `vendor/popper.js/umd/popper.min.js` | Bootstrap positioning | `defer` |
| `vendor/bootstrap/js/bootstrap.min.js` | UI components | `defer` |
| `front.min.js` | Core frontend logic | `defer` |
| `search.min.js` | AJAX search | `defer` |
| `unlock-post.min.js` | Protected post unlock | `defer` |
| `comment-submission.min.js` | AJAX comments | `defer` |
| `load-comment.min.js` | Dynamic comment loading | `defer` |
| `cookie-consent.min.js` | Cookie consent | `defer` |
| `rtl.min.js` | RTL support | Conditional on `is_rtl()` |
| `vendor/@fancyapps/fancybox/jquery.fancybox.min.js` | Gallery lightbox | `defer` |
| `vendor/jquery.cookie/jquery.cookie.js` | Cookie utilities | `defer` |
| `vendor/jquery.marquee/jquery.marquee.min.js` | Marquee animation | `defer` |

### 5.3 Vendor Libraries (7 directories)

| Library | Location | Used For |
|---------|----------|----------|
| Bootstrap 4 | `vendor/bootstrap/` | Grid, components, responsive |
| jQuery 3 | `vendor/jquery/` | DOM, AJAX |
| Font Awesome 4 | `vendor/font-awesome/` | Icons |
| Fancybox 3 | `vendor/@fancyapps/fancybox/` | Lightbox |
| Popper.js | `vendor/popper.js/` | Dropdown positioning |
| jQuery Cookie | `vendor/jquery.cookie/` | Cookie management |
| jQuery Marquee | `vendor/jquery.marquee/` | Text animation |

### 5.4 Minification

After modifying source CSS/JS:

```bash
php tmp/minify.php
```

This regenerates all `*.min.css` and `*.min.js` files across all themes.

---

## 6. Internationalization (i18n)

### 6.1 Architecture

```
t(key, params)
  ├── detect_browser_locale() → session → cookie → Accept-Language → 'en'
  ├── load_theme_translations(locale) → lang/{locale}.json (cached)
  ├── load_theme_translations('en') → lang/en.json (cached fallback, loaded whenever locale != 'en')
  └── parameter interpolation (%key%) via str_replace()
```

> **Fallback behavior:** a key missing from the active locale falls back to `en.json`; if still missing, the raw key is returned.

### 6.2 Translation Key Namespace Convention

```
namespace.key          →  "sidebar.search.title"
namespace.sub.key      →  "cookie_consent.buttons.accept"
```

### 6.3 Available Keys (en.json, 102 entries)

| Prefix | Example Keys |
|--------|-------------|
| `nav.*` | `nav.home`, `nav.blog`, `nav.categories`, `nav.author`, `nav.posted_on` |
| `form.*` | `form.name.label`, `form.email.label`, `form.password` |
| `blog.*` | `blog.title`, `blog.latest`, `blog.no_posts` |
| `home.*` | `home.hero.discover_more`, `home.latest_posts.title` |
| `sidebar.*` | `sidebar.search.title`, `sidebar.latest_posts.title`, `sidebar.categories.title` |
| `single.*` | `single.comment.leave_reply`, `single.comment.submit` |
| `archive.*` | `archive.title`, `archive.posts_count`, `archive.browse_all`, `archive.post`, `archive.posts` |
| `category.*` | `category.title`, `category.uncategorized`, `category.posts_count` |
| `cookie_consent.*` | `cookie_consent.banner.title`, `cookie_consent.buttons.accept` |
| `privacy.*` | `privacy.page_title`, `privacy.last_updated`, `privacy.information_we_collect` |
| `404.*` | `404.title`, `404.message`, `404.back_home` |
| `footer.*` | `footer.powered_by`, `footer.navigation.aria_label` |
| `protected.*` / `visibility.*` | `protected.post.description`, `visibility.password` |
| `button.*` / `status.*` | `button.unlock`, `status.loading` |
| `pagination.*` | `pagination.navigation` |

### 6.4 Language Switcher Behavior

Located in `header.php` (lines 86-143) with an inline button in the navbar:

- **Permalinks disabled**: `?switch-lang={code}&redirect={current_url}`
- **Permalinks enabled**: `locale_url(current_url, code)` — adds locale prefix for non-default languages

The `language_switcher()` function in `functions.php` provides the same logic as a reusable helper.

---

## 7. Known Issues & Roadmap

### 7.1 Confirmed Issues

| # | Severity | File | Issue | Status |
|---|----------|------|-------|--------|
| 1 | 🔴 Medium | `en.json` | Missing `search.*` translation keys: `search.title`, `search.found_results`, `search.no_results`, `search.read_more`, `search.try_different_keywords`, `search.enter_keyword` will show raw keys as English fallback | ✅ Fixed (756e0c95) |
| 2 | 🟡 Minor | `tag.php:43` | Author prefers `user_login` over `user_fullname` (inconsistent) | ✅ Fixed |
| 3 | 🟡 Minor | `blog.php:28` | Author prefers `user_login` over `user_fullname` (inconsistent) | ✅ Fixed |
| 4 | 🟡 Minor | `page.php:10-16` | Author overwrites `user_fullname` with `user_login` (inconsistent) | ✅ Fixed |
| 5 | 🟡 Minor | `page.php:36` | Uses external placeholder URLs | ✅ Fixed (inline SVG) |
| 6 | 🟡 Minor | `tag.php:49` | Uses external placeholder URLs | ✅ Fixed (inline SVG) |
| 7 | 🟡 Minor | `blog.php:34` | Uses external placeholder URLs | ✅ Fixed (inline SVG) |
| 8 | 🟡 Minor | `blog.php:13-16` | Nested/duplicate containers within `<main>` | ✅ Fixed |
| 9 | 🟡 Minor | `page.php` | Missing 404 guard | ✅ Fixed |
| 10 | 🟢 Low | `functions-nav.php` | No local `theme_navigation()` definition (relied on global fallback) | ✅ Fixed (guarded local in `functions-nav.php`) |

### 7.2 Enhancement Roadmap

| Phase | Items | Priority |
|-------|-------|----------|
| **Phase 1** | Fix missing `en.json` search keys (#1) | ✅ Done (756e0c95) |
| **Phase 2** | Fix author priority in `tag.php`, `blog.php`, `page.php` (#2, #3, #4) | ✅ Done |
| **Phase 3** | Replace external placeholders with inline SVGs (#5, #6, #7) | ✅ Done |
| **Phase 4** | Fix `blog.php` nested containers (#8) | ✅ Done |
| **Phase 5** | Add 404 guard to `page.php` (#9) | ✅ Done |
| **Phase 6** | Add local `theme_navigation()` to `functions-nav.php` (#10) | ✅ Done |
| **Phase 7** | Add missing translation keys across all 7 `lang/*.json` files | ✅ Done |

---

## 8. Developer Enhancement Guide

### 8.1 Coding Standards

```php
// 1. Always guard against direct access
defined('SCRIPTLOG') || die('Direct access not permitted');

// 2. Escape all output
<?= htmlout($variable); ?>

// 3. Sanitize content with HTML
<?= htmLawed($content, ['deny_attribute' => 'style,onclick', 'keep_bad' => 0]); ?>

// 4. Use CSRF on forms
<?= block_csrf(); ?>

// 5. Use i18n for user-facing strings
<?= t('nav.home'); ?>
<?= t('archive.title', ['month' => $month, 'year' => $year]); ?>
```

### 8.2 Adding a New Template

1. Create the file (e.g., `sitemap.php`)
2. Use the standard opening guard
3. Do NOT include `call_theme_header()` or `call_theme_footer()`
4. Add route to `lib/core/Bootstrap.php` (core file, not theme)

### 8.3 Adding a New Translation Key

1. Add to `lang/en.json`:
```json
"mymodule.greeting": "Hello, %name%!"
```
2. Add to all 6 other `lang/*.json` files
3. Use in templates:
```php
<?= t('mymodule.greeting', ['name' => $userName]); ?>
```

### 8.4 Working with CSS Custom Properties

Always use theme design tokens instead of hardcoded values:

```css
/* ✅ Correct */
.btn-custom {
  background-color: var(--primary-color);
  border-radius: 28px;
}

/* ❌ Wrong */
.btn-custom {
  background-color: #e63946;
  border-radius: 28px;
}
```

### 8.5 Adding a New JavaScript Feature

```javascript
// Use scriptlog_vars for config (auto-loaded in header.php)
var apiUrl = scriptlog_vars.api_url;  // /api/v1
var siteUrl = scriptlog_vars.site_url;

// Add to footer.php with defer attribute
<script src="<?= theme_dir(); ?>assets/js/your-script.min.js" defer></script>
```

### 8.6 Password-Protected Posts Flow

```
Template: single.php
  1. Check $post_visibility === 'protected'
  2. Show password form with #password-protected-{id}
  3. JS sends POST to /api/v1/posts/{id}/unlock
  4. On success: API returns decrypted content
  5. JS hides form, shows #unlocked-content-{id}
  6. Store in $_SESSION['unlocked_posts'][{id}] for same-session access
```

Rate limiting: 5 failed attempts per 15 minutes per IP (tracked in `public/log/unlock_attempts/`).

### 8.7 Adding a Search Endpoint

The theme uses `/api/v1/search?q={keyword}&type=all`. To add custom search:

1. Add route in `api/index.php`
2. Create controller in `lib/controller/api/`
3. Make AJAX call from theme JS

### 8.8 Testing Your Changes

```bash
# PHP syntax check
php -l path/to/file.php

# PHPUnit tests
php lib/vendor/bin/phpunit

# Minify assets after CSS/JS changes
php tmp/minify.php

# Verify working tree
git status
```

---

## 9. Fix Log

### 9.1 UI/UX Fixes — `single.php`

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 1 | No post-existence check → PHP warnings | Added 404 guard verifying `$retrieve_post` is valid | `a13b9a64` |
| 2 | Variables used without initialization | All variables initialized with `isset()` defaults | `a13b9a64` |
| 3 | Author showed `user_login` instead of `user_fullname` | Prefers `user_fullname`, falls back to `user_login` | `a13b9a64` |
| 4 | Date used `post_modified` instead of `post_date` | Uses `post_date` (published date) | `a13b9a64` |
| 5 | Missing `.container` wrapper | Wrapped in `<article class="container py-4">` | `a13b9a64` |
| 6 | `post-thumbnal` typo | Corrected to `post-thumbnail` | `a13b9a64` |
| 7 | Flat `<div>` structure | Added `<article>`, `<header>`, `<section>`, `<nav>`, `<footer>` with ARIA | `a13b9a64` |
| 8 | No accessible text for icons | Added `<span class="sr-only">` for each icon | `a13b9a64` |
| 9 | Missing ARIA live regions | Added `role="alert"`, `role="status"`, `aria-live="polite"` | `a13b9a64` |
| 10 | `picsum.photos` external placeholder | Replaced with inline SVG (food emoji) | `a13b9a64` |
| 11 | No direct link on post title | Added `<a rel="bookmark">` with `fa-link` icon | `a13b9a64` |
| 12 | Forms missing `novalidate`, `aria-label`, `for` attrs | Added all form accessibility attributes | `a13b9a64` |
| 13 | `bg-light` inconsistent with theme palette | Uses `var(--secondary-color)` | `a13b9a64` |

### 9.2 Comment Form Redesign — `single.php`

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 14 | Inline styles on form | Removed; inherits from `.comment-form-wrap` | `9cf9d93a` |
| 15 | `<h2 class="h6">` — confusing hierarchy | Proper `<h2>` with red underline accent | `9cf9d93a` |
| 16 | Name/email stacked vertically | Side-by-side with `.col-md-6` | `9cf9d93a` |
| 17 | `btn-secondary` low contrast | `btn-primary` (red) with pill shape, hover lift | `9cf9d93a` |
| 18 | Hidden inputs mixed in form group | Separated after visible controls | `9cf9d93a` |
| 19 | Textarea `rows="10"` excessive | `rows="6"` — comfortable height | `9cf9d93a` |
| 20 | Generic `text-danger` asterisk | Custom `.required-asterisk` with `--primary-color` | `9cf9d93a` |
| 21 | Flat submit button | `translateY(-2px)` hover + `box-shadow` | `9cf9d93a` |
| 22 | Mixed spacing (`mb-5`, `pt-5`, `p-5`) | Uniform `mb-4`, `mt-4` | `9cf9d93a` |

### 9.3 Icon Fix — `icon-search` / `icon-comment`

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 23 | `icon-search` used but fontastic font not in theme | Replaced with `fa fa-search` (7 files, 8 occurrences) | `5e9e137f` |
| 24 | `icon-comment` used but fontastic font not in theme | Replaced with `fa fa-comment-o` | `5e9e137f` |

### 9.4 Search Widget Revamp

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 25 | `custom.css` overrode style.css with conflicting search styles | Removed 126 lines of conflicting CSS | `1e9e3448` |
| 26 | Broken pill shape from absolute-positioned button | `form-group:focus-within`, pill-shaped, `border-radius: 28px` | `1e9e3448` |
| 27 | No animations on results dropdown | `searchFadeIn` keyframe (fade + slide) | `1e9e3448` |
| 28 | Outdated `#007bff` color | Uses `--primary-color: #e63946` | `1e9e3448` |

### 9.5 Hero Search — `home.php`

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 29 | "Search Recipes" link pointed to `/?s=` (dead route) | Replaced with AJAX search form + inline JS | `4e065379` |
| 30 | No search results page | Created `search.php` with server + AJAX rendering | `4e065379` |
| 31 | Footer Search link pointed to `/?s=` | Changed to `app_url()` (homepage) | `4e065379` |

### 9.6 Archive, Archives & Category Revamp

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 32 | No archive page header | Added `.archive-header` with `h1` | `019bf042` |
| 33 | External `picsum.photos` placeholder | Inline SVG data URI | `019bf042` |
| 34 | Author priority wrong | Prefers `user_fullname` | `019bf042` |
| 35 | Date column wrong | Prefers `created_at` | `019bf042` |
| 36 | No ARIA labels on icons | Added `<span class="sr-only">` | `019bf042` |
| 37 | Hardcoded strings without `t()` | Wrapped in `t()` | `019bf042` |
| 38 | Archives page missing title | `.archive-header` with `h1` "Archives" | `fa57863c` |
| 39 | Archive links always SEO-friendly | Added `is_permalink_enabled()` check | `fa57863c` |
| 40 | "post(s)" hardcoded, no singular/plural | `t('archive.post')` / `t('archive.posts')` | `fa57863c` |
| 41 | No empty state for archives | Empty-state widget with icon | `fa57863c` |
| 42 | Category `posts_by_category()` called twice | Called once, stored in `$categoryData` | `753b717c` |
| 43 | Category page missing header | `.archive-header` with `sprintf(t('category.title'), ...)` | `753b717c` |
| 44 | `via.placeholder.com` in category | Inline SVG data URI | `753b717c` |

### 9.7 Privacy Page Revamp

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 45 | External Outfit Google Font | Removed `@import`; uses theme Playfair Display + Poppins | `e7743e27` |
| 46 | Custom `:root` vars clashing with theme | Removed; uses theme design tokens | `e7743e27` |
| 47 | `#000080` navy color | Uses `--primary-color: #e63946` | `e7743e27` |
| 48 | Glass morphism card inconsistent with theme | Solid white, `border-radius: 12px`, `box-shadow: var(--shadow-md)` | `e7743e27` |
| 49 | Back button navy/chartreuse | `--primary-color`, pill shape, hover lift | `e7743e27` |
| 50 | Missing `role="contentinfo"` on footer | Added `role="contentinfo"` | `e20c5797` |

### 9.8 Container Spacing Standard

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 51 | 9 pages missing `mt-4` top spacing | Applied `container mt-4` standard | `0521794c`, `f83fc272` |

### 9.9 Footer Quick Links

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 52 | 3 hardcoded `<li>` entries — Home, Archives, Search | Removed; uses `theme_navigation('footer')` from database | `a1f86c33` |
| 53 | Search link misleading (pointed to homepage) | Removed hardcoded link | `a4c6d3bb` |
| 54 | Archives link not permalink-aware | Handled by `theme_navigation()` inline links | `67101ccb` |

### 9.10 Missing Translation Keys Fix — `en.json`

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 55 | 6 `search.*` translation keys missing from `en.json` | Added `search.title`, `search.found_results`, `search.no_results`, `search.read_more`, `search.try_different_keywords`, `search.enter_keyword` | `756e0c95` |

### 9.11 Author Priority Fix — `tag.php`, `blog.php`, `page.php`

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 56 | `tag.php:43` preferred `user_login` over `user_fullname` | Changed to prefer `user_fullname` with `&& $entry['user_fullname'] !== ''` guard | `756e0c95` |
| 57 | `blog.php:28` same logic error | Same fix | `756e0c95` |
| 58 | `page.php:10-16` `user_login` overwrote `user_fullname` via separate `if` blocks | Merged into single `if / elseif` prioritizing `user_fullname` | `756e0c95` |

### 9.12 External Placeholder Replacement

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 59 | `page.php:36` used `picsum.photos` external URL | Replaced with inline SVG (TastyBites brand colors, 🍽 emoji) | *(per-file)* |
| 60 | `tag.php:49` used `via.placeholder.com` external URL | Replaced with inline SVG (640×450, #f1faee bg, #a8dadc emoji) | *(per-file)* |
| 61 | `blog.php:34` used `via.placeholder.com` external URL | Replaced with inline SVG (640×450, #f1faee bg, #a8dadc emoji) | *(per-file)* |

### 9.13 `blog.php` Container Structure Fix

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 62 | Nested duplicate containers `<main>` → `div.container` → `div.row` → `div.posts-listing` | Removed inner container/row/col and orphaned `</div>` closings; posts + pagination sit directly inside `<main>` | `756e0c95` |

### 9.14 `page.php` 404 Guard

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 63 | No post-existence validation before rendering | Added 404 guard (matches `single.php` pattern): checks `$retrieve_page` is valid array with `ID > 0`, sets `http_response_code(404)`, includes `404.php`, exits | `756e0c95` |

### 9.15 August 2026 — CSP, Entity Decoding & Listing Consistency

| # | Issue | Fix | Commit |
|---|-------|-----|--------|
| 64 | White page: `script-src-attr 'none'` CSP blocked inline `onload` handlers that activated stylesheets (`media="print" onload=...`) | Plain `<link rel="stylesheet">` in `header.php`; download.php copy button re-bound via `addEventListener` | `2db3dcb2` |
| 65 | Empty `.posts-nav` painted stray border lines between tags and comments on posts without adjacent posts | Nav renders only when prev/next link exists | `e30607e0` |
| 66 | Unreadable double-encoded entities (`&amp;apos;`, `&amp;quot;`) in titles/excerpts/captions/alt (lib `htmlout()` double-encode pitfall) | Added `theme_text()` + `theme_escape_title()` helpers in `functions-post.php`; applied decode-once-escape-once across all listing/single templates; removed output-side decode in blog.php excerpt | `df986918` |
| 67 | Date/comments footer items and icons cramped on single posts | Inline spacing: `gap:14px` wrapper, `margin-right:7px` icons (theme bootstrap build lacks gap/me-* utilities) | `91ab89e8` |
| 68 | `blog.php` / `tag.php` card design diverged from `category.php`; tag used N+1 `total_comment()` calls and output-side entity decode | Card region made byte-identical to category.php (thumbnail, meta, sr-only footer labels, empty state, conditional pagination); comment count from row data; shared TastyBites SVG placeholder | `edf15953` |
| 69 | Blog/tag listings lacked the archive header used by category/archive pages | Added `.archive-header`: `t('blog.title')` h1 on blog; sanitized tag slug h1 on tag; post-count description both | `c9b3f4a9` |

### 9.16 Commits Summary

| Commit | Date | Description |
|--------|------|-------------|
| `7357bf23` | Jul 2026 | Document footer Quick Links fix |
| `a1f86c33` | Jul 2026 | Remove hardcoded Quick Links |
| `a4c6d3bb` | Jul 2026 | Revamp footer quick links |
| `e7743e27` | Jun 2026 | Rewrite privacy.css with theme tokens |
| `b4520a07` | Jun 2026 | Regenerate privacy.min.css |
| `e20c5797` | Jun 2026 | Add role=contentinfo to privacy footer |
| `753b717c` | Jun 2026 | Revamp category.php |
| `fa57863c` | Jun 2026 | Revamp archives.php |
| `019bf042` | Jun 2026 | Revamp archive.php |
| `4e065379` | Jun 2026 | AJAX hero search, search.php |
| `1e9e3448` | Jun 2026 | Revamp search widget UI/UX |
| `5e9e137f` | Jun 2026 | Fix icon-search/icon-comment → FA |
| `9cf9d93a` | Jun 2026 | Redesign comment form |
| `a13b9a64` | Jun 2026 | UI/UX fixes: 404 guard, a11y, semantics |
| `ea1c73c2` | Jun 2026 | Complete all fixes per plan |
| `9263e02f` | Jun 2026 | Resolve OWASP Top 10 vulnerabilities |
| `756e0c95` | Jul 15, 2026 | fix(tastybites): en.json search keys, author priority, placeholders, blog.php nesting, page.php 404 guard |
| `2db3dcb2` | Aug 2026 | fix(theme): CSP-safe stylesheet loading, download copy button |
| `e30607e0` | Aug 2026 | fix(theme): render posts-nav only when adjacent posts exist |
| `df986918` | Aug 2026 | fix(theme): readable titles/excerpts/alt text (theme_text/theme_escape_title), footer spacing, hide empty nav |
| `91ab89e8` | Aug 2026 | fix(theme): inline spacing for single post footer date/comments |
| `edf15953` | Aug 2026 | refactor(theme): align blog and tag listing cards with category design |
| `c9b3f4a9` | Aug 2026 | fix(theme): add archive headers to blog and tag listings |

### 9.17 September 2026 — Static Page Resolution, Permalinks & E2E Stabilization

| # | Issue | Fix | Severity |
|---|-------|-----|----------|
| 70 | `PageModel::getPageById()`/`getPageBySlug()` used `INNER JOIN tbl_media`, so a published page whose row has no matching media (`media_id = 0`) was unreachable (rendered "Page not found.") even though the dispatcher's `getSimplePage()` validated it as existing (query-string `?pg={id}` route) | Migrated `lib/model/PageModel.php` to `LEFT JOIN tbl_media` / `LEFT JOIN tbl_users` with media filters in the `ON` clause — the same pattern `PostModel` already used. Media-less pages now resolve and render. | 🔴 High |
| 71 | `page.php:56` echoed `permalinks($page_id)` directly, but the helper returns an **array** (`['post','page','cat','archive']`) in query-string mode — triggered `Array to string conversion` (Whoops handler) the moment a media-less page became reachable | Use `permalinks($page_id)['page']` for the canonical page link | 🔴 High |
| 72 | `page.php` thumbnail placeholder used `isset($page_img)`, which is always truthy after `$page_img = isset(...) ? ... : ""`, so `invoke_responsive_image("")` (external `via.placeholder.com`) rendered instead of the theme's inline SVG | Condition changed to `!empty($page_img)` so the inline 🍽 SVG placeholder shows when the page has no featured image | 🟡 Medium |
| 73 | Search page heading/found-results i18n keys took parameters with literal `%` wrappers (`'%keyword%'`), but `t()` wraps params itself — produced `%%keyword%%` that never interpolated | `search.php` now passes params as `['keyword' => ...]` / `['count' => ..., 'keyword' => ...]`; `en.json` uses `%keyword%`/`%count%` placeholders | 🟡 Medium |
| 74 | `permalinks.php` `'?pg' . abs((int)$id)` was missing the `=` separator — malformed page links rendered from non-page routes (e.g. search results) | `'?pg=' . abs((int)$id)` | 🟢 Low |
| 75 | `theme-meta.php` querystring page case dereferenced `$read_page['post_title']` for the description even when the lookup returned nothing | Falls back to `$page_title` | 🟢 Low |

**Note on skip-links:** the header's skip-link was intentionally removed during the UX design pass — its colors conflicted with the theme palette, and the keyboard focus path is covered by the semantic `main#main-content` landmark. `TASTYBITES_DOCUMENTATION.md` previously claimed a skip-link exists; that claim is corrected here.

**Route notes (rewrite=no / query-string mode, verified by e2e):**
- `?pg={numericId}` — static page route. The page ID comes from DB lookup, not the slug.
- `?a={yyyymm}` — monthly archive. The archive *index* `/archives` has no query-string route and 404s in this mode.
- `?download={uuid}` — download page. The SEO path `/download/{identifier}` is a bare 404 in query-string mode; an empty/absent identifier 302-redirects home.
- Search `t()` params: pass interpolation keys **without** `%`; the JSON values carry the `%key%` markers.

### 9.18 September 2026 — Roadmap Completion (Navigation Fallback & Translation Parity)

| # | Issue | Fix | Severity |
|---|-------|-----|----------|
| 76 | Phase 6 (#10): theme had no local `theme_navigation()` definition — it silently depended on the global helper loaded by `lib/utility-loader.php` during bootstrap, so isolated/theme-only rendering contexts had no menu function | Added a guarded `theme_navigation()` fallback in `functions-nav.php` with the same `['items' => ID => row, 'parents' => parent_id => [child IDs]]` shape consumed by `front_navigation()` and `footer.php`. The bootstrap-loaded global still wins at runtime; the local definition covers standalone contexts (mirrors valdur's pattern). | 🟢 Low |
| 77 | `t()` fallback was dead code: `functions-i18n.php` evaluated `$translations['en'][$key]` but `en.json` was never loaded unless the active locale *was* `en` — so a missing key in a non-English locale rendered the raw key instead of the English fallback | `t()` now eagerly loads `lang/en.json` into the cache when `$locale !== 'en'`, making the `?? ($translations['en'][$key] ?? $key)` fallback actually work | 🟡 Medium |
| 78 | Phase 7: the six non-English `lang/*.json` files were missing the 13 keys present only in `en.json` (`nav.posted_on`, 6 `search.*`, `archive.posts_count`/`browse_all`/`post`/`posts`, `category.title`/`uncategorized`/`posts_count`) — French/Arabic/etc. visitors hit the raw-key path on those strings | Added the 13 keys to each of `ar.json`, `zh.json`, `fr.json`, `ru.json`, `es.json`, `id.json` with proper localizations (including `%d`/`%s`/`%keyword%`/`%count%` placeholders matching template `sprintf()`/`t()` usage); all 7 files now share 100% of the `en.json` key set | 🟡 Medium |

---
