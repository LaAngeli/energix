# Continuitate — Energix

Cum se reia lucrul la acest proiect de pe orice PC, din Git. Regula generală: Git e sursa de
adevăr pentru cod, instrucțiuni, documentație și context. Ce lipsește din repo nu ajunge pe alt
PC; lista de mai jos spune exact ce rămâne local și de unde se ia.

Actualizat: 2026-10-26.

## 1. Harta contextului

Standardul-țintă (regula userului din 2026-10-26): `CLAUDE.md` și `.claude/` (skills, context,
`settings.json`, `launch.json`) sunt versionate; `.claude/settings.local.json` și `.claude/worktrees/` nu sunt.
Configurația globală Claude (CLAUDE.md global, skill-urile globale, hook-urile din `~/.claude/hooks/`) stă
într-un repo privat separat, `claude-config`, clonat în `~/.claude`.

**Excepție la Energix: repo-ul `LaAngeli/energix` e PUBLIC.** De aceea memoria proiectului NU intră în
repo cât timp rămâne public: ea rămâne în afara lui, în repo-ul privat `claude-config` (în memoria automată,
`~/.claude/projects/<cheie>/memory/`). Când ownerul face repo-ul privat, se mută în `.claude/memory/`
(index `MEMORY.md`, importat din `CLAUDE.md`), ca la celelalte proiecte. Cât e public, în repo nu intră nici
detalii de infrastructură, nici puncte slabe, nici date confidențiale ale clientului; documentația de deploy
este privată.

| Ce cauți | Unde e |
|---|---|
| Instrucțiunile pentru agent (se încarcă singure) | `CLAUDE.md`: blocul Boost, apoi „Context proiect Energix” (importă fișierele din `.claude/context/`), „Continuitate”, „Push și deploy”, „Flux de lucru”, „Reguli scurte, non-negociabile”. Nu există `AGENTS.md`. |
| Memoria proiectului: fapte, decizii, capcane | În afara repo-ului (vezi mai sus): `claude-config`, `~/.claude/projects/C--Users-LaAngeli-Documents-WebSites-energix/memory/`, index `MEMORY.md`. De citit întâi: `project-energix-presentation-site.md`, `project-energix-content-exclusions.md`, `project-energix-bilingual-seo.md`, `project-energix-brand-palette.md`, `project-energix-php-version-trap.md`, `reference-energix-business-context.md`. |
| Skill-urile proiectului | `.claude/skills/`: `infer-conventions`, `laravel-best-practices`, `testing-best-practices`, `tailwindcss-development` (instalate de Boost, vezi `boost.json`) |
| Specificații / plan / sarcini | Nu există un plan de implementare sau o specificație separată. Contextul stă în `.claude/context/`: `PROJECT.md` (scop, stack, rute RO/RU, Git), `BUSINESS.md` (nișă, servicii, excluderi obligatorii, ton), `CONTACT.md` (date de contact; în cod, sursa lor e `config/energix.php`), `DESIGN.md` (paletă, tipografie, conceptul vizual), `SEO.md` (strategia SEO/AEO/GEO) |
| Decizii tehnice și motivele lor | `BUSINESS.md` § „Decizii luate (2026-07-10)”; `PROJECT.md` (stack confirmat, localizare, Git); `DESIGN.md` (decizii de design, cu măsurătorile din browser). Gărzile automate: `tests/Feature/ContentExclusionsTest.php` (excluderile, în RO și RU), `ContentTest.php` (paritatea cheilor RO/RU) |
| Întrebări deschise | `BUSINESS.md` § „Întrebări încă deschise”; `SEO.md` § „Ce rămâne de făcut” |
| Stadiul curent | §4 din acest document (proiectul nu are alt fișier de stadiu) |
| Documentația de deploy | `.claude/context/DEPLOY-HOSTINGER.md`. ⚠️ Azi e în repo-ul public, cu detalii de infrastructură (vezi §4): ori repo-ul devine privat, ori documentul iese din el |
| Skill-uri globale folosite aici (din `claude-config`, nu din acest repo) | `frontend-design` (direcția vizuală, înainte de markup), `tunel` (previzualizare la client printr-un tunel Cloudflare), `seo-audit` (după rutarea din `CLAUDE.md` global: pluginul `marketing:seo-audit`, care nu e în `claude-config`) |

## 2. Reluarea pe un PC nou

### Ce trebuie instalat
- PHP 8.4 prin Herd. `composer.json` cere `^8.3`, dar `composer.lock` aduce pachete Symfony 8 care cer
  `>= 8.4.1`, iar `vendor/composer/platform_check.php` refuză 8.3. Composer.
- Node `^20.19 || >=22.12` (cerința Vite 8) cu npm. Prima rulare a `npm run build` descarcă fonturile prin
  `laravel-vite-plugin` (furnizorul Bunny), deci are nevoie de internet.
- Fără bază de date: sesiuni și cache `file`, coadă `sync`; `DB_CONNECTION=sqlite` din `.env.example` e doar un
  fallback inert. Fără migrări, fără seed-uri.
- Pachete-cheie: Laravel 13 (lock: 13.19.0), Tailwind 4, Vite 8; dev: Pest 4, Pint, Laravel Boost.
- Opțional: ImageMagick 7, doar pentru regenerarea cartonașelor Open Graph (comenzile sunt în
  `.claude/context/DESIGN.md`).
- Git, Git LFS (în acest proiect nu există fișiere LFS), GitHub CLI (`gh`), Claude Code / aplicația Claude.
- Configurația globală Claude: repo-ul `claude-config` în `~/.claude` (pașii: `~/.claude/setup/PC-NOU.md`).

### Pași
1. Clonează în aceeași cale ca pe PC-ul vechi, fiindcă hook-urile și gărzile folosesc calea. Ramura de lucru
   e `laravel-rewrite`; pe GitHub, `main` e doar un strămoș al ei (verificat local la 2026-10-26), de aceea
   clonezi explicit ramura de lucru:
   `git clone --branch laravel-rewrite https://github.com/LaAngeli/energix.git C:\Users\LaAngeli\Documents\WebSites\energix`
2. `composer install` și `npm ci`. (Scripturile din skeleton nu se potrivesc aici: `composer setup` rulează
   `migrate`, iar `composer dev` pornește `artisan serve` și `queue:listen`, în timp ce `CLAUDE.md` spune să nu
   pornești `artisan serve`, fiindcă Herd servește site-ul. Pentru HMR: `npm run dev`.)
3. `.env`: `copy .env.example .env`, apoi `php artisan key:generate`. Local nu e nevoie de niciun secret
   (`MAIL_MAILER=log`: mailurile ajung în `storage/logs/laravel.log`). Cheile care poartă secrete în
   producție sunt `MAIL_USERNAME` și `MAIL_PASSWORD`; valorile lor: documentația de deploy, privată.
4. Baza de date: nu e nevoie de niciuna.
5. `npm run build`, apoi leagă folderul în Herd, din rădăcina proiectului: `herd link energix --secure`.
   Site-ul răspunde la `https://energix.test` (RO la `/`, RU sub `/ru`); Herd îl servește din checkout-ul
   principal. Verifică: `php artisan test --compact`. Pe PC-ul vechi, `php` din Bash era altă versiune decât cea
   din Herd: rulează `php`, `artisan` și `pint` din PowerShell (`CLAUDE.md`, „Reguli scurte” #1; memoria
   `project-energix-php-version-trap.md`).
6. Hook-urile Git: `bash .claude/git-hooks/install.sh` (`.git/hooks/` nu se clonează).
7. Sesiunea de release: ID-ul ei din `.git/release-session` e local fiecărui PC și îl stabilește doar userul,
   spunându-i direct sesiunii noi. Cât fișierul lipsește, regula nu e impusă.

### Ce nu e în Git și se aduce separat

| Fișier / director | De ce nu e în Git | De unde se ia pe un PC nou |
|---|---|---|
| `.env` | configurație locală, ignorat | se regenerează din `.env.example` + `php artisan key:generate`; valorile de producție: documentația de deploy, privată |
| `.claude/settings.local.json` | starea locală a uneltei (permisiuni aprobate) | nu se transferă; se recreează aprobând cererile de permisiune |
| `database/database.sqlite` | ignorat prin `database/.gitignore`; site-ul nu folosește baza de date | nu e necesar |
| Ramura locală `legacy-static-site` și tagul `site-static-2024` (istoria site-ului static vechi) | nepublicate deliberat, nu se urcă pe GitHub; motivul e consemnat în documentația privată | nu se transferă prin GitHub; dacă o vrea pe PC-ul nou, ownerul o mută cu `git bundle` pe un canal sigur `<de completat: decide ownerul>` |
| `C:\xampp\htdocs\energix` (site-ul static vechi, copie de lucru la același commit ca `legacy-static-site`) | în afara repo-ului; doar referință de conținut | nu e necesar pentru lucru |
| Memoria proiectului | repo public (vezi §1) | `claude-config` clonat în `~/.claude` |
| Accesul la server (cheia SSH, aliasul) | secret, global | `~/.claude/setup/PC-NOU.md` (cheie nouă în hPanel sau transfer pe un canal sigur); doar sesiunea de release |
| `.git/hooks/pre-push` | `.git/hooks/` nu se clonează | `bash .claude/git-hooks/install.sh` |
| `.git/release-session` | ID-urile sesiunii de release țin de un PC | le scrie doar ownerul, pe PC-ul nou |

`.git/info/exclude` nu are intrări proprii (doar comentariile implicite). `vendor/`, `node_modules/`,
`public/build/` și cache-urile din `storage/` și `bootstrap/cache/` se regenerează (`composer install`,
`npm ci`, `npm run build`).

## 3. Înainte să schimbi PC-ul

1. Tot ce e terminat e comis, după regulile de commit din `CLAUDE.md`.
2. Toate ramurile sunt publicate: `git log --branches --not --remotes --oneline` nu afișează nimic.
   Push-ul îl face doar sesiunea de release „Energix - Operational | Deploy” (ramura de lucru:
   `laravel-rewrite`) sau userul, din terminalul lui. Excepție: ramura `legacy-static-site` nu se publică
   niciodată, deci cele 5 commituri ale ei apar mereu în listă.
3. Fișierele din tabelul de mai sus care nu se pot regenera le transferi pe un canal sigur, nu prin Git.

## 4. Stadiul și problemele cunoscute

- Stadiul se ține aici, în acest paragraf: proiectul nu are alt fișier de stadiu. Ce mai e de făcut stă și în
  `.claude/context/BUSINESS.md` (§ „Întrebări încă deschise”) și `.claude/context/SEO.md` (§ „Ce rămâne de
  făcut”). Fiecare sarcină care schimbă stadiul îl actualizează aici, în același commit.
  - Făcut (din istoricul Git, ultima lucrare de produs: 2026-07-12): site-ul bilingv RO/RU, cu pagina de
    acasă, serviciile (pilon + trei segmente: apartamente, case, industriale), galerie, despre, contacte și
    cele trei pagini legale; formular de contact cu validare, notificare prin e-mail și confirmare către
    client; SEO/AEO/GEO (canonical, hreflang, sitemap, `llms.txt`, JSON-LD, cartonașe Open Graph pe limbă);
    corecturi de accesibilitate după un raport Lighthouse (mobil); teste Pest în `tests/Feature/`.
  - De făcut, blocat pe date de la client: fotografii reale ale lucrărilor (galeria are acum imagini stock),
    confirmarea cifrelor ascunse, adresa/coordonatele/prețul pentru JSON-LD, recenzii, handle vanity pe
    Facebook, Google Business Profile, conectarea Ahrefs / Search Console.
  - Producție: `energix.md` e live pe aplicația Laravel. Ultimul deploy: 2026-12-13, codul din `9b7ff3f`
    (Laravel 13.46, dependențele fără avertismente de securitate), verificat cu `curl` pe pagini,
    redirecturi și canonical. Copia de dinainte e păstrată pe server, pentru revenire.
  - Ultima rulare a suitei de teste: 2026-12-13, pe codul din `9b7ff3f`: 233 de teste Pest 5, toate verzi.
- Probleme cunoscute și capcane: `CLAUDE.md` („Reguli scurte, non-negociabile”), `.claude/context/PROJECT.md`
  („Capcană de mediu”, „Cum funcționează localizarea”), `.claude/context/DESIGN.md` („Capcane plătite deja”);
  memoriile `project-energix-php-version-trap.md` și `project-energix-bilingual-seo.md`.
- De aliniat: `.claude/context/PROJECT.md` spune că `origin/main` e încă site-ul vechi și că înlocuirea lui pe
  GitHub nu s-a făcut, iar `CLAUDE.md` o tratează ca pas viitor. Local, `origin/main` (`1b5e02e`) este strămoș al
  lui `laravel-rewrite`, iar reflog-ul lui `origin/main` arată o actualizare prin push la 2026-07-11.
  `<de completat: confirmă starea reală pe GitHub și corectează cele două fișiere>`
- ⚠️ **Repo public.** Unele fișiere din `.claude/context/` (deploy, securitate) au detalii care nu au loc
  într-un repo public. Le scoate din istoric doar trecerea repo-ului pe privat: e decizia userului, iar
  detaliile sunt în notele private din `claude-config`. Până atunci, aici nu se adaugă nimic de acest fel.
- Starea Git la 2026-10-26 (instantaneu; verifică din nou cu comenzile din §3): ramura curentă
  `laravel-rewrite`, cu upstream `origin/laravel-rewrite`; nepublicate: `5fe509b` și commitul care introduce acest
  document. `legacy-static-site` (`81deede`) are upstream `origin/main`, dar istoriile sunt disjuncte
  (ahead 5, behind 39), așa că cele 5 commituri ale ei (`81a48e5` … `81deede`) nu sunt pe niciun remote, deliberat.
  Worktree-uri: doar checkout-ul principal. Niciun stash.
