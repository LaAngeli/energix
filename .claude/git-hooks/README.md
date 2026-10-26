# Hook-urile Git ale proiectului

Hook-urile active stau în `.git/hooks/`, iar Git nu le clonează niciodată. Aici e copia lor versionată,
ca să existe și pe un PC nou.

- **PC nou / clonă nouă:** `bash .claude/git-hooks/install.sh`.
- **După ce schimbi un hook activ:** copiezi fișierul din `.git/hooks/` aici, în același commit cu
  motivul. Diferențele le vezi cu
  `for f in .claude/git-hooks/*; do n=$(basename "$f"); cmp -s "$f" ".git/hooks/$n" || echo "diferă: $n"; done`
  (în afară de `install.sh` și `README.md`).
- **Sesiunea de release:** hook-ul `pre-push` și garda globală `~/.claude/hooks/release-guard.cjs`
  citesc ID-urile sesiunii de release din `.git/release-session`. Fișierul nu e în Git: ID-urile de
  sesiune țin de un PC. **Cât lipsește, regula nu e impusă: orice sesiune poate face push.** Pe un PC
  nou, doar userul desemnează sesiunea de release și scrie ID-ul ei în fișier.
