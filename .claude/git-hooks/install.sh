#!/usr/bin/env bash
# Instalează hook-urile Git ale proiectului. .git/hooks/ nu se clonează, așa că sursa lor versionată
# stă aici, în .claude/git-hooks/. Rulează scriptul o dată după clonare (PC nou) și după ce schimbi un hook.
# Un hook local diferit de cel versionat e păstrat ca <nume>.bak-<dată> înainte să fie înlocuit.
set -euo pipefail
src="$(cd "$(dirname "$0")" && pwd)"
dest="$(git -C "$src" rev-parse --path-format=absolute --git-common-dir)/hooks"
mkdir -p "$dest"
for f in "$src"/*; do
  name="$(basename "$f")"
  case "$name" in install.sh | README.md) continue ;; esac
  if [ -f "$dest/$name" ] && ! cmp -s "$f" "$dest/$name"; then
    cp "$dest/$name" "$dest/$name.bak-$(date +%Y%m%d-%H%M%S)"
    echo "păstrat hook-ul local vechi: $name.bak-*"
  fi
  cp "$f" "$dest/$name"
  chmod +x "$dest/$name"
  echo "instalat: $name"
done
