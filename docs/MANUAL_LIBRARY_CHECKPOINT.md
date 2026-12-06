# S3 library integration — verified locally, 2026-12-07

Completed on `codex/manual-book-workflow`; no production deployment or push.

- Approved S3 previews take priority over the existing gallery; the old gallery remains a fallback.
- S3-only posts are recognized as downloadable books.
- Post buttons lead to the existing countdown page without exposing pre-generated signed links.
- The download AJAX response obtains authorized, session-specific hour-long links from the plugin; legacy providers remain fallbacks.
- Private/unavailable posts do not expose their S3 download links.

The real WordPress 7.1.5 / PHP 8.5.13 theme suite and the combined Polylang/plugin/native-AJAX checks passed.

Full result and rollout prerequisites: `/home/homeandriy/s3-books-convert/docs/MANUAL_LIBRARY_CHECKPOINT.md`.
Operator guide: `/home/homeandriy/s3-books-convert/docs/MANUAL_LIBRARY.md`.

The separate `composer.json` PHP constraint edit was preserved outside these changes. No theme version bump was performed for the unreleased feature.
