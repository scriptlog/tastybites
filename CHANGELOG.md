# Changelog

All notable changes to the TastyBites theme are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.1.0] - 2026-12-08

### Added

- Shared partials for cards, metadata, pagination, and comments, applied across the home, blog, category, archives, search, privacy, sidebar, single post, tag, and 404 templates.
- Internationalization layer with translation loading, active-locale detection, and a language switcher, covering `en`, `ar`, `zh`, `fr`, `ru`, `es`, and `id`.
- CSRF token to the comment form.
- `README.md` and `TASTYBITES_FIX_LOG.md`.

### Changed

- Comment totals now reflect the actual number of comments.
- Post thumbnails, slideshow, and download handling in the media helpers.
- Navigation and menu helpers.
- Widget and stylesheet cleanup in `assets/`.
- `theme.ini` theme metadata.
- Updated `TASTYBITES_DOCUMENTATION.md` and language translations.

### Fixed

- Output escaping in templates and helpers via `theme_escape_html`.
- Header and footer rendering, including static asset integrity and i18n.
- Cookie consent escaping and translations.
- Download expiry and file type checks.
- Post helper functions.
- Language file key parity and fallback text.

### Security

- Escaped user-facing output to prevent HTML injection.
- Validated download expiry and file types.

## [1.0.0] - 2026-11-30

### Added

- Initial TastyBites project tag.

[Unreleased]: https://github.com/scriptlog/tastybites/compare/v1.1.0...HEAD
[1.1.0]: https://github.com/scriptlog/tastybites/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/scriptlog/tastybites/releases/tag/v1.0.0
