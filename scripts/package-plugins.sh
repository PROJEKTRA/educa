#!/usr/bin/env bash
# Packs every Educa plugin into its own zip for the Moodle plugin installer: dist/<type>_<name>.zip,
# with the plugin folder as the top-level entry. Needs zip or bsdtar (Windows 10+, macOS).
# GNU tar (Git Bash) cannot write zip files: it would silently write a tar archive named .zip.
set -euo pipefail
cd "$(dirname "$0")/.."
rm -rf dist
mkdir -p dist

if command -v zip >/dev/null 2>&1; then
  archiver=zip
else
  archiver=
  for candidate in bsdtar /c/Windows/System32/tar.exe tar; do
    if "$candidate" --version 2>/dev/null | grep -q bsdtar; then archiver=$candidate; break; fi
  done
  [ -n "$archiver" ] || { echo "No tool that writes zip files: install zip or bsdtar." >&2; exit 1; }
fi

# pack <zip file> <folder to start in> <entries...>
pack() {
  local out=$1 base=$2
  shift 2
  if [ "$archiver" = zip ]; then
    (cd "$base" && zip -qr "$out" "$@")
  else
    "$archiver" -a -c -f "$out" -C "$base" "$@"
  fi
}
count=0
for dir in plugins/theme/* plugins/local/* plugins/blocks/*; do
  [ -f "$dir/version.php" ] || continue
  type=$(basename "$(dirname "$dir")")
  [ "$type" = "blocks" ] && type=block
  name=$(basename "$dir")
  out="$PWD/dist/${type}_${name}.zip"
  pack "$out" "$(dirname "$dir")" "$name"
  count=$((count + 1))
done
echo "$count zips in dist/"

# One archive with the whole tree (theme/, local/, blocks/) for copying into a Moodle folder.
pack "$PWD/dist/educa-all-plugins.zip" plugins theme local blocks
echo "dist/educa-all-plugins.zip written"
