# S3 book integration — paused checkpoint, 2026-12-06

Unfinished work, saved at the user's explicit request to stop. No push or production deployment.

Full continuation notes: `/home/homeandriy/s3-books-convert/docs/MANUAL_LIBRARY_CHECKPOINT.md`.

This theme checkpoint adds S3-first gallery selection, S3-only book detection, and download-page integration through the plugin's authorized filter. The existing countdown is retained. Old galleries/providers remain fallbacks.

The plugin's shared manifest supplies the same approved assets to all three language posts. The theme does not store signed links in post metadata or page buttons.

The existing theme Docker integration suite passed on WordPress 7.1.5 / PHP 8.5.13. Combined Polylang/plugin assertions still need a successful run after fixing the fixture's expected REST status from 201 to any 2xx.

Leave the separate `composer.json` PHP constraint change uncommitted; it was not made as part of these integration edits. No theme version bump was performed because this is a WIP checkpoint.
