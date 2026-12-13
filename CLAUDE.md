<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.4. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== herd rules ===

# Laravel Herd

- The application is served by Laravel Herd at `https?://[kebab-case-project-dir].test`. Use the `get-absolute-url` tool to generate valid URLs. Never run commands to serve the site. It is always available.
- Use the `herd` CLI to manage services, PHP versions, and sites (e.g. `herd sites`, `herd services:start <service>`, `herd php:list`). Run `herd list` to discover all available commands.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

# Context proiect Energix

Totul de mai jos e în afara blocului Boost, deci supraviețuiește la `php artisan boost:update`.

**Citește aceste fișiere înainte de a atinge codul.** Sunt sursa de adevăr pentru
proiect; nu deduce contextul din cod.

- @.claude/context/PROJECT.md — ce construim, stack verificat, capcane de mediu, rute
- @.claude/context/BUSINESS.md — nișa, servicii, **excluderi obligatorii**, ton
- @.claude/context/CONTACT.md — telefon, email, social, GTM, SMTP
- @.claude/context/DESIGN.md — tokens de culoare, tipografie, reguli responsive
- @.claude/context/DEPLOY-HOSTINGER.md — constrângeri shared hosting, redirect-uri SEO
- @.claude/context/SECURITY-NOTES.md — probleme moștenite din site-ul vechi
- @.claude/context/SEO.md — strategia SEO/AEO/GEO, harta de cuvinte-cheie, RO+RU

## Continuitate — Git e sursa de adevăr

- Contextul proiectului stă în repo, nu doar pe acest PC: `.claude/context/` mai sus, iar
  `docs/CONTINUITATE.md` are pașii pentru reluarea pe un PC nou și lista a ce rămâne local, cu motivul
  (regula userului din 2026-10-26).
- ⚠️ **Repo-ul `LaAngeli/energix` e PUBLIC.** Cât rămâne public, în el nu intră: detalii de
  infrastructură (IP-uri, useri, căi pe server), puncte slabe, memoria proiectului, date confidențiale
  ale clientului. Memoria proiectului rămâne în memoria automată, versionată în repo-ul privat
  `claude-config`. Când repo-ul devine privat, se mută în `.claude/memory/`, ca la celelalte proiecte.
- O sarcină care schimbă stadiul proiectului actualizează stadiul în același commit
  (`docs/CONTINUITATE.md` §4).
- `.git/hooks/pre-push` nu se clonează: copia lui versionată e în `.claude/git-hooks/`; pe un PC nou rulezi
  `bash .claude/git-hooks/install.sh`. Până când userul scrie acolo `.git/release-session`, nimic nu impune
  regula sesiunii de release.

## Push și deploy — doar sesiunea de release

Regula userului (2026-10-20), valabilă pentru ORICE sesiune care lucrează pe acest
proiect: checkout-ul principal, worktree-urile din `.claude/worktrees/*` și sesiunile
deschise în alt folder care ating repo-ul printr-o cale sau prin domeniul `energix.md`.

- **Doar sesiunea de release „Energix - Operational | Deploy"** face `git push`
  (inclusiv cutover-ul de mai jos), merge sau release pe GitHub, deploy (SSH / SCP /
  rsync către server, inclusiv simpla citire prin SSH) și orice operație pe Hostinger sau
  Cloudflare. ID-urile ei sunt în `.git/release-session`; pe ale tale le vezi cu
  `echo $CLAUDE_CODE_SESSION_ID $CLAUDE_CODE_HOST_SESSION_ID`.
- **Orice altă sesiune, după ce sarcina e îndeplinită cu succes, are voie doar la commit:**
  1. pe `laravel-rewrite` în checkout-ul principal sau într-un worktree, pe ramura lui;
  2. înainte de commit trec: `php artisan test --compact`,
     `vendor/bin/pint --dirty --format agent`, plus `npm run build` dacă a atins vederi,
     CSS sau JS (toate prin unealta PowerShell);
  3. căi explicite la `git add` (vezi mai jos), fără atribuiri de agent în mesaj;
  4. îi spune userului ramura, commitul și ce a verificat: „gata de push din sesiunea
     de release".
- Celelalte sesiuni **nu** fac push, nu deschid PR (un PR cere push), nu fac merge, nu fac
  deploy și nu oferă userului butoane pentru ele.
- Sesiunea de release aduce ramurile din worktree-uri în `laravel-rewrite`, rulează din nou
  testele și build-ul, apoi face push. Deploy face doar la comanda `deploy`.
- Regula e impusă tehnic în două straturi: hook-ul git `.git/hooks/pre-push` și garda
  PreToolUse `~/.claude/hooks/release-guard.cjs` din `~/.claude/settings.json`. Dacă un
  push sau un deploy e blocat, nu căuta altă cale (alt shell, `--no-verify`, API-ul GitHub,
  alt remote): raportează și oprește-te.
- Nu edita `.git/release-session`, hook-ul sau garda. Doar userul mută rolul, spunându-i
  direct noii sesiuni.

## Energix — o singură sesiune de release
Regula userului (2026-10-20), valabilă pentru ORICE sesiune care lucrează pe energix
(`C:\Users\LaAngeli\Documents\WebSites\energix`, inclusiv worktree-urile din `.claude/worktrees/*` și sesiunile
deschise în alt folder care ating repo-ul printr-o cale, prin numele lui sau prin domeniul `energix.md`):
- Doar sesiunea de release („Energix - Operational | Deploy") face `git push` (inclusiv cutover-ul
  `laravel-rewrite:main`), merge sau release pe GitHub, deploy (SSH / SCP / rsync) și orice operație pe
  Hostinger sau Cloudflare (în afară de tunelul `/tunel`, vezi „Prezentarea unui site local clienților").
  Identitatea ei e în `.git/release-session` din repo-ul principal; verifici a ta cu
  `echo $CLAUDE_CODE_SESSION_ID $CLAUDE_CODE_HOST_SESSION_ID`.
- Orice altă sesiune, după ce sarcina e îndeplinită cu succes, are voie doar la commit: pe `laravel-rewrite`
  în checkout-ul principal sau într-un worktree pe ramura lui, cu `php artisan test`, Pint și (când a atins
  vederi, CSS sau JS) `npm run build` verzi, căi explicite la `git add`, fără atribuiri de agent. Apoi îi spune
  userului ramura și commitul, gata de push. Nu face push, PR, merge sau deploy și nu oferă butoane pentru ele.
- Sesiunea de release aduce ramurile în `laravel-rewrite`, rulează testele și face push; deploy doar la
  comanda `deploy` a userului.
- Regula e impusă tehnic: hook-ul git `pre-push` din repo și garda generică `~/.claude/hooks/release-guard.cjs`
  din `~/.claude/settings.json`. Nu le ocoli și nu edita fișierul de ID — doar userul mută rolul, spunându-i
  direct noii sesiuni.
- Configurația gărzii pentru acest proiect (inclusiv excepțiile ei) e descrisă în `~/.claude/CLAUDE.md`,
  „Reguli de release pe proiect”: repo-ul e public, deci detaliile contului de hosting nu stau aici.
- Detalii: secțiunea „Push și deploy" din `CLAUDE.md`-ul proiectului.

## Flux de lucru: commit după fiecare task, deploy doar la comandă

Cerință directă a userului (2026-07-10; push-ul restrâns la sesiunea de release pe 2026-10-20).

### După fiecare task terminat și **verificat** că funcționează

Commit, fără să mai întrebi. Sesiunea de release face și push; celelalte se opresc la commit:

```bash
git add <cale1> <cale2> …   # DOAR fișierele atinse de task; NICIODATĂ `git add -A`
git commit -m "<mesaj descriptiv, in romana>"
git push                    # DOAR sesiunea de release; merge pe origin/laravel-rewrite
```

🔴 **Căi explicite, nu `git add -A`.** Cerință directă a userului (2026-07-10). Se pot
rula două sesiuni în paralel pe același repo; un `git add -A` din oricare le-ar înghiți
munca work-in-progress a celeilalte și ar băga într-un commit fișiere fără legătură cu
task-ul. Adaugă doar căile pe care le-ai atins tu. Verifică `git status` înainte de
commit: dacă apar modificări pe care nu le-ai făcut, **nu le include** — sunt ale altei
sesiuni.

„Verificat" înseamnă **dovadă**, nu impresie: testele trec, pagina se randează, comanda
returnează ce trebuie. Dacă un task a eșuat parțial sau e work-in-progress, **nu comite** —
spune ce nu merge. Un commit după fiecare task e util doar dacă fiecare commit e verde.

Înainte de commit, dacă ai atins fișiere PHP: `vendor/bin/pint --dirty --format agent`
(prin unealta PowerShell).

Nu comite niciodată secrete. `.env` e în `.gitignore` — verifică cu `git check-ignore .env`
dacă ai vreun dubiu, nu presupune.

### Deploy pe host: **doar** la comanda explicită `deploy`

Doar sesiunea de release, și nici ea fără cuvântul `deploy` din partea userului: până
atunci **nu** scrie nimic pe server — fără `rsync`, fără `scp`, fără `ssh ... 'mv/ln/rm'`,
fără `artisan` remote. Citirea prin SSH (inspecție, `ls`) îi e permisă oricând.
`curl -I` pe site e permis oricărei sesiuni.

La `deploy` se urmează pas cu pas `.claude/context/DEPLOY-HOSTINGER.md`.

### `git push --force origin laravel-rewrite:main`

Ăsta e cutover-ul pe GitHub. Nu e „push". **Nu-l face niciodată din proprie inițiativă**,
nici după un task reușit. Doar sesiunea de release, doar la cerere explicită.

## Reguli scurte, non-negociabile

1. **`php` din unealta Bash este 8.3 (Laragon) și crapă.** Rulează `php` / `artisan` /
   `pint` **prin unealta PowerShell**, unde se rezolvă la Herd PHP 8.4.
2. Site de **prezentare**: fără autentificare, fără cabinet, fără vânzări online.
3. Se exclud complet: orice **certificare/autorizare**, **„Smart Home"/automatizări**,
   **„Audit Energetic"** și orice **serviciu de reparații/mentenanță/urgențe** — site-ul
   vinde DOAR instalații complete de la zero. Detalii și grep-uri în `BUSINESS.md`;
   garda automată e `tests/Feature/ContentExclusionsTest.php`.
4. Datele de contact se citesc din config (`config/energix.php`), nu se hardcodează în Blade.
   **Tot textul** stă în `lang/ro/site.php` și `lang/ru/site.php` — site-ul e bilingv.
   Orice text nou se adaugă în AMBELE, altfel `ContentTest` pică.
5. Mobile-first. Clientul a cerut explicit accent pe design și responsivitate.
6. Site-ul vechi (`C:\xampp\htdocs\energix`) e **doar referință de conținut**. Codul lui
   nu se copiază — are probleme de securitate documentate.
