# Slow-internet performance (theme 2026-12)

## What changed

- **Colour placeholders.** `PortfolioImage::storeBytes` now saves the average colour (`#rrggbb`) and pixel size of each stored image in the table `portfolio_image_meta`, keyed by its `-1440.webp` path. Transparent cut-outs blend towards the paper colour `#faf9f6`. `/api/portfolio` returns the colour, so a box shows the image's colour at once and not an empty white or grey box.
- **Backfill on the server.** For images stored before this change, run this once after `php artisan migrate`:
  `php artisan kiwi:image-colors`
  The command can be run again safely: it only reads images and only writes `portfolio_image_meta`. Add `--force` to recompute every image.
- **API fields.** These fields are added. Each is absent or null when the colour is not known; when present it is always strictly `#rrggbb`.
  - `projects[].coverColor`: `"#rrggbb"` or `null`
  - `projects[].gallery[].color`: `"#rrggbb"` (key left out when unknown)
  - `projects[].gallery[].width`, `.height`: integers, the size of the largest variant (left out when unknown)
  - `projects[].gallery[].videoBytes`: integer, the size of the MP4 file (only on items that have a `video`)
  - `projects[].caseStudy.sections[].colors`: array aligned with `images`, each item `"#rrggbb"` or `null`
  As a side effect, srcset widths now come from the stored sizes. The API no longer reads every WebP variant on each request.
- **`launch-data.js` (`R`).**
  - `R.img(m, alt, opts)` puts `style="background-color:<colour>"` and `data-loading` on the `<img>`. One capture-phase `load` listener on `document` removes both once the image loads. Images that had already loaded are handled at startup and by `R.settle(root)`.
  - New opts:
    - `color`: overrides `m.color`.
    - `max`: caps the srcset width.
    - `defer:false`: keeps native lazy loading.
    - `dimensions:true`: adds `width`/`height` attributes from the API. It is opt-in because a `height` attribute overrides CSS `aspect-ratio`.
  - On a slow link (Data Saver, or `effectiveType` of 3g or worse):
    - srcset is capped at 960 px.
    - Off-screen images wait for an IntersectionObserver (600 px margin). Chrome's native `loading=lazy` starts 2500 to 8000 px early on slow links.
  - `R.coverSet(project, sizes | {sizes, alt, eager=true, className, attributes})` returns `<div class="kw-ph" style="--ph:#…"><img …></div>`: an eager, `fetchpriority=high` cover with srcset limited to 480/960. Use it for the hero/LCP.
  - `R.color(m | "#hex")` returns a safe colour, `#ece9df` when unknown. Use it for `style="--ph:…"` on your own `.kw-ph` wrappers.
  - Also exported: `R.pick(m, max)`, `R.srcset(v, max)`, `R.slowNet()`.
  - **`R.feed`:**
    - Every video is `preload="none"`. Only the slide on screen loads video data; neighbours are no longer preloaded.
    - Posters use the 960 variant (480 on a slow link) and are set only for the current slide and its neighbours.
    - On a slow link nothing autoplays. Each video shows a "شغّل الفيديو" button with its size (for example `1.4 MB`). Once a video has been played, it is treated as chosen.
    - The swipe hint, progress bar, time and sound toggle are unchanged.
  - The play button's styles live in `release-frontend/theme-perf.css`, which must be part of the `site.css` build.

## Measurements (dev server, fixture of the 12 live projects, 2026-12-10)

Setup:
- Mobile viewport 390×844 at DPR 3, cache disabled, Chrome throttled through CDP.
- Slow 4G: 400 kbps, 400 ms RTT. Fast 3G (the DevTools preset): 1.44 Mbps, 562 ms RTT.
- "Bytes" is everything transferred on first load without scrolling.
- "First image" is the time until the first `/storage/` image is visible in the viewport.
- The dev server sends no gzip, so text resources are bigger here than in production (the API JSON is about 40 KB raw and about 5 KB gzipped).

Columns:
- **Before**: git HEAD.
- **Data only**: HEAD pages plus the new `launch-data.js`, which isolates this change.
- **Full theme**: the working tree with the home and case agents' work in progress.

| Page | Network | Before | Data only | Full theme |
|---|---|---|---|---|
| Home | Slow 4G | 808 KB (723 without fonts), first image 16.0 s | 380 KB (294), 8.9 s | 352 KB (267), 7.5 to 7.8 s |
| Home | Fast 3G | 808 KB (723), 6.1 s | 380 KB (294), 4.3 s | 352 KB (267), 4.1 s |
| Case: Neom Gardens | Slow 4G | 1086 KB (1001), 10.8 s, 33 requests | 488 KB (402), 10.6 s, 18 requests | 463 KB (378), 10.5 s |
| Case: Neom Gardens | Fast 3G | 1086 KB (1001), 4.8 s | 488 KB (402), 4.7 s | 463 KB (378), 4.7 s |

On a fast link (1.6 Mbps / 150 ms, reported as 4g), the byte counts are unchanged. Slow-link mode does not switch on there.

- **No video autoplay on a slow link.** With the viewer open on a video slide, no MP4 request is made until the play button is pressed. On a fast link, only the visible video is requested.
- **Blank boxes.** In the mid-load screenshots, the case cover and the home tiles show their colour, not white or grey boxes. The before screenshot shows a grey cover and white tiles. Screenshots are in `theme-2026-12/screens/perf-*.png`.
- **What still delays the first image on Slow 4G.** CSS (51 KB raw), the API JSON (36 to 40 KB raw) and the fonts (85 KB) all load before the first portfolio image can start. Check that production compresses `/api/portfolio` and `site.css`: `curl -sI -H 'Accept-Encoding: gzip' https://…/api/portfolio | grep -i content-encoding`.

## How to keep it fast

- **Budget:** keep the first screen under 150 KB excluding fonts on a phone, measured with gzip. Hero/cover: one image of 960 px or less, through `R.coverSet`.
- **No autoplay video**, anywhere outside the full-screen viewer, and none there on a slow link. Always use `preload="none"` with a poster.
- **Lazy-load everything below the fold.** Use `R.img(...)` without `eager`. Use `eager` only for the one image that is the LCP.
- **Always pass the item object** (`m`, not just `{src}`) to `R.img`, so the colour travels with it. When you wrap an image in `.kw-ph`, set `style="--ph:'+R.color(m)+'"`.
- **Upload through Filament / `PortfolioImage::storeBytes` only.** That stores the colour automatically. If images were copied onto the server by hand, run `php artisan kiwi:image-colors` afterwards.
- **Re-measure after design changes:** `node /home/user/kiwi-dev/perf/measure.mjs <url> slow4g /tmp/out 3000` (dev tooling, not in the repo).
