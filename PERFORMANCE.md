# Performance — Gran Trade V2 (2.2.0, 2026-12-13)

Rule: **slab main photos and thumbnails stay full originals.** No resized or
blurred catalog pictures. Speed comes from architecture.

## What changed
- Catalog: one transient read per request (request memo), 12-hour
  transient/object cache, invalidated on slab save/trash/delete and family
  create/edit/delete/assignment. One-pass index for counts, filter values and
  family photos. Precomputed lowercase search string; newest sort is free
  (catalog built newest-first), oldest is a reverse.
- Cold build only: `no_found_rows`, sticky ignored, post/meta/term caches
  primed, featured-image attachments bulk-primed (no per-slab query),
  image dimensions captured, duplicate excerpt/content fields dropped.
  Page URLs and contact facts memoized per request (was a page query per call).
- Assets: **1 CSS + 1 deferred vanilla JS** on the front end. Google Fonts
  and the extra style.css request removed (system serif/sans, no blocking,
  no swap flash). Stone assistant is a separate file loaded **only on first
  open**. No front-end jQuery.
- Images: exactly one hero/main-photo preload, `fetchpriority=high` on that
  image (collections: first card only), 4 eager cards maximum, everything
  else lazy, `decoding=async`, width/height everywhere, theme fallback
  photos in WebP, below-fold sections `content-visibility:auto`.
- HTML: card JSON trimmed to save/compare fields only.
- WordPress bloat trimmed safely: emoji script/styles, oEmbed discovery +
  wp-embed, RSD/WLW/shortlink. jQuery, block styles, feeds, REST and SEO
  output left alone; no theme minify/combine, so Super Cache / Sucuri /
  Autoptimize keep working. Public catalog AJAX: `Cache-Control: public,
  max-age=300, stale-while-revalidate=3600`.

## Measured locally (honest scope)
Static preview, Playwright Chromium, file:// (no network/hosting):
- Before: 6,457,891 bytes, 12 requests (theme JPG fallbacks).
- After: 1,064,338 bytes, 12 requests (**-83.5%**); load 191/59/98 ms at
  1440/375/330 px in that run, 0 console errors, 0 broken images, no overflow.
  Live pages use real full-original slab photos, so live bytes will be higher.
- CSS 16,904 B (4,390 gzip); initial JS 7,549 B (2,659 gzip, was 9,329/3,037);
  assistant 2,851 B (1,299 gzip) only after first click — verified absent before.
- Synthetic 424-slab PHP stub: cached catalog+index 0.002 ms/call,
  search/filter 0.237 ms/call, AI retrieval 1.230 ms/call (200-call average).
- php -l all PHP, node --check all JS, stub harness passed.

### 2.2.0 modern premium (local static preview)
- Initial load: 1,094,305 bytes, 12 requests (2.1.0: 1,064,338 — about +2.8%
  for cinematic hero, mega menu, rail, curated edits and tools). Only the
  first hero photo has a src/preload; later slides load when idle.
- CSS 32,823 B (7,545 gzip), initial JS 12,246 B (3,984 gzip); assistant
  2,851 B and calculator 1,703 B load only on use/sight. Still 1 CSS +
  1 deferred vanilla JS up front, system fonts, full-original slab photos.
- Playwright 1440/375/330 px: 0 console errors, 0 visible broken images,
  no horizontal overflow; mega menu, hero dots/pause, calculator
  (96x42 in + 15% waste = 32.2 sq ft), save/compare verified.

## Still needs staging (not claimed)
Real TTFB/LCP/CLS with the actual 424 full-original photos, database and
hosting; Super Cache/Sucuri/Autoptimize together; cold vs warm transient;
admin save invalidation; real iPhone/Android. Recommended staging settings:
page cache on, gzip/Brotli, static assets `Cache-Control: public,
max-age=31536000, immutable` (version query busts them), PHP 8.x OPcache,
persistent object cache if hosting offers it. Never enable image
compression/resizing for slab photos.

## Old mistakes checklist (clean V2, data only)
- [x] Duplicate yard section — once (harness asserts); duplicate categories — 8 live only, legacy hidden, footer families always generated clean.
- [x] Elementor/HFE header-footer and builder takeover — removed; old content draft/ignored, never deleted. Own header/footer always render.
- [x] home-2/old gallery/spam integration — no references; home is `/`, catalog is `gt_slab` only.
- [x] 7.4 MB / 29 CSS + 19 scripts / no cache — 1 CSS, 1 deferred JS (+AI on demand), system fonts, transient + page-cache friendly.
- [x] Fake-spec importer, file manager, custom-code editor — removed, including dead admin code/CSS.
- [x] Washed-out dark logo — light theme, black logo only. ALL-CAPS nav — title case (`text-transform:none`, checked in browser).
- [x] Cut-off mobile tabs/filters — tabs wrap, filters one column; 330/375 px no overflow.
- [x] Missing lot in inquiry — slab + GT + lot prefill (harness). Follow & Reviews on Contact — absent (harness).
- [x] Blurry resized catalog pictures — full originals for main and thumbnails.
- [x] Stale-cache mismatch — GRANTRADE_VERSION = style.css = 2.2.0, versioned assets.
- Kept compatibility: 424 slabs, meta, media, taxonomy data, inquiry storage only.
