# Changelog

## 2.1.0 — 2026-12-13 (clean + fast, not deployed)
- Very fast without touching photo quality: cached/memoized catalog and index, bulk-primed cold query, 1 CSS + 1 deferred JS, system fonts, AI on first open, one hero preload, WebP theme fallbacks, trimmed WordPress bloat. See PERFORMANCE.md for measurements.
- Old mistakes ignored/removed: no Elementor/HFE takeover, old menus/theme mods, file manager/custom-code remnants, duplicate categories or yard section. Only slab/meta/media data compatibility kept; old content untouched.

## 2.0.0 — 2026-12-13 (first complete local version, not deployed)
- New original premium brand system: white/light, black logo only, gold only on buttons/links/accents, real catalog photography.
- Server-rendered Collections (24/page) with search across name/lot/GT number/meta, family/colour/finish/thickness filters from real values, sort, new-arrival badge from publish date. Works without JavaScript.
- Full original photos for main images AND thumbnails, lazy below the fold, never eager-loading the catalog.
- Slab detail with optional real Picture 2 (monuments/tiles one picture; `_gt_image2` never auto-filled), real specs only, inquiry/sample CTA with lot prefill.
- Saved slabs + compare up to 4 (browser localStorage), one inquiry for a saved list.
- Stone assistant grounded only in published `gt_slab` + yard facts; free deterministic mode, optional server-side provider key.
- Compatibility: same CPT/taxonomy/meta/options/menus/form storage; previous-theme mods, menus and logo read as fallback; legacy families hidden, never deleted; duplicate homepage yard section fixed; fake-spec importer and theme file manager removed.
- Not yet tested on live/staging WordPress. See COMPATIBILITY.md.
