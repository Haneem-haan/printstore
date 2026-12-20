#!/bin/sh
# One-shot deploy + database migration for printstore.qa on Hostinger shared hosting.
#
# Usage (SSH or a one-time cron job):
#   /bin/sh hostinger-deploy.sh <commit-sha>
#
# - Extracts the given commit of github.com/Haneem-haan/printstore over the site.
#   Files that are not in the repository (.env, uploaded images, customer artwork)
#   are left untouched.
# - Removes the old SQL dump folders from the web root.
# - Runs the CodeIgniter migrations (php index.php migrate).
# Runs only once per commit: a marker file stops cron repeats.

SHA="${1:?usage: hostinger-deploy.sh <commit-sha>}"
SITE="$HOME/domains/printstore.qa/public_html"
LOG="$SITE/application/logs/deploy-$SHA.log"
MARK="$HOME/.printstore-deployed-$SHA"
PHP="${PHP:-/usr/bin/php}"

[ -f "$MARK" ] && exit 0
touch "$MARK"

exec >>"$LOG" 2>&1
set -eu
echo "== deploy $SHA at $(date)"
cd "$SITE"

TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
curl -sSfL "https://codeload.github.com/Haneem-haan/printstore/tar.gz/$SHA" -o "$TMP/src.tgz"
tar xzf "$TMP/src.tgz" -C "$TMP"
SRC="$(find "$TMP" -mindepth 1 -maxdepth 1 -type d | head -n 1)"
[ -f "$SRC/index.php" ] || { echo "unexpected archive layout"; exit 1; }
cp -R "$SRC"/. "$SITE"/
echo "files updated"

rm -rf "$SITE/database" "$SITE/database schema"
echo "removed SQL dump folders"

"$PHP" index.php migrate
"$PHP" index.php migrate status
echo "== done at $(date)"
