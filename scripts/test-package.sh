#!/usr/bin/env bash
# The packages must be real zip files with the plugin folder on top: Moodle's installer rejects anything else.
set -euo pipefail
cd "$(dirname "$0")/.."
bash scripts/package-plugins.sh >/dev/null

fail() { echo "FAIL: $1" >&2; exit 1; }

for file in dist/*.zip; do
  [ "$(head -c 2 "$file")" = "PK" ] || fail "not a zip file: $file"
done

plugins=$(ls plugins/theme/*/version.php plugins/local/*/version.php plugins/blocks/*/version.php | wc -l)
zips=$(ls dist/*.zip | wc -l)
[ "$zips" -eq $((plugins + 1)) ] || fail "$zips zip files for $plugins plugins and one combined archive"

single=$(unzip -Z1 dist/theme_educa.zip)
grep -qx 'educa/version.php' <<< "$single" || fail "theme_educa.zip has no educa/version.php at the top"
combined=$(unzip -Z1 dist/educa-all-plugins.zip)
grep -qx 'theme/educa/version.php' <<< "$combined" || fail "the combined archive has no theme/educa/version.php"

echo "OK: $zips zip files"
