#!/usr/bin/env bash
# Pre-render the PHP site to static HTML in dist/ for hosting on Vercel (or any static host).
# Usage: ./scripts/build-static.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DIST="$ROOT/dist"
PORT=8899
BASE="http://127.0.0.1:$PORT"

rm -rf "$DIST"
mkdir -p "$DIST"

# Start PHP built-in server with a router that mimics nginx try_files
php -S "127.0.0.1:$PORT" -t "$ROOT" "$ROOT/scripts/router.php" >/tmp/gofeit-php-build.log 2>&1 &
SERVER_PID=$!
trap 'kill $SERVER_PID 2>/dev/null || true' EXIT
sleep 1

# copy static assets verbatim
for d in css js images fonts; do
    [ -d "$ROOT/$d" ] && cp -R "$ROOT/$d" "$DIST/$d"
done
for f in robots.txt sitemap.xml; do
    [ -f "$ROOT/$f" ] && cp "$ROOT/$f" "$DIST/$f"
done

fetch() { # $1 = url path, $2 = output file
    mkdir -p "$(dirname "$2")"
    curl -s "$BASE$1" -o "$2"
    [ -s "$2" ] || { echo "FAILED: $1"; exit 1; }
}

# top-level pages -> <name>.html (Vercel cleanUrls serves them at /<name>)
PAGES="index features pricing customers resources about contact compare demo login privacy-policy terms-and-conditions 404"
for p in $PAGES; do
    fetch "/$p" "$DIST/$p.html"
done
# product pages
for p in crm marketing finance people erp monitor; do
    fetch "/$p" "$DIST/$p.html"
done

# careers listing -> careers.html ; job pages -> careers/<slug>.html
fetch "/careers" "$DIST/careers.html"
for f in "$ROOT"/careers/*.php; do
    slug="$(basename "$f" .php)"
    [ "$slug" = "index" ] && continue
    fetch "/careers/$slug" "$DIST/careers/$slug.html"
done

# articles: article?slug=X -> article/<slug>.html, links rewritten below
ARTICLES="one-platform-myth ai-agents-rules killed-the-csv crm-hygiene month-end-two-days observability-revenue"
for slug in $ARTICLES; do
    fetch "/article?slug=$slug" "$DIST/article/$slug.html"
done

# rewrite dynamic links to clean static paths across all generated html
find "$DIST" -name '*.html' -print0 | xargs -0 sed -i '' \
    -e 's|article?slug=\([a-z0-9-]*\)|article/\1|g'

# point the form at the Vercel serverless function instead of send-mail.php
sed -i '' "s|/send-mail.php|/api/send-mail|g" "$DIST/js/main.js"

echo "Built $(find "$DIST" -name '*.html' | wc -l | tr -d ' ') pages into $DIST"
