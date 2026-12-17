#!/usr/bin/env bash
# Rebuild release-frontend/site.css (the one stylesheet pages load) from its sources, then copy it to public/.
# Needs Node: npx downloads lightningcss-cli on first run. After running, bump ?v= on site.css in the HTML files.
set -euo pipefail
cd "$(dirname "$0")/../release-frontend"
cat style.css round3.css launch.css theme-base.css theme-home.css theme-case.css theme-perf.css 2>/dev/null > /tmp/kiwi-site-src.css
npx --yes lightningcss-cli@1 --minify /tmp/kiwi-site-src.css -o site.css
cp site.css ../public/site.css
wc -c site.css
