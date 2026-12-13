# Compatibility — Gran Trade Theme V2

Honest status as of 2026-12-13. **"Compatible with everything" is the design target, not a claim that everything was tested.** Nothing below was run on live grantradeinc.com.

## Tested locally (this build)
- `php -l` on every PHP file (PHP 8.3.6 CLI) — no syntax errors.
- `node --check` on every JS file — OK.
- WordPress stub harness: theme files load, hooks register, catalog filter/search/sort, family picking (old+new terms), AI retrieval/fact answers, card/detail/collections/homepage rendering with sample data, missing image/meta/menu fallbacks.
- Static preview render + responsive CSS checks (breakpoints 1100/860/540, usable from 330px).
- Theme header, required templates, version sync (functions.php = style.css = 2.1.0).

## Designed for (code-level, needs staging confirmation)
| Area | How |
|---|---|
| Live data: 424 `gt_slab`, `gt_family`, meta (`_gt_number/_gt_lot_number/_gt_thickness/_gt_size/_gt_finish/_gt_origin/_gt_type/_gt_colors/_gt_application/_gt_image1/_gt_image2/_gt_in_stock`), media | Same registrations/meta box carried from v1.1.6; full-size featured image or `_gt_image1`; nothing deleted/renamed |
| Legacy families gran-trade-quartz / special-monuments / semi-precious-stone / tiles | Hidden in editor + UI, old archive URLs 301 to live family, slabs with old+new terms show under the live one |
| Menus, logo, options | Clean V2 defaults/generated menus only; old theme mods and duplicate menus deliberately ignored |
| Pages/slugs, form submissions | Same templates/slugs; `gt_inquiry` storage + meta unchanged; legacy `/slab/?id=` redirects to the real slab |
| WordPress 6.0+, PHP 7.4–8.x | No PHP 8-only syntax in new code; guards (`function_exists`, `is_wp_error`, isset) around optional pieces |
| Gutenberg + classic | `page.php/single.php` render `the_content()`; slabs keep classic editor as V1; block styles/wide align supported |
| Elementor / HFE / old content | Ignored by V2 templates, left draft/untouched, never deleted; no builder takeover |
| Wordfence, Code Snippets (#19), WP Super Cache, Sucuri, Autoptimize | Prefixed code, versioned enqueues, built-in legacy-family hiding is safe alongside snippet 19, catalog transient 12 h + invalidation on slab/family change |
| WPForms, SEO plugins | `_gt_wpforms_id` honoured if WPForms active; `title-tag`, semantic headings, no competing meta output |
| LocalWP, SiteGround, GoDaddy/managed | Plain theme zip, no build step, no server requirements beyond WordPress; `wp_mail` + AJAX only |
| HTTPS / subdirectory / permalinks | All URLs via `home_url/admin_url/get_permalink/add_query_arg`; filters are query args, so plain permalinks still work |
| Devices/browsers | Responsive 330px+, touch targets ≥40px, system font fallbacks, vanilla JS with `fetch`/`dialog` fallbacks — iOS Safari, Android Chrome, Chrome, Edge, Firefox, Safari |
| Accessibility | Skip link, labels, focus-visible, aria-pressed/current, live region for AI, reduced-motion, light colour scheme |
| JS off / no AI key / missing data | Catalog, filters, pagination, inquiry (admin-post) all server-side; AI free mode; fallback photos/menus/empty states |
| Plugin conflicts | `grantrade_`/`gt_` prefixes, no jQuery, no global CSS resets, admin CSS only on Gran Trade screens, `wp_loaded` for early CPT-aware work |

## Needs live staging (do not skip)
1. Real 424-slab render: counts per family (quartz 158, granite 75, marble 33, monuments 60, quartzite 50, semi 2, soapstone 2, tile 44 at last check), photo quality/speed with full originals + caching on.
2. Live-only V1 edits not in the v1.1.6 zip (v1.1.15, Customizer Additional CSS, snippets beyond #19, picture-shrink snippets) — compare before activation; V2 intentionally re-implements the known ones (light theme, black logo, title-case nav, lot prefill, footer phones, no Follow & Reviews, same-tab cards).
3. Menu 51/52 fallback, logo, Customizer values, WPForms ID, inquiry email delivery (wp_mail/SMTP), rate limits behind Sucuri.
4. Plugin set as installed (Wordfence, Super Cache, Autoptimize minify, Code Snippets, FileBird, Post Snippets) and PHP version on the host.
5. Real devices: iPhone Safari, Android Chrome, office Windows/Edge; screen reader pass.
6. AI assistant with real catalog questions; paid provider only if the owner chooses one.

## Known limits
- Most slab originals are ~1000–1024px, so full-screen softness is the file, not the theme.
- Catalog is transient-cached 12 hours (invalidated on slab/family change); page caches may need a purge after bulk edits.
- G Portal file manager/custom-code/importer were removed for security and data honesty; settings live in Customizer + Settings → Gran Trade AI.
