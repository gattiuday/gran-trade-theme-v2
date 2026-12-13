# Gran Trade Theme V2

Premium WordPress theme for Gran Trade Inc., 178 Commerce Road, Carlstadt, NJ 07072.
Original design (not a copy of any competitor). Built on the site's existing data:
`gt_slab`, `gt_family`, slab meta, media, menus, pages, options and `gt_inquiry` submissions.

**Status: clean fast local version (2.1.0, 2026-12-13). Not deployed.**
Do not activate on grantradeinc.com without owner approval and a staging pass (see COMPATIBILITY.md).

## What is in it
- Homepage: real slab hero, search, 20+ years / 1,000+ trade customers (existing site copy), 8 family cards with live counts, latest slabs, ONE yard section.
- Collections: server-rendered, 24 slabs/page, search (name, lot, GT number, finish, colour…), family tabs (only quartz, granite, marble, monuments, quartzite, semi, soapstone, tile), colour/finish/thickness filters built from real meta, sort, "New arrival" from publish date. No invented stock/price badges.
- Photos: **full originals for main photos and thumbnails**; lazy-loaded below the fold; cards open in the same tab.
- Slab detail: full photo, Picture 2 only if staff added one (monuments/tiles: one picture), real specs only, related slabs, inquiry/sample CTA carrying slab + GT + lot.
- Saved slabs and compare (up to 4) in the browser; one inquiry for a saved list.
- Contact: existing inquiry flow (`gt_inquiry` private posts + `wp_mail` to the `gt_inquiry_email` option, default sales.grantrade@gmail.com; display grantrade@gmail.com), honeypot/token/rate-limit/email checks, no-JS fallback, optional WPForms via `_gt_wpforms_id`. Phones (201) 438-1888 / 438-9339 / 438-8126, fax 438-1898. No Follow & Reviews block.
- Admin: same slab meta box, columns, family filter, inquiry statuses/CSV, catalog JSON export, page fields. Legacy families hidden in the slab editor (built-in equivalent of Code Snippets #19). **Removed on purpose:** fake-spec built-in importer, theme file manager, custom-code editor.

## AI stone assistant
- **Free by default, no key needed.** Deterministic retrieval over published slabs + public yard facts (address, hours, phones). It never invents prices, stock or specs; pricing/samples/holds go to the team.
- Nonce + per-IP rate limit (20 questions/10 min). Only published catalog fields are used; no private data.
- **Optional paid upgrade (owner cost decision):** an OpenAI-compatible provider may rephrase the same retrieved facts. Set in `wp-config.php` (preferred):
  ```php
  define( 'GRAN_TRADE_AI_API_KEY', '…' );
  define( 'GRAN_TRADE_AI_MODEL', '…' );
  // optional: define( 'GRAN_TRADE_AI_ENDPOINT', 'https://api.openai.com/v1/chat/completions' );
  ```
  or Settings → Gran Trade AI. The key is server-side only, never printed or sent to the browser. Any provider error/timeout falls back to the free answer. Cost depends on the chosen provider/model and question volume — nothing is billed until a key is added. Note: with a key, the visitor's question text is sent to that provider.

## Install / preview (safe order)
1. **LocalWP first:** create a site, import a copy of the live database/uploads if available, install this theme zip (Appearance → Themes → Add New → Upload), activate, run the COMPATIBILITY.md staging checklist.
2. Fresh install without data also works: activation creates the 8 families and core pages/menus only if missing; catalog shows clean empty states.
3. After activation: Settings → Permalinks → Save (flush), purge WP Super Cache/Sucuri/Autoptimize, check menus (previous-theme menus are auto-read if locations are empty), logo, Customizer contact fields.
4. `preview/index.html` is a static design preview only (sample cards, clearly not live data).

## Deploy / rollback
- Deploy only after staging passes and the owner approves. Take a full backup (files + DB) first; upload the zip as a **new** theme folder (`gran-trade-theme-v2`) — the old `grantrade` theme stays installed.
- Rollback = reactivate the old theme and purge caches. V2 deletes nothing, renames no terms, and changes no slab data, so rollback loses no catalog content. Inquiries sent under V2 remain in `gt_inquiry`.
- Cache-busting: bump `GRANTRADE_VERSION` (functions.php) **and** `Version:` (style.css) together on every CSS/JS change.

## Development
Vanilla JS (no jQuery), one CSS file, all functions/classes prefixed, proper enqueue/hooks.
Validate: `php -l` every PHP file, `node --check` every JS file. See COMPATIBILITY.md for tested vs designed-for.
