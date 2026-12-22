#!/usr/bin/env bash
# Packs every Educa plugin into its own zip for the Moodle plugin installer: dist/<type>_<name>.zip,
# with the plugin folder as the top-level entry. Needs bsdtar (Windows 10+, macOS) or zip.
set -euo pipefail
cd "$(dirname "$0")/.."
rm -rf dist
mkdir -p dist
count=0
for dir in plugins/theme/* plugins/local/* plugins/blocks/*; do
  [ -f "$dir/version.php" ] || continue
  type=$(basename "$(dirname "$dir")")
  [ "$type" = "blocks" ] && type=block
  name=$(basename "$dir")
  out="$PWD/dist/${type}_${name}.zip"
  if command -v zip >/dev/null 2>&1; then
    (cd "$(dirname "$dir")" && zip -qr "$out" "$name")
  else
    tar -a -c -f "$out" -C "$(dirname "$dir")" "$name"
  fi
  count=$((count + 1))
done
echo "$count zips in dist/"

# One archive with the whole tree (theme/, local/, blocks/) for copying into a Moodle folder.
if command -v zip >/dev/null 2>&1; then
  (cd plugins && zip -qr "$PWD/../dist/educa-all-plugins.zip" theme local blocks)
else
  tar -a -c -f "$PWD/dist/educa-all-plugins.zip" -C plugins theme local blocks
fi
echo "dist/educa-all-plugins.zip written"
