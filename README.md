<p align="center"><img src="docs/logo.svg" alt="Clinical Trial Finder" width="128"></p>

<h1 align="center">Clinical Trial Finder</h1>

<h3 align="center">Import clinical studies from ClinicalTrials.gov, search them, and get an email when studies you follow open, change or start recruiting.</h3>

<p align="center">
  <a href="README.md">English</a> · <a href="README.pt-BR.md">Português (Brasil)</a> · <a href="README.es.md">Español</a> · <a href="README.zh-CN.md">简体中文</a> · <a href="README.zh-TW.md">繁體中文</a> · <a href="README.ja.md">日本語</a> · <a href="README.ko.md">한국어</a>
</p>

<p align="center">
  <img alt="PHP 8.6" src="https://img.shields.io/badge/PHP-8.6-777BB4?style=flat-square&logo=php&logoColor=white">
  <img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white">
  <img alt="Vue 3" src="https://img.shields.io/badge/Vue-3-4FC08D?style=flat-square&logo=vuedotjs&logoColor=white">
  <img alt="TypeScript 7" src="https://img.shields.io/badge/TypeScript-7-3178C6?style=flat-square&logo=typescript&logoColor=white">
  <img alt="Node.js 26" src="https://img.shields.io/badge/Node.js-26-5FA04E?style=flat-square&logo=nodedotjs&logoColor=white">
  <img alt="npm 12.2.3" src="https://img.shields.io/badge/npm-12.2.3-CB3837?style=flat-square&logo=npm&logoColor=white">
  <img alt="MySQL 8.4" src="https://img.shields.io/badge/MySQL-8.4-4479A1?style=flat-square&logo=mysql&logoColor=white">
  <img alt="Redis 8.10" src="https://img.shields.io/badge/Redis-8.10-FF4438?style=flat-square&logo=redis&logoColor=white">
  <img alt="Status: early development" src="https://img.shields.io/badge/status-early_development-orange?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0id2hpdGUiIGQ9Ik0yMi43IDE5bC05LjEtOS4xYy45LTIuMy40LTUtMS41LTYuOS0yLTItNS0yLjQtNy40LTEuM0w5IDYgNiA5IDEuNiA0LjdDLjQgNy4xLjkgMTAuMSAyLjkgMTIuMWMxLjkgMS45IDQuNiAyLjQgNi45IDEuNWw5LjEgOS4xYy40LjQgMSAuNCAxLjQgMGwyLjMtMi4zYy41LS40LjUtMS4xLjEtMS40eiIvPjwvc3ZnPg%3D%3D">
  <a href="https://github.com/czarist/clinical-trial-watcher/actions/workflows/ci.yml"><img alt="Tests" src="https://img.shields.io/github/actions/workflow/status/czarist/clinical-trial-watcher/ci.yml?branch=main&label=tests&logo=githubactions&logoColor=white&style=flat-square"></a>
  <a href="https://github.com/czarist/clinical-trial-watcher/actions/workflows/packages.yml"><img alt="Packages audit" src="https://img.shields.io/github/actions/workflow/status/czarist/clinical-trial-watcher/packages.yml?branch=main&label=packages&logo=dependabot&logoColor=white&style=flat-square"></a>
  <img alt="Tailwind CSS 4" src="https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white">
  <img alt="Font Awesome 7" src="https://img.shields.io/badge/Font%20Awesome-7-538DD7?style=flat-square&logo=fontawesome&logoColor=white">
  <img alt="AOS 2.3" src="https://img.shields.io/badge/AOS-2.3-1E88E5?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0iI2ZmZiIgZD0iTTEyIDJsNyA3aC00djZIOVY5SDV6Ii8%2BPHJlY3QgZmlsbD0iI2ZmZiIgeD0iNSIgeT0iMTciIHdpZHRoPSIxNCIgaGVpZ2h0PSIyIiByeD0iMSIgb3BhY2l0eT0iLjciLz48cmVjdCBmaWxsPSIjZmZmIiB4PSI3IiB5PSIyMC41IiB3aWR0aD0iMTAiIGhlaWdodD0iMS41IiByeD0iLjc1IiBvcGFjaXR5PSIuNCIvPjwvc3ZnPg%3D%3D">
  <img alt="Vite 8.3.8" src="https://img.shields.io/badge/Vite-8.3.8-646CFF?style=flat-square&logo=vite&logoColor=white">
  <img alt="Stripe" src="https://img.shields.io/badge/billing-Stripe-635BFF?style=flat-square&logo=stripe&logoColor=white">
  <img alt="Auth: JWT" src="https://img.shields.io/badge/auth-JWT-000000?style=flat-square&logo=jsonwebtokens&logoColor=white">
  <img alt="Docker 29.9.3" src="https://img.shields.io/badge/Docker-29.9.3-2496ED?style=flat-square&logo=docker&logoColor=white">
  <img alt="Nginx 1.30" src="https://img.shields.io/badge/Nginx-1.30-009639?style=flat-square&logo=nginx&logoColor=white">
  <img alt="Mailpit 1.34" src="https://img.shields.io/badge/Mailpit-1.34-0B6FB8?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0iI2ZmZiIgZD0iTTIgNWgyMHYxNEgyem0yIDJ2LjVsOCA1IDgtNVY3bC04IDV6Ii8%2BPC9zdmc%2B">
  <img alt="License: MIT" src="https://img.shields.io/badge/license-MIT-blue?style=flat-square&logo=opensourceinitiative&logoColor=white">
</p>

<p align="center">
  <a href="#features">Features</a> ·
  <a href="#stack">Stack</a> ·
  <a href="#quick-start">Quick start</a> ·
  <a href="#api">API</a> ·
  <a href="#how-it-works">How it works</a> ·
  <a href="#development">Development</a> ·
  <a href="ROADMAP.md">Roadmap</a> ·
  <a href="CHANGELOG.md">Changelog</a>
</p>

## Features

### Import from ClinicalTrials.gov

- **The whole registry, then only what changed.** `php artisan clinicaltrials:fetch` reads the production API v2 (`https://clinicaltrials.gov/api/v2/studies`, TLS verified), follows `nextPageToken` through every page, and records each run. Later runs ask only for studies updated since the last successful run.
- **Runs every day.** At 03:00 (`CLINICAL_TRIALS_SCHEDULE_TIME`) the scheduler queues an import of every registry that may run (not waiting for an operator key or a written permission). The `importer` worker runs them one at a time on the `imports` queue connection, whose `retry_after` (`IMPORTS_QUEUE_RETRY_AFTER`, 6 h 15 min) outlasts an import, so a long import is never started twice.
- **Safe to repeat.** Studies are matched by NCT number. Each study and its related lists are saved in one transaction, and every list is replaced with the current one, including empty lists. A study that fails is rolled back and counted; the run continues.
- **Failures are explicit.** Rate limits (HTTP 429), server errors and connection failures are retried with exponential backoff, a bounded number of times. A run that cannot read the registry is recorded as failed and the command exits with an error.
- **Changes are tracked with before-and-after values.** A new study is recorded as new and becomes the baseline. On later imports the overall recruitment status, the sites (added, removed, or with a changed site status), the start and completion dates (with their original precision: a month-only date stays a month) and posted results are compared and stored as structured details. Site lists are compared by facility and place, so a change in the order the registry lists them is not a change. Each change has a stable fingerprint, so a retried or repeated import cannot record it, or notify it, twice.
- **Partial dates are normalized** (`2024` → `2024-01-01`, `2024-06` → `2024-06-01`), and the full study payload is kept in `raw_json`.

### Other registries

Twelve more registries can be imported with `php artisan clinicaltrials:fetch --source=<key>`. The daily schedule imports them too.

| Key | Registry | Read by | Incremental | Commercial use |
|---|---|---|---|---|
| `ctis` | CTIS (EU/EEA) | Portal JSON API | Yes (last update) | Yes, crediting EMA |
| `isrctn` | ISRCTN | XML API | Yes (last edit) | Yes (CC BY / CC0) |
| `euctr` | EU Clinical Trials Register | Plain-text export | New trials only | Yes, crediting the register |
| `drks` | DRKS (Germany) | JSON dump; only CC BY 4.0 records (registered or updated from 2025). Its robots.txt (`Disallow: /*#downloadModal`, read as `Disallow: /*`) is not applied; the dump is a public download. | Yes (last update) | Yes (CC BY 4.0) |
| `reec` | REEC (Spain) | REST API | Last 90 days of registrations | Yes, citing AEMPS |
| `rebec` | ReBEC (Brazil) | Web pages | Yes (last approval) | Yes (permission granted) |
| `renis` | RENIS (Argentina) | XLSX file | No | Yes (CC BY 4.0) |
| `health_canada` | Health Canada | JSON API | No | Yes (OGL Canada) |
| `tfda` | TFDA (Taiwan) | ZIP of CSV | No | Yes (Open Government Data License) |
| `ppb_kenya` | Pharmacy and Poisons Board (Kenya) | Web pages | Yes (approval date) | Yes (permission granted) |
| `eda_egypt` | Egyptian Drug Authority | PDF | No | Yes (permission granted) |
| `moz_ukraine` | Ministry of Health of Ukraine orders | PDF annexes | Newest orders | Yes (permission granted) |

Eight more importers are built and tested but stay off until the operator provides what the registry requires:

| Key | Registry | Read by | Needs | Commercial use |
|---|---|---|---|---|
| `nci_cts` | NCI Clinical Trials Search API (US, cancer) | JSON API; trials link to their ClinicalTrials.gov records | `REGISTRY_NCI_CTS_API_KEY` | Yes, crediting NCI |
| `mfds` | MFDS approved trial plans (South Korea) | data.go.kr API | `REGISTRY_MFDS_SERVICE_KEY` | Yes |
| `cris` | CRIS (South Korea) | data.go.kr API | `REGISTRY_CRIS_SERVICE_KEY` | Yes (permission granted) |
| `anzctr` | ANZCTR (Australia and New Zealand) | Web pages | Written permission, `REGISTRY_PERMISSION_ANZCTR` | Yes (permission granted) |
| `umin` | UMIN-CTR (Japan) | Daily CSV dump | Written permission, `REGISTRY_PERMISSION_UMIN` | Yes (permission granted) |
| `hra` | HRA research summaries (UK) | Web pages | Written permission, `REGISTRY_PERMISSION_HRA` | Yes (permission granted) |
| `sukl` | SÚKL (Czechia) | Search API of the website | Written permission, `REGISTRY_PERMISSION_SUKL` | Yes (permission granted) |
| `orphanet` | Orphanet clinical trials | Orphadata XML dump | An Orphanet-AISBL contract, `REGISTRY_PERMISSION_ORPHANET` and `REGISTRY_ORPHANET_DUMP_URL` | Yes (permission granted) |

The mappings of the key-protected APIs were built from their documentation with synthetic fixtures, because no key was available; check them on the first live run. UMIN's mapping was checked against its dump of 2026-12-06. The EDA PDF is read with a fixed character pitch, so its columns keep the same position on every page; every row of the edition of 14/10/2026 was checked against the published PDF. A new layout can still move words between columns, so check the published PDF before relying on an EDA record.

- **Every importer passed a legal review** recorded in its source class and in [docs/registries-evaluation.md](docs/registries-evaluation.md) (section 7), which also lists the registries that cannot be imported yet and what each one needs (WHO ICTRP, UMIN-CTR, CRIS, ANZCTR, HRA and others).
- **The operator holds permission for commercial use of every registry**, so records from all of them can appear in AI digests. A registry added later whose reuse is not cleared is marked `commercialUse: false` and left out of AI digests.
- **Polite access.** Requests carry a user agent with a contact address (`REGISTRY_CONTACT`, required for downloads and web pages), follow the Crawl-delay of robots.txt for downloads and web pages (its Disallow rules are not applied: these are public registry pages), go one at a time per registry at least `REGISTRY_MIN_INTERVAL_MS` apart, and are retried a bounded number of times. A login, captcha or HTTP 401/403 stops the run: ask the registry for permission or an export instead. A download shorter than its declared length is fetched again and never stored. TLS certificates are always verified; when a registry server omits an intermediate certificate (RENIS), the public intermediate in `resources/certificates/registry-intermediates.pem` completes the chain. Nothing is ever worked around.
- **Stored pages.** Every response body is stored (`storage/app/registry-raw/`) with its `ETag`/`Last-Modified`, so unchanged pages are not downloaded again, and `clinicaltrials:fetch --source=<key> --from-cache` parses the stored pages again after a parser fix (pass the same `--since` or `--full` as the run being repeated).
- **The record as published** (XML, CSV row, web page, PDF text) is kept with each study, and a study whose normalized content did not change is not rewritten.
- **Layout changes.** A full run of a registry read by download or web page that parses far fewer records than the last one, or any run whose share of filled fields drops sharply, is recorded as `partial` with the reason. Imports never delete studies.

### Duplicate registrations

Each record keeps its registry (`source`) and its identifier there (`source_id`), unique per registry, so importing a record again updates it. The registries are listed in `config/registries.php`.

- **Studies registered more than once are shown once.** Each record's registry identifiers (its own and the ones it cites, such as an ISRCTN or EudraCT number among ClinicalTrials.gov secondary IDs) are normalized (`ISRCTN 12345678` and `isrctn12345678` are the same) and compared. Records that share one are linked and grouped: the record of the registry listed first in `config/registries.php` is shown, the others are kept as its other registrations. Sponsor protocol numbers, grant numbers and titles are never used to merge studies.
- **Doubtful matches wait for a person.** Two records of the same registry that share an identifier, or a group that would hold two records of one registry, are not merged: their links are marked `conflict`. Operators list links at `GET /api/admin/trial-links` and confirm or reject them; the decision is kept by later imports. A link whose shared identifier disappears is removed and the group is recomputed.
- **One study, one alert.** Searches list each study once, a change to any registration is matched against the study, and the same news reported by a second registry (the study appearing there, or the same status) is not matched or emailed again. A digest has one item per study.
- **Existing data.** Run `php artisan trials:reconcile-duplicates` once after upgrading to index the identifiers of studies already stored; imports do it for every study they save.

### Search

- Paginated search with filters for words in the title and summary (MySQL full-text), condition, keyword, MeSH term, recruitment status, phase, study type, registry (a study registered in several registries matches any of them; in the web app, chips with each registry's flag), sponsor, country, city, start, first-posted and last-update dates, results, and distance from a point.
- A study page with every related list: sites, interventions, arms, outcomes, eligibility, identifiers, collaborators, MeSH terms, publications with links to PubMed, and the status changes recorded by the import.

### Alerts

- An alert is a saved search. After each import, new and updated studies that match it are recorded.
- A study page offers an alert for the study's main condition: it opens a new alert with that condition filled in.
- Emails go out as soon as a study matches, or in a daily or weekly summary. Status changes, such as a study starting to recruit, can be included or left out.
- Basic alerts are free. Every plan has the same limit on saved searches (`SAVED_SEARCH_LIMIT`, 100 by default); saved searches created above a lower limit are kept.

### AI digests (Pro AI and Team AI)

- A saved search can have an AI digest, daily or weekly, in any of the seven languages below. Turning it off leaves the basic alert running.
- A digest is generated only when someone asks for it: the **Get AI digest** button on the Alerts page (or `POST /api/alerts/{id}/digests`) covers the saved search's last full day or week. It is generated once on the queue, shown on the page and emailed; asking again for the same window returns the same edition without calling the model again. Requests are limited to 20 per hour per account.
- The backend picks the changes that matched the saved search in the reporting window, counts them, and ranks them from the saved-search criteria (for example, a newly recruiting site in a country the search monitors ranks above a date change). The model only words a short factual summary of each change from the recorded facts.
- Each digest shows the saved search, the period, the number of matching updates, the most relevant changes with why they match, and for every study its NCT number, registry update date and ClinicalTrials.gov link (built by the server from the validated NCT number). Missing facts are stated as missing, and a digest says when it lists only the most relevant updates.
- Only public registry facts are sent to the model: no account data, email addresses or user notes. Its answer must be JSON tied to the requested changes; summaries with links, other NCT numbers or wording about eligibility, treatment or efficacy are rejected.
- When AI is off, fails after bounded retries or returns invalid output, the digest uses a factual summary built from the recorded changes, and the edition records why (`ai_disabled`, `provider_error`, `invalid_output`).
- A summary is cached per change version, language and prompt version and reused by every subscriber; relevance is computed per saved search.
- Each edition has a stable identity (recipient or team, saved search and window) and one delivery row per recipient, so scheduler reruns and job retries do not send twice. Paid access and team membership are checked again before sending.
- Two sample editions with synthetic data are at `/digests/samples`, open without an account.

### Teams (Team AI)

- A Team AI subscriber owns one team, under one subscription. The owner invites registered users by email; they join only by accepting.
- Members see the team's shared saved searches and digest reports, and choose whether to receive the team's digests by email. Only the owner changes the team, its members and its shared searches. Every team route checks membership.
- When the owner's Team AI subscription ends, the shared searches and reports are paused; a member's own AI digests depend on their own plan.

### Accounts, plans and billing

- Registration with email confirmation, login with JWT, token refresh, logout, password reset, and profile and password changes.
- Roles and permissions enforced on every protected route: `view_clinical_trials`, `create_alerts`, `manage_users`, `manage_plans`, `manage_roles` and `manage_imports`.
- Plans, in US dollars:

  | Plan | Price | Includes |
  |---|---|---|
  | Free | $0 | Search, filters, study details, change history, saved searches and basic email alerts |
  | Pro AI | $19 per month | AI digests for your own saved searches |
  | Team AI | $99 per month per team | Shared saved searches, shared AI digests and a report page for each team digest |

- New accounts start on Free, without a trial.
- Paid plans through Stripe with Laravel Cashier: Stripe Checkout for the first subscription, switching between Pro AI and Team AI with proration, cancellation at the end of the period, resuming, and the Stripe customer portal. Stripe webhooks keep the account's plan in sync. Paid features last until the end of the paid period after a cancellation.
- Basic, Pro and Enterprise are legacy plans. They are no longer sold and grant no AI features; existing subscriptions on them, their prices and Stripe customers are left as they are, and their subscribers can still cancel, resume, use the customer portal or move to a current plan.

### Web app

A Vue 3 single-page app served by Laravel: search and study pages, alerts with their matches and AI digest settings, AI digest reports, sample digests, teams (members, invitations and shared searches), account and plan, and administration of users, plans, roles and imports. Every page is styled with Tailwind CSS 4 utilities and works on phones: the menu and the search filters open as panels on small screens.

Visitors see a public website: home (`/`), pricing (`/pricing`, read from the plans table), data sources (`/sources`: every registry studies can be imported from, with its licence and attribution in the reader's language), terms of use (`/terms`), privacy policy (`/privacy`) and cookie policy (`/cookies`), in every language. The legal documents have sections for the EU/EEA, the United Kingdom, Brazil, the United States, Canada, Japan, South Korea, mainland China, Taiwan and Spanish-speaking Latin America; each language lists its own jurisdiction first in the terms' applicable-law section, with its local consumer remedies. They name the operator from the `LEGAL_*` settings (see `config/legal.php`). Registration requires accepting them; the accepted version (`legal.version`) and time are stored on the account. A cookie banner asks before any optional browser storage is used (the language and the light, dark or system color theme remembered on the device), and a Global Privacy Control signal counts as a refusal. The Public Sans font is served by the app itself, so pages load nothing from third parties. The home page shows SVG illustrations, product previews drawn with synthetic data, AI-generated decorative images (`public/images/`) and screenshots of the app (`public/images/screenshots/`, refreshed with `E2E_BASE_URL=<QA server> node scripts/capture-screenshots.mjs` against a QA database seeded with synthetic data). Sections animate with AOS as they scroll into view, except when the visitor prefers reduced motion.

### Languages

The web app, API messages, emails and AI digests are available in English (the default), Brazilian Portuguese, Spanish, Simplified Chinese, Traditional Chinese, Japanese and Korean.

- The web app starts in the browser's language when it is offered (otherwise English) and has a language menu in the header, on the login pages and on the account page. Dates, numbers and prices follow the chosen language.
- Each account stores its language (`locale`): it is set at registration and changed with the menu or `PUT /api/account/locale`. Emails (confirmation, password reset, alerts, team invitations) use the recipient's language; an AI digest uses the language chosen for its saved search.
- The API answers in the language of the `Accept-Language` header, which the web app always sends, and falls back to English. The response carries `Content-Language`.
- Registry data (study titles, summaries, conditions, sites) stays in the registry's language. On a study page a reader can ask for a machine translation of the title, summary, conditions and eligibility criteria into the interface language, and switch back to the original at any time. It is free for every account, labelled as machine translation (the original stays the reference), stored and shared with every reader of that language, and made again when the registry text changes. It runs on a self-hosted [LibreTranslate](https://github.com/LibreTranslate/LibreTranslate) (AGPL-3.0) in its own `translator` container: start it with `docker-compose --profile translation up -d translator` and set `TRANSLATION_ENABLED=true`. New translations are limited per account (`TRANSLATION_PER_USER_PER_HOUR`, 30), and long eligibility criteria are cut at `TRANSLATION_MAX_CHARS` (20000 characters per study).

Translations live in `lang/<locale>/` and `lang/<locale>.json` for the backend and in `resources/js/i18n/locales/` for the web app. English is the source: tests fail when another language misses a key or a placeholder.

> Study data comes from a public registry. It is not medical advice, a treatment recommendation or a decision about who can take part in a study.

## Stack

Versions installed on 2026-11-23. Constraints are in `composer.json` and `package.json`.

| Layer | Technology |
|---|---|
| Language and framework | PHP 8.6, Laravel 13.43 |
| Database | MySQL 8.4 LTS (data, full-text search, queue and sessions) |
| Cache | Redis 8.10 through Predis 3.7 (cache, rate limiting, JWT blacklist) |
| Authentication | JWT with `tymon/jwt-auth` 2.3 |
| Billing | Stripe through Laravel Cashier 16.11 |
| HTTP client | Guzzle 8.6 (Laravel HTTP client) for the ClinicalTrials.gov API |
| Email | Laravel Mail and notifications (`MAIL_MAILER`; SMTP to Mailpit in local development, whose inbox is at `http://localhost:8025`) |
| Web app | Vue 3.5, Vue Router 5.5, Pinia 4.1, TypeScript 7.0, Tailwind CSS 4.3, Font Awesome 7.3 Free, flag-icons 7.6, AOS 2.3 (scroll animations), Public Sans (served from `public/fonts/`) |
| Front-end build | Vite 8.3, `laravel-vite-plugin` 3.2, `@vitejs/plugin-vue` 6.0 |
| PHP tests and quality | PHPUnit 13.4, Mockery 1.6, Faker 1.24, Collision 8.9, Laravel Pint 1.32, Ignition 2.13 (error pages) |
| Front-end tests and quality | Vitest 5.1, Vue Test Utils 2.6, jsdom 31, `vue-tsc` 3.3 (on `@typescript/typescript6` 6.0) |
| Tooling | Composer 2.11, Node.js 26, npm 12.2.3, Laravel Tinker 3.2 |
| Containers | Docker Compose: PHP-FPM, queue worker, import worker, scheduler, MySQL, Redis, nginx 1.30, Node.js (Vite) |
| CI | GitHub Actions |
| AI | Any OpenAI-compatible chat completions API, through the Laravel HTTP client (optional) |
| External services | ClinicalTrials.gov API v2, Stripe, an OpenAI-compatible AI provider, PubMed (links by PMID) |

Laravel Breeze 2.4 and Laravel Sail 1.71 are installed as development dependencies from the Laravel skeleton but are not used: the app has its own Vue front end and runs with its own Docker Compose file. TypeScript 7 checks the `.ts` files. Its native compiler no longer has the JavaScript API that `vue-tsc` needs, so `npm run typecheck:vue` runs `vue-tsc` on the official TypeScript 6 package, `@typescript/typescript6` (`scripts/vue-tsc.cjs`), to check the `.vue` files; `npm run typecheck` runs both. Redis uses Predis because the phpredis extension does not build on PHP 8.6 yet. `package.json` overrides `glob` and `minimatch` with patched versions, because `@vue/test-utils` still depends on vulnerable ones.

## Quick start

### Requirements

- Docker and Docker Compose
- Ports `8000` (web), `3306` (MySQL), `5173` (Vite) and `8025` (Mailpit) free on the host, or other ports set in `.env` (`APP_PORT`, `FORWARD_DB_PORT`, `VITE_PORT`, `FORWARD_MAILPIT_UI_PORT`)

### Run the stack

```sh
cp .env.example .env
docker-compose up -d --build
docker-compose exec app php artisan db:seed
docker-compose exec app php artisan clinicaltrials:fetch --max-pages=1
```

`.env.example` already has the database values used by `docker-compose.yml`. On start, the `app` container waits for MySQL, runs `composer install` when the `vendor` Docker volume is empty or `composer.lock` changed (PHP dependencies live in that volume instead of the bind mount, which keeps requests fast on Docker Desktop; `vendor/` on the host is not updated, so run `composer install` there too if your editor reads it), generates `APP_KEY` and `JWT_SECRET` when they are empty, and runs the migrations. The `queue` and `scheduler` containers run the queued jobs and the daily schedule, `redis` holds the cache, and the `node` container runs the Vite dev server.

Open `http://localhost:8000` and log in with the seeded administrator, `admin@admin.com` / `password`. These credentials are for local development only. Every email the app sends (confirmation, password reset, alerts, digests, invitations) lands in the Mailpit inbox at `http://localhost:8025` instead of a real mailbox.

`--max-pages=1` imports a first page of 100 studies. Without it, the first run reads the whole registry, which takes hours.

To build the web app instead of running the dev server: `docker-compose run --rm node npm run build`.

### Other registries setup

Set `REGISTRY_CONTACT` in `.env` to a URL or email address registry operators can use to reach you; imports by download or web page refuse to run without it. After pulling changes to the `Dockerfile` (it installs `poppler-utils` for PDF registries), rebuild the image with `docker-compose up -d --build`. Then import one registry at a time, for example `docker-compose exec app php artisan clinicaltrials:fetch --source=isrctn --max-pages=1`.

The admin panel's **Registry access** page lists, for every registry, what is still missing (a key, a written permission, a confirmation of paid use), whom to contact and the steps to follow. Registries that need an operator key read it from `REGISTRY_<KEY>_SERVICE_KEY` or `REGISTRY_<KEY>_API_KEY` (see `.env.example`). Registries that need written permission stay off until it is recorded with `REGISTRY_PERMISSION_<KEY>=true`; set it only after the registry granted it in writing.

### Billing setup

Search and basic alerts work without Stripe. Set billing up and test every flow in a Stripe sandbox (test mode) first; live keys come last.

**Sandbox (test mode)**

1. In the Stripe Dashboard, create a sandbox and copy its test keys (`pk_test_…`, `sk_test_…`) to `STRIPE_KEY` and `STRIPE_SECRET` in `.env`. Never commit them.
2. Run `docker-compose exec app php artisan billing:create-test-prices`. It creates the Pro AI ($19.00) and Team AI ($99.00) monthly USD prices in the sandbox, only once (a second run finds them by lookup key), refuses a live key, and prints the `STRIPE_PRICE_PRO_AI` and `STRIPE_PRICE_TEAM_AI` lines to put in `.env`.
3. Run `docker-compose exec app php artisan billing:check-prices`. It copies the IDs to the plans and checks that each price is active and charges the plan's amount in USD every month; it fails and names the problem otherwise. Checkout runs the same check and refuses a mismatched price.
4. Receive webhooks with the Stripe CLI: `docker-compose --profile stripe up -d stripe` forwards the events Cashier handles to `/stripe/webhook`. Put the signing secret printed by `docker-compose --profile stripe run --rm stripe listen --print-secret` in `STRIPE_WEBHOOK_SECRET`.
5. Test with Stripe's test cards, any future expiry date and any CVC: `4242 4242 4242 4242` pays, `4000 0025 0000 3155` asks for 3-D Secure, and `4000 0000 0000 0341` is accepted but fails on the next charge (a failed payment). Try checkout, switching between Pro AI and Team AI, cancelling, resuming and the failed payment, and check that the subscription, the AI features and the team workspace follow each webhook.
6. In the sandbox settings, turn on the customer portal (payment methods, invoices, cancellation) and set the receipt and tax settings the operator needs. Keep pausing and email changes off in the portal: the app has no paused state, and the email belongs to the app account. To charge tax, activate Stripe Tax (origin address and registrations), then set `BILLING_AUTOMATIC_TAX=true`: Checkout then calculates tax, asks for the billing address and accepts a tax ID. Leave it `false` while Stripe Tax is inactive, or Stripe rejects the checkout; Stripe does not offer Stripe Tax to accounts registered in Brazil. The prices include tax (`billing.tax_behavior` = `inclusive`), and `billing:check-prices` reports a price that adds tax on top.

**Going live**

1. Activate the Stripe account. In live mode, create the same products and prices and repeat the portal, receipt and tax settings: nothing carries over from the sandbox.
2. Replace `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_PRICE_PRO_AI` and `STRIPE_PRICE_TEAM_AI` with the live values and run `billing:check-prices` again.
3. Create the production webhook with `docker-compose exec app php artisan cashier:webhook --url=https://<your-host>/stripe/webhook` (Cashier's events) and put its signing secret in `STRIPE_WEBHOOK_SECRET`. The Stripe CLI is for local development only.
4. Make one purchase with a real card, check it end to end, and refund it.

Existing subscriptions: the migration `2026_11_24_000001_add_free_and_ai_plans` marks Basic, Pro and Enterprise as legacy without changing their prices, Stripe price IDs, subscriptions or customers. A subscriber on a legacy plan keeps it, billed as before, with no AI features. Keep the legacy plans' `stripe_price_id` set (Plans page in Administration) so webhooks keep matching their subscriptions; nothing needs to be mapped to the new plans. Accounts still inside the old 14-day signup trial now use Free.

### AI setup

AI digests work without a provider: they then use the factual summary. To have summaries written by a model, set in `.env`:

```sh
AI_DIGESTS_ENABLED=true
AI_BASE_URL=https://api.openai.com/v1   # any OpenAI-compatible API
AI_API_KEY=...                          # server-side only
AI_MODEL=...                            # a model name the provider accepts
# Checked with Z.ai GLM: AI_BASE_URL=https://api.z.ai/api/paas/v4 and AI_MODEL=glm-5.3
```

Limits: `AI_TIMEOUT` (seconds, 30), `AI_RETRIES` (2) and `AI_RETRY_SLEEP_MS` (2000), `AI_MAX_INPUT_CHARS` (12000 characters per request), `AI_MAX_OUTPUT_TOKENS` (1200) and `AI_DIGEST_MAX_ITEMS` (10 studies per digest). The log records each digest's status, duration, cache hits and token counts, never the API key or the model's input and output. Operators see each edition's generation (`ai`, `partial` or `fallback`) and the fallback reason at `GET /api/admin/digests`.

AI digests are not scheduled, so the model is called only for digests someone asked for. The `queue` container generates and sends a requested digest. An operator can still queue every edition of a window by hand with `php artisan digests:dispatch daily|weekly`.

### Check it locally

1. Log in as the seeded administrator and import a page of studies (above).
2. Create an alert on the Alerts page: it works on Free. Its AI digest section shows the sample digests and the upgrade action.
3. Open `http://localhost:8000/digests/samples` to see the two sample editions.
4. Without Stripe, give an account a plan by hand in Tinker to try the paid screens, for example a local `subscriptions` row with `stripe_status` `active` and the Pro AI or Team AI `plan_id`. Then turn on an AI digest, run another import and press **Get AI digest** on the Alerts page (it covers yesterday or last week; `php artisan digests:dispatch daily --end=tomorrow` includes today); with `MAIL_MAILER=log` the digest email is written to `storage/logs/laravel.log` and the report appears on the AI digests page.

## API

All routes are under `/api` and return JSON. Protected routes need `Authorization: Bearer <access_token>`.

| Method | Route | Access | Description |
|---|---|---|---|
| `POST` | `/auth/register` | public | Create an account (optional `locale`, else the request language); returns a token (201); `accept_terms` must be accepted |
| `POST` | `/auth/login` | public, 5 attempts per minute | Token, or HTTP 401 for invalid credentials |
| `POST` | `/auth/refresh` | token | New token |
| `POST` | `/auth/logout` | token | Invalidate the token (204) |
| `GET` | `/auth/me` | token | Current user, roles, permissions and billing summary |
| `POST` | `/auth/forgot-password` | public | Email a reset link |
| `POST` | `/auth/reset-password` | public | Set a new password with the emailed token |
| `GET` | `/auth/verify-email/{user}/{hash}` | signed link | Confirm the email and redirect to the web app |
| `POST` | `/auth/email/verification-notification` | token | Send the confirmation link again |
| `PUT` | `/account/profile`, `/account/password` | token | Change name and email, or password |
| `PUT` | `/account/locale` | token | Change the account language (`locale`: `en`, `pt_BR`, `es`, `zh_CN`, `zh_TW`, `ja`, `ko`) |
| `GET` | `/trials` | `view_clinical_trials` | Search, one result per study, each with its `registry`, `registry_url` and the `attribution` its terms require; filters below (including `source[]`, a registry key), `sort`, `page`, `per_page` (up to 100) |
| `GET` | `/trials/{nct_id}` | `view_clinical_trials` | Study with every related list, its normalized `identifiers`, and its other registrations (`also_registered_as`, or `duplicate_of` for a record shown under another one) |
| `GET` | `/trials/{source}/{source_id}` | `view_clinical_trials` | Any study by its registry key (e.g. `umin`) and its identifier there, with the same content as above. The web app uses it for records without an NCT number. |
| `GET` | `/trials/{source}/{source_id}/translations/{locale}` | `view_clinical_trials` | The stored machine translation of the study's text into `locale` (e.g. `pt_BR`); 404 when there is none for the current text |
| `POST` | `/trials/{source}/{source_id}/translations/{locale}` | `view_clinical_trials` | Translates the study's text into `locale` and stores it (free, limited per hour); `same_language: true` when it is already in that language; 503 when translation is off or the translator does not answer |
| `GET` `POST` | `/alerts` | `create_alerts`, confirmed email | List or create saved searches; `team_id` for a team's shared ones (owner creates, members list) |
| `GET` `PATCH` `DELETE` | `/alerts/{id}` | owner; team members can read shared ones | Read, change or delete a saved search, including `ai_digest_enabled`, `ai_digest_frequency` (`daily`, `weekly`) and `ai_digest_language` (`en`, `pt_BR`, `es`, `zh_CN`, `zh_TW`, `ja`, `ko`) |
| `GET` | `/alerts/{id}/matches` | owner, team members | Studies that matched |
| `POST` | `/alerts/{id}/digests` | owner, team members; Pro AI or Team AI | Ask for the AI digest of the last full day or week: 202 with the `pending` edition while it is generated, 200 when it is already `generated` or `empty`; the same window always returns the same edition. 422 when the saved search is paused or its AI digest is off; 20 requests per hour |
| `GET` | `/plans` | public | Free, Pro AI and Team AI with USD prices and features |
| `GET` | `/digests/samples` | public | Two sample digest editions with synthetic data |
| `GET` | `/registries` | public | Registries studies can be imported from, with licence, attribution and terms link |
| `GET` | `/legal` | public | Operator details, version and review status of the legal documents |
| `GET` | `/digests`, `/digests/{id}` | confirmed email; recipient or team member | Digest editions (`?team_id=` for a team) and a report with its content |
| `GET` `POST` | `/teams` | confirmed email | Your teams; create one (Team AI) |
| `GET` `PATCH` `DELETE` | `/teams/{id}` | member (read), owner (change, delete) | A team with its members |
| `PATCH` | `/teams/{id}/membership` | member | Receive the team's digests by email or not |
| `POST` `DELETE` | `/teams/{id}/invitations`, `/teams/{id}/invitations/{invitation}` | owner | Invite a registered user by email; withdraw an invitation |
| `DELETE` | `/teams/{id}/members/{user}` | owner, or the member to leave | Remove a member |
| `GET` `POST` | `/team-invitations`, `/team-invitations/{id}/accept`, `/team-invitations/{id}/decline` | the invited user | Invitations to your email; accept or decline |
| `GET` | `/billing` | confirmed email | Effective plan and subscription |
| `POST` | `/billing/plan` | confirmed email | Choose a plan; returns `checkout_url` when payment is needed |
| `POST` | `/billing/cancel`, `/billing/resume` | confirmed email | Cancel at period end, or keep the subscription |
| `GET` | `/billing/portal` | confirmed email | Stripe customer portal URL |
| `GET` `PATCH` | `/admin/users`, `/admin/users/{id}` | `manage_users` | List users; change roles and plan |
| `GET` `POST` `PATCH` `DELETE` | `/admin/plans`, `/admin/plans/{id}` | `manage_plans` | All plans, legacy included; manage plans |
| `GET` `PUT` | `/admin/roles`, `/admin/permissions`, `/admin/roles/{id}/permissions` | `manage_roles` | Manage role permissions |
| `GET` `POST` | `/admin/imports` | `manage_imports` | Import runs; queue an import (202) |
| `GET` | `/admin/digests` | `manage_imports` | Digest editions with status, generation, fallback reason and metrics (no content) |
| `GET` | `/admin/registries` | `manage_imports` | Per registry: what is missing to use its data (`status`: `active`, `confirmation_advised`, `paid_use_unconfirmed`, `needs_key`, `needs_permission`), whom to contact, which settings to change and whether each is set (never its value), its licence and last import; plus the registries that cannot be imported yet. Shown in the web app under Admin > Registry access |
| `GET` | `/admin/trial-links` | `manage_imports` | Links between records that share a registry identifier; `status` = `conflict` (default), `auto`, `confirmed` or `rejected` |
| `PATCH` | `/admin/trial-links/{id}` | `manage_imports` | Confirm or reject a link (`status`: `confirmed` or `rejected`); the records are regrouped |

Search filters: `q`, `condition`, `keyword`, `mesh_term`, `sponsor`, `country`, `city`, `status[]`, `phase[]`, `study_type[]`, `has_results`, `start_date_from`/`_to`, `first_posted_from`/`_to`, `last_update_from`/`_to`, and `latitude` + `longitude` + `radius_km`. `sort` accepts `-last_update_post_date` (default), `last_update_post_date`, `±start_date`, `±study_first_post_date`, `±brief_title` and `relevance`.

Missing or invalid tokens return 401, missing permissions or another user's or team's records 403, a paid feature without the plan (AI digests, team workspace) 402, the saved-search limit 403, and invalid input 422 with field errors.

```sh
TOKEN=$(curl -s -X POST http://localhost:8000/api/auth/login -H "Content-Type: application/json" \
  -d '{"email":"admin@admin.com","password":"password"}' | jq -r .access_token)

curl "http://localhost:8000/api/trials?condition=asthma&status[]=RECRUITING&country=Brazil" \
  -H "Authorization: Bearer $TOKEN" -H "Accept: application/json"
```

## How it works

```text
Import:  scheduler → ImportClinicalTrialsJob → ClinicalTrialImporter
           → ClinicalTrialsGovClient (pages, retries) → StudyMapper → ClinicalTrialSynchronizer (one transaction per study)
           → ClinicalTrialsImported event → MatchAlertsJob → AlertMatcher → AlertNotifier (email)
Digests: user request (POST /alerts/{id}/digests) → DigestRequester → GenerateDigestJob → DigestGenerator (identity, lock, entitlement)
           → DigestBuilder (DigestRanker, ChangeSummarizer → AiProvider or factual text) → DigestDeliverer (email)
API:     nginx → PHP-FPM (Laravel) → routes/api.php → Form Request → controller → service
Web app: Laravel serves resources/views/app.blade.php → Vue 3 + Vue Router + Pinia → /api
```

- `app/Services/ClinicalTrials/Import/` holds the import. Each registry is a `RegistrySource` (`app/Services/Registries/`) with a `StudyRegistryClient` and a `StudyPayloadMapper`; `clinicaltrials:fetch --source=<key>` picks one (default `clinicaltrials_gov`), and each registry keeps its own incremental cursor. The mapper is a pure function of the payload, and the synchronizer owns persistence.
- `app/Services/Registries/` holds the registry list (`SourceRegistry`), identifier normalization (`IdentifierParser`) and deduplication (`DuplicateLinker`, run in each study's transaction). `Fetching/RegistryFetcher` is the only way importers reach a registry; `Parsing/` holds the HTML, CSV, XLSX, PDF-text and fixed-width table readers; `Sources/<Registry>/` holds each importer (source with its legal review, client, mapper).
- `app/Services/ClinicalTrials/Search/` builds the search from small `TrialFilter` classes registered in `AppServiceProvider`. Alerts reuse the same criteria and filters.
- `app/Services/ClinicalTrials/Changes/` holds the tracked facts of a study and the pure `ChangeDetector` that compares them.
- `app/Services/Alerts/` enforces the saved-search limit, matches imports and sends emails. `app/Services/Billing/` holds the plan rules and `Entitlements`; Stripe is reached through the `SubscriptionGateway` interface. `app/Services/Teams/` manages teams and invitations.
- `app/Services/Digests/` builds digests; the model is reached through the `AiProvider` interface (`OpenAiCompatibleProvider`).
- `app/Http/` keeps controllers thin: Form Requests validate, services decide, API Resources shape the JSON.
- The Docker stack has eight services: `app` (PHP 8.6 FPM), `queue`, `importer` (registry imports), `scheduler`, `mysql` (MySQL 8.4), `redis` (Redis 8.10, the cache store, also used by the rate limiter and the JWT blacklist), `nginx` and `node` (Node.js 26 and Vite). Laravel talks to Redis through Predis (`REDIS_CLIENT=predis`), because the phpredis extension does not build on PHP 8.6 yet.

## Development

```sh
docker-compose exec app php artisan test
docker-compose exec app php artisan test --coverage-clover=storage/app/coverage.xml --coverage-text
docker-compose exec app php scripts/check-coverage.php storage/app/coverage.xml 80
docker-compose exec app ./vendor/bin/pint --test
docker-compose run --rm node npm run typecheck
docker-compose run --rm node npm test
docker-compose exec app php artisan registries:check-health
npm run test:e2e:install
npm run test:e2e
npm run test:performance
```

For local browser tests, set `E2E_BASE_URL` to a separate QA server and use a database distinct from PHPUnit's `clinical_saas_test`. Before seeding, configure `STRIPE_PRICE_PRO_AI=price_e2e_pro_ai` and `STRIPE_PRICE_TEAM_AI=price_e2e_team_ai`; these are synthetic IDs, and checkout is intercepted by Playwright. Run `DatabaseSeeder` and then `QualityGateSeeder`. The suite uses one worker and English browser locale. Failed CI runs upload traces, screenshots and the server log as `playwright-failures` (7 days). The suite runs in CI and passed on main.

When supplying QA settings through environment variables, start the server with `php artisan serve --no-reload` so its HTTP process preserves those settings.

The health check calls the configured production adapters with one minimal read, parses the returned payload and does not write studies. The GitHub Actions workflow [registry-health.yml](.github/workflows/registry-health.yml) runs it at 00:00 and 12:00 UTC and supports manual runs. The job sets `CACHE_STORE=array` because it has no Redis service and `.env.example` points the cache at hostname `redis`. The job installs `poppler-utils` for the PDF registries. A source with a known upstream fault is listed with its reason in `registries.health.degraded` (`config/registries.php`; TFDA since 2026-12-14, Health Canada since 2026-12-04): it is still checked, its failure is reported with `"outcome":"degraded"` and the reason in `known_issue`, and it does not fail the run. CI uploads `storage/app/coverage.xml` and runs an 80% PHP line, method and class coverage gate; CI on main (run 46685531942) measured 94.19%, 81.20% and 90.74%, so all three backend gates currently pass. Web function coverage is reported separately in `coverage/web/index.html`.

Playwright and k6 target a disposable QA environment only. The E2E and performance workflows seed synthetic data in their isolated MySQL service; do not run `QualityGateSeeder` against a production database. Install k6 before `npm run test:performance`. GitHub Actions is configured to store the weekly performance summary as the `performance-baseline` artifact (Mondays at 05:00 UTC, or by hand). Actions has not run that workflow yet.

- The PHP tests run on a dedicated MySQL database, `clinical_saas_test`, created by `docker/mysql/init/` when the MySQL volume is first created. For an existing volume, create it once: `docker-compose exec mysql mysql -uroot -proot -e "CREATE DATABASE clinical_saas_test; GRANT ALL ON clinical_saas_test.* TO 'clinical_user'@'%';"`.
- Import tests use `Http::fake()` with a recorded API response in `tests/Fixtures/`; billing tests use `Tests\Fakes\FakeSubscriptionGateway` and digest tests `Tests\Fakes\FakeAiProvider`, with mail faked. `tests/Feature/Mail/EmailContentTest.php` sends every email through the array mailer in all seven languages and checks its subject, body, links and translated mail template. Tests never call ClinicalTrials.gov, Stripe or an AI provider.
- GitHub Actions: `.github/workflows/packages.yml` audits the Composer and npm lock files (the *packages* badge), and `.github/workflows/ci.yml` runs Pint, the PHP tests, the type check, the Vue tests and the build on pushes and pull requests to `main`, on tags, and by hand from the Actions tab. `.github/workflows/security.yml` runs CodeQL, Semgrep, Gitleaks and dependency audits; `registry-health.yml` checks sources twice daily; `performance.yml` records a weekly k6 baseline. Branches flow from `dev` to `hom` to `main`. On 2026-12-01 the patched Symfony 8.1 lock cleared `composer audit` and `npm audit`; CI (run 46700146269), Packages (run 46700146112) and Security (run 46700146046) passed on main. On 2026-12-06 `minimatch` 11.0.10 cleared a new `npm audit` advisory (GHSA-3924-r96c-gp9w); CI (run 47615965422), Packages (run 47615965413) and Security (run 47615965300) passed on main.

The schema is defined only by the migrations in `database/migrations/`. Add a new migration for every schema change; do not edit migrations that have already run. `database/schema/mysql-schema.sql` is a snapshot of those migrations: on an empty database, `php artisan migrate` loads it and then runs only newer migrations, which cuts the test database setup on Docker Desktop from about 7 minutes to about 1.5. It holds no data, so a new install still needs `php artisan db:seed` for plans, roles and permissions. The app image includes Oracle's MySQL 8.4 client to load it. After adding migrations, refresh it from the test database: `docker-compose exec -e DB_DATABASE=clinical_saas_test app php artisan schema:dump`.

## Project layout

```text
app/
  Console/Commands/      clinicaltrials:fetch, trials:reconcile-duplicates, alerts:send-digests, digests:dispatch, billing:check-prices, billing:create-test-prices
  Enums/                 statuses, phases, permissions, alert and digest frequency, team role
  Http/                  Controllers/Api (and Admin/), Requests/, Resources/, Middleware/
  Jobs/, Events/, Listeners/, Notifications/, Policies/
  Models/                User, Role, Permission, Plan, Subscription, Alert, AlertMatch, ImportRun,
                         Team, TeamMember, TeamInvitation, Digest, DigestItem, DigestDelivery, ChangeSummary
  Models/ClinicalTrials/ ClinicalTrial, its related lists and ClinicalTrialChange
  Services/              Auth/, ClinicalTrials/{Import,Search,Changes}, Registries/{Fetching,Parsing,Sources,...},
                         Alerts/, Billing/, Teams/, Digests/, Ai/, Admin/
config/                  clinicaltrials.php, registries.php, billing.php, ai.php, auth.php, jwt.php
lang/                    API, email and digest text per language (en, pt_BR, es, zh_CN, zh_TW, ja, ko)
database/                migrations/, factories/, seeders/
docs/                    logo, registries evaluation
resources/js/            Vue app: pages/, components/, stores/, api/, i18n/ (catalogs per language)
routes/                  api.php, web.php (web app), console.php (schedule)
tests/                   Feature/, Unit/, Fixtures/
```

## Data source

Study data comes from [ClinicalTrials.gov](https://clinicaltrials.gov/), operated by the U.S. National Library of Medicine. Records describe registered studies and are not medical advice. Check the official record before relying on any study detail. The other registries are listed under [Other registries](#other-registries); each one's data is shown with its attribution. [docs/registries-evaluation.md](docs/registries-evaluation.md) records the legal review of every registry surveyed.

## License

[MIT](LICENSE-MIT).
