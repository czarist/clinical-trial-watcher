# Roadmap

Clinical Trial Finder imports clinical studies from ClinicalTrials.gov into a MySQL database, caches with Redis, and serves them through a Laravel API with JWT authentication and a Vue web app. The goal is a free service where users search studies and get alerts when new or updated trials match what they follow, with paid AI digests (Pro AI and Team AI) that explain what changed. The foundations and the stages below are built; the next steps at the end are open.

Last updated: 2026-12-01. This roadmap tracks the `main` branch. Items are checked only when they are implemented and verified.

## Foundations

### 1. Document the project

Objective: make the purpose, setup and structure clear to users and contributors.

- [X] Add English and Brazilian Portuguese READMEs, a roadmap, a changelog and an `AGENTS.md` guide.
- [X] Choose a license and add the license file and badge.
- [X] Rename the Composer package and `APP_NAME` from the Laravel skeleton defaults.

Acceptance: a contributor can start the stack, import studies and log in to the API using the README.

### 2. Data model

Objective: store each study with the fields needed for search and alerts.

- [X] Model clinical trials with conditions, keywords, locations, interventions, arm groups and outcomes.
- [X] Add secondary identifiers, collaborators, publications and MeSH terms (primary and ancestor).
- [X] Store eligibility, enrollment, sponsor, FDA oversight, expanded access and IPD sharing fields.
- [X] Keep the full API response in `raw_json`.
- [X] Store `primary_completion_date` (column, `$fillable` and import mapping).
- [X] Fill `has_results` from the API's `hasResults` flag.
- [X] Add indexes for the fields used by search (`overall_status`, `phase`, `study_type`, `last_update_post_date`, `condition`, `country`).
- [X] Add model factories for the clinical trial tables.

Acceptance: an imported study can be read back with all its related rows, and no field read by the import is silently discarded.

### 3. Reliable import

Objective: import the full registry and keep it current without manual runs.

- [X] Import studies with `php artisan clinicaltrials:fetch`, matched by NCT number so re-runs update records.
- [X] Normalize partial dates (`YYYY`, `YYYY-MM`) to full dates.
- [X] Use the production endpoint `https://clinicaltrials.gov/api/v2/studies` instead of `beta-ut.clinicaltrials.gov`.
- [X] Remove `verify => false` so TLS certificates are checked.
- [X] Follow `nextPageToken` to read every page, not only the first.
- [X] Incremental sync: request only studies updated since the last run.
- [X] Wrap each study in a database transaction so a failure does not leave partial relations.
- [X] Retry with backoff on rate limits and network errors, and log a summary of each run.
- [X] Move the work into a queued job and schedule it in `routes/console.php`.
- [X] Always replace related lists, including when the API returns an empty list.

Acceptance: a scheduled run imports new and changed studies without duplicates, and a failed run can be repeated safely.

### 4. Authentication and authorization

Objective: secure the API and enforce roles and plans.

- [X] JWT login, logout and current user endpoints.
- [X] Roles (`Admin`, `User`) and permissions, seeded.
- [X] Plans (Basic, Pro, Enterprise) and a subscriptions table.
- [X] Return real HTTP statuses from the API (a failed login is HTTP 401).
- [X] Add `JWT_SECRET` and the Docker database values to `.env.example`.
- [X] Registration, token refresh, password reset and email verification.
- [X] Middleware or policies that check permissions (`view_clinical_trials`, `create_alerts`, `manage_*`).
- [X] Rate limiting on the login route.
- [X] Choose one token system: JWT. Sanctum was removed.

Acceptance: protected routes reject missing tokens and missing permissions with the right HTTP status.

### 5. Automated verification

Objective: catch regressions in the import and the API.

- [X] Feature tests for login, logout, `me` and invalid credentials.
- [X] Import tests with `Http::fake()` and recorded API responses, covering partial dates, missing modules and re-runs.
- [X] Run tests on a dedicated database (SQLite in memory or a test MySQL schema).
- [X] Run Pint in check mode.
- [X] GitHub Actions running Pint, the PHP tests and the web app checks (`.github/workflows/ci.yml`) on pushes and pull requests to `main`, on tags, and by hand.

Acceptance: `php artisan test` passes locally and in CI, with tests for every API route and the import command.

## Feature stages

### Stage 1. Search API

Objective: let users find studies.

- [X] List studies with pagination and API resources.
- [X] Filter by condition, keyword, MeSH term, status, phase, study type, sponsor, country, city and dates.
- [X] Full-text search on titles and summaries.
- [X] Study detail endpoint with all related data.
- [X] Search by distance using location coordinates.

### Stage 2. Alerts

Objective: notify users when studies match what they follow.

- [X] Saved searches as alerts, limited by the plan's `alerts_limit` (replaced in stage 6 by one limit for every plan).
- [X] Match new and updated studies after each import.
- [X] Email notifications and a daily or weekly digest.
- [X] Track status changes, such as a study starting to recruit.

### Stage 3. Plans and billing

Objective: charge for paid plans.

- [X] Integrate a payment provider for subscriptions.
- [X] Trial period handling with `trial_ends_at` (new accounts no longer get a trial since stage 6).
- [X] Upgrade, downgrade and cancellation.
- [X] Payment webhooks that update the `subscriptions` table.

### Stage 4. Web interface

Objective: give users a front end for search and alerts.

- [X] Search page and study page.
- [X] Account, alerts and plan management.
- [X] Administration of users, plans, roles and imports.
- [X] Tailwind CSS 4 with the existing palette as theme tokens; the header and the search page (filters, results, status track) redesigned with Tailwind utilities, with a mobile menu and a filters drawer on small screens.
- [X] Font Awesome icons and loading feedback: a start screen, a progress bar for requests and page changes, and placeholder results.
- [X] Move the remaining pages from scoped CSS to Tailwind utilities.

### Stage 5. More sources

Objective: cover studies outside ClinicalTrials.gov.

- [X] Evaluate other registries such as WHO ICTRP, EU CTR and ReBEC (Brazil).
- [X] Link publications to PubMed records by PMID.

### Stage 6. Free core and AI digests

Objective: make monitoring free and charge for AI-written digests that explain what changed in the studies a user follows, why each change matched, and where to verify it. Plans: Free ($0), Pro AI ($19 USD/month), Team AI ($99 USD/month per team).

Plans and entitlements

- [X] New plans Free, Pro AI and Team AI with prices stored in USD; Basic, Pro and Enterprise kept as legacy plans (existing subscriptions, customers and Stripe prices untouched, hidden from new checkout).
- [X] New accounts start on Free without the signup trial.
- [X] Search, study details, change history and basic alerts need no paid plan; one configurable saved-search limit for every plan, keeping existing alerts above it.
- [X] Entitlement service: personal AI digests (Pro AI, Team AI) and team workspace access (Team AI), following Cashier's grace period and cancellation dates.
- [X] Stripe Price IDs for Pro AI and Team AI read from configuration; price, currency and interval validated before checkout and by `php artisan billing:check-prices`.

Teams

- [X] Teams with one billable owner (the Team AI subscriber), invitations of registered users by email, explicit acceptance, member removal and leaving.
- [X] Shared saved searches and team digest reports, with membership enforced on every team route and isolation between teams.

Study change tracking

- [X] Store site-level recruitment status for locations.
- [X] Snapshot of tracked facts per study (overall status, sites, key dates with their original precision, results flag), with a baseline for studies imported before the snapshot existed.
- [X] Structured before-and-after details on change records for overall status, sites added/removed/updated, key dates and results posted; unordered site lists normalized so reordering is not a change.
- [X] Stable change fingerprints so retries and repeated imports do not duplicate changes or alert matches.

AI digests

- [X] Saved-search settings for AI digests: on/off, daily or weekly, English or Brazilian Portuguese; turning them off keeps basic alerts.
- [X] Backend ranking of matching changes from the saved-search criteria, with the reasons passed to the model.
- [X] Provider interface with an OpenAI-compatible client (base URL, key, model, timeout, feature toggle) and a validated JSON response.
- [X] Shared summary cache per change version, language and prompt version; input, output and item limits; logged status, duration, cache hits and token usage.
- [X] Deterministic factual digest as the fallback when AI is disabled, fails or returns invalid output, recorded on the digest.
- [X] Digests with a stable identity (alert and reporting window), queued generation, deduplicated delivery per recipient, and entitlement and membership rechecked before sending.
- [X] Scheduled daily and weekly digest runs.

Web app

- [X] Plans shown as Free, Pro AI $19/month and Team AI $99/month per team on the account and billing screens.
- [X] AI digest controls in the saved-search editor, with a preview and upgrade action for free users.
- [X] Two labeled sample digest editions viewable before subscribing.
- [X] Digest report pages and a team page for members, invitations and shared searches.

Verification and documentation

- [X] Tests for free access, Pro and Team entitlements, team isolation, legacy billing, change detection, import idempotency, digest scheduling and deduplication, invalid AI output and provider failure.
- [X] READMEs (plan model, Stripe and AI configuration, local verification) and changelog updated.

### Stage 7. Internationalization

Objective: offer the web app, API messages, emails and digests in English (the default and fallback), Brazilian Portuguese, Spanish, Simplified Chinese, Traditional Chinese, Japanese and Korean.

- [X] Supported locales defined once on each side (a backend enum and a web app list): `en`, `pt-BR`, `es`, `zh-CN`, `zh-TW`, `ja`, `ko`.
- [X] Account language stored on users (new migration), set at registration from the browser language and editable on the account page and through the API.
- [X] API messages (validation, authentication, business errors) answered in the request's language (`Accept-Language`), falling back to English.
- [X] Emails (alert matches, team invitations, email verification, password reset, AI digests) sent in the recipient's language.
- [X] AI digests in all seven languages: prompt, localized factual fallback, localized dates and advice/efficacy wording checks for each language.
- [X] Web app text, registry labels (status, phase, study type), dates, numbers and prices localized, with a language switcher; `<html lang>` follows the choice.
- [X] Tests: every locale has every key (backend and web app), language negotiation, and localized API, email and digest output.
- [X] READMEs, changelog and agent guide updated.
- [X] README translated into every offered language (`README.es.md`, `README.zh-CN.md`, `README.zh-TW.md`, `README.ja.md`, `README.ko.md`), with links between all of them.

### Stage 8. More registries

Objective: import studies from registries beyond ClinicalTrials.gov, one importer per source, with the same idempotent sync, change tracking, alerts and digests. The access methods below come from a first survey and must be confirmed (terms, rate limits, fields) before each importer is built; record the findings in [docs/registries-evaluation.md](docs/registries-evaluation.md).

Foundations (needed before any second source)

- [X] Multi-registry schema through new migrations: `source` and `source_id` on studies, keeping `nct_id` working for ClinicalTrials.gov, and a table of linked identifiers (NCT, ISRCTN, EudraCT, EU CT, DRKS, REEC, CRIS, UMIN, jRCT, ACTRN, RBR, UTN and others).
- [X] Importer contract per source (fetch, map to the common study model, incremental cursor, `ImportRun` per source) and a `--source` option on the import command, keeping `clinicaltrials:fetch` compatible.
- [X] Deduplication through normalized secondary identifiers, never titles: records of the same study are linked as reviewable matches, keeping each source's conflicting values attributed to it.
- [X] Search, study page, alerts and digests aware of the source (filter by registry, link to the source record, source shown on every item).

Scraping (for sources without an API or export)

- [X] Scraping importer base: an identified user agent with a contact address, `robots.txt` honoured, per-source rate limit and concurrency of one, bounded retries with backoff, conditional requests (`ETag`/`Last-Modified`) and a raw-page cache so a parser fix does not refetch.
- [X] Legal gate per source before any scraper ships: terms of use and `robots.txt` checked and recorded in the evaluation document; never bypass blocks, logins, captchas or rate limits; when automated access is refused or blocked, ask the operator for permission or an export instead.
- [X] Parsers kept separate from fetching: HTML listings and detail pages (selectors per source, with recorded fixtures), and PDF tables (text extraction, then table parsing) for registries that publish only PDFs.
- [X] Change detection for scraped records (content hash of the normalized record), and layout-drift alerts: a run that parses far fewer records or fields than the last one is marked `partial` and logged instead of deleting data.
- [X] Keep the raw page or file of each scraped record (like `raw_json`) so fields can be remapped without fetching again.

Importers

- [X] ISRCTN (international): XML API, incremental by last-edit windows; CC BY / CC0, commercial use allowed. IRAS numbers are linked too.
- [X] Health Canada Clinical Trials Database: JSON API, full list compared by content hash; Open Government Licence. No registry identifiers, so no linking.
- [X] CTIS (EU/EEA): portal JSON API (search and retrieve), incremental by last update; EMA legal notice, credit EMA. Written confirmation from EMA about automated calls is still advisable.
- [X] EU Clinical Trials Register / EudraCT: plain-text export, one record per EudraCT number, NCT/ISRCTN/UTN linked; new trials only in incremental runs.
- [X] DRKS (Germany): JSON dump streamed from the ZIP; only CC BY 4.0 records (registered or updated from 2025). Older records need BfArM permission.
- [X] REEC (Spain): documented REST API, keyed by EU CT/EudraCT number so it links to CTIS; re-reads the last 90 days of registrations.
- [ ] CRIS (South Korea): importer built (`cris`) on the official data.go.kr API; commercial use permitted (permission granted, per the operator, on 2026-12-07), so its records appear in AI digests. Needs `REGISTRY_CRIS_SERVICE_KEY` and a first live run.
- [X] UMIN-CTR (Japan): daily CSV dump (`umin`), on with written permission (`REGISTRY_PERMISSION_UMIN`; granted, per the operator, on 2026-12-07) with commercial use permitted (granted, per the operator, on 2026-12-07), so its records appear in AI digests. Checked against the dump of 2026-12-06 (63,509 rows, a line of column groups above the column names, 456 pre-2006 `C000000000` numbers); the first live page imported 100 studies without failures within the default 128 MB of memory.
- [X] TFDA Drug Clinical Trial Status (Taiwan): monthly ZIP of CSV (export 205), rows grouped per trial; no trial-level status and no registry identifiers.
- [ ] ANZCTR (Australia and New Zealand): importer built (`anzctr`); approval of automated collection granted, per the operator, on 2026-12-07 (`REGISTRY_PERMISSION_ANZCTR`), but the first live run found no trials: the search is an ASP.NET postback behind reCAPTCHA and a Cloudflare challenge, which are never worked around. Ask ANZCTR for an XML feed or export, which would replace the page reader.
- [X] RENIS (Argentina): cumulative XLSX (newest file found on the dataset page, or `REGISTRY_RENIS_FILE_URL`), CC BY 4.0, NCT numbers linked. SISA (reCAPTCHA) is not read.
- [X] ReBEC (Brazil): HTML list and trial pages (robots.txt disallows the TRDS XML); commercial use permitted (granted, per the operator, on 2026-12-07).
- [ ] WHO ICTRP (international): blocked — robots.txt disallows the whole site, bulk files need paid institutional access, and section 4(d) forbids commercial use. Needs WHO access and a written waiver; until then the registries it aggregates are imported from their own sources.
- [ ] MFDS approved trial plans (South Korea, data.go.kr `ClncExamPlanDtlService03`): importer built (`mfds`) and tested on synthetic data; needs `REGISTRY_MFDS_SERVICE_KEY` with production approval and a first live run to confirm the field formats.
- [ ] NCI Clinical Trials Search API v2 (US, cancer): importer built (`nci_cts`) from the schema in NCI's public repositories, linking trials to their ClinicalTrials.gov records; needs `REGISTRY_NCI_CTS_API_KEY`, a reading of the key's terms and a first live run.
- [X] EDA clinical trials registry (Egypt): cumulative PDF parsed with `pdftotext -layout`; no registry id (study code used, never for linking); commercial use permitted (granted, per the operator, on 2026-12-07).
- [ ] CDE/NMPA drug trial registration and disclosure platform (China): blocked — every page returns an anti-bot challenge; needs written permission or a data arrangement with CDE.
- [ ] HMA-EMA catalogue of real-world data studies (EU): blocked — robots.txt disallows `/search` (listing and CSV export); needs permission or an export from EMA.
- [X] HRA Research Summaries (UK): importer (`hra`, records keyed and linked by IRAS number), on with written permission (`REGISTRY_PERMISSION_HRA`; granted, per the operator, on 2026-12-07) with commercial use permitted (granted, per the operator, on 2026-12-07). The first live run imported 20 studies.
- [ ] RNEC (Portugal, INFARMED): blocked — reuse only "not for profit"; its trials are CTIS trials (same EU CT numbers), already covered.
- [ ] INCa cancer trials registry (France): back online on cancer.fr (re-checked 2026-12-04) but without export or API, and reuse needs a request to INCa's legal service; it mostly overlaps ECLAIRE, CTIS and ClinicalTrials.gov.
- [ ] API ECLAIRE (France, FHIR R4): open API without a key, about 21,700 French studies (JARDE, devices, IVD, CTIS), most of them in no other imported registry. Ask eclaire@sante.gouv.fr to confirm the licence and commercial reuse, then build the importer (keyed by EU CT number or ID-RCB, contact names dropped). See `docs/registries-evaluation.md`.
- [ ] Orphanet research and clinical trials (rare diseases): importer built (`orphanet`, ORPHAcodes as conditions); permission granted, per the operator, on 2026-12-07 (`REGISTRY_PERMISSION_ORPHANET`), but it still needs `REGISTRY_ORPHANET_DUMP_URL`, the dump address delivered under the Orphanet-AISBL contract.
- [ ] Plataforma Brasil (CEP/Conep): blocked — public pages lack CAAE, phase and status; needs an official extract from Conep/CNS. ReBEC records already cite CAAE numbers (linkable).
- [ ] TİTCK Clinical Research Portal (Turkey): blocked — a firewall rejects even robots.txt; needs permission and an allow-listed route or export.
- [X] MOZ orders authorizing trials (Ukraine): orders listing and annex PDFs; amendment annexes skipped; commercial use permitted (granted, per the operator, on 2026-12-07). The State Expert Center register is behind a firewall: ask for access.
- [X] Pharmacy and Poisons Board trials system (Kenya): approved, stopped and suspended lists and detail pages; no registry identifiers; commercial use permitted (granted, per the operator, on 2026-12-07).
- [ ] SÚKL clinical trials database (Czechia): importer built (`sukl`, linked by EudraCT number); consent granted, per the operator, on 2026-12-07 (`REGISTRY_PERMISSION_SUKL`), but on that day its robots.txt timed out without a byte, so the host disallows the run (RFC 9309). Run it again later, or from another network; it mostly duplicates EU CTR and CTIS.

- Not planned: EMA Clinical Data Publication (terms allow only non-commercial use, login required; link to it only); Australian Clinical Trials and Australian Cancer Trials (copies of ANZCTR); KDCA registration statistics (from CRIS); AACT (a ClinicalTrials.gov mirror); AIFA observational studies (not public yet); Hungary (OGYÉI) and Vietnam (no official public database found).

Verification and documentation

- [X] Tests per importer with recorded fixtures and `Http::fake()` (first import, repeated import, changes, missing fields, failures); no test calls a live registry.
- [X] Attribution and licence of each source shown where its data appears, and READMEs (all languages), changelog and evaluation document updated.

### Stage 9. Automated testing, quality gates and source health checks

Objective: a complete, repeatable test routine enforced by CI (the existing GitHub Actions workflows, PHPUnit and Vitest), plus a separate scheduled check that verifies every live data source every 12 hours. Pull-request checks never depend on a live source; they use recorded fixtures and fakes.

Inventory

- [X] Review the architecture, existing tests, CI workflows, importer and scraper adapters and `config/registries.php`; list every enabled source with its normal request and expected response.

Test suite

- [X] Unit tests: business rules, validation, parsing, normalization, deduplication and error handling.
- [X] Integration and API tests: entry points, persistence, queues and source adapters, covering success, invalid input, upstream failures, retries and idempotency.
- [X] Contract tests: the API shapes the web app consumes, and each source's assumptions against representative recorded fixtures, including empty results, missing fields and changed response formats.
- [X] Playwright critical journeys are implemented for sign-up/login, search and study detail, alerts, account/billing with a fake checkout response, teams and digest pages using deterministic seeded data; mark complete after the browser suite passes in CI. This replaces the browser-test items under Next steps.
- [X] Smoke tests in CI: the application starts and the essential routes and services (database, Redis, queue) respond; lightweight post-deployment checks if a deployment workflow is added.
- [X] Regression and acceptance tests: confirmed bugs and documented business rules (free core, entitlements, deduplication, digest rules) as repeatable scenarios.
- [X] Scheduled k6 baseline covers search and study detail with deterministic synthetic data. The workflow seeds `QualityGateSeeder`, runs 10 VUs for 30 seconds, exports `performance-summary.json` as the `performance-baseline` artifact and keeps longer runs out of pull-request checks. A local run recorded avg 8.46 s, p95 17.51 s and a 24.39% request-failure rate; the detail endpoint and thresholds need follow-up before the baseline is considered healthy.

Defensive security checks

- [X] Authentication: JWT issue, refresh, expiry and revocation (logout and blacklist), and CSRF protection on any cookie-authenticated route.
- [X] Authorization for every sensitive operation: authorized user, unauthenticated user, insufficient permission and a user from another team, asserting that rejected writes leave state unchanged.
- [X] Input validation, protection of server-managed fields (mass assignment), rate limiting, and no credentials, tokens or other teams' data in responses or logs.
- [X] CI: static security analysis, dependency vulnerability scanning (Composer and npm) and secret scanning; configuration and response-header checks against a project-owned test environment.

Coverage gate

- [X] CI requires at least 80% line coverage of first-party production code on backend.
- [X] CI requires at least 80% method coverage of first-party production code on backend.
- [X] CI requires at least 80% class coverage of first-party production code on backend.
- [X] The three thresholds are independent. The denominator includes code no test loads (for example source adapters); `phpunit.xml` includes `app/` and excludes generated, database, vendor and test code, and the coverage script fails on any metric below 80%.
- [X] Machine-readable PHP coverage report (Clover) as a CI artifact; readable and HTML web app function coverage reports are also generated.

Source health check every 12 hours

- [X] Separate scheduled workflow at 00:00 and 12:00 UTC with a manual trigger running the same command, no overlapping runs (concurrency group), and existing alerting used if configured.
- [X] For every enabled source, one minimal read-only request through the production adapter or its shared request code, with bounded timeouts and retries within the provider's documented limits.
- [X] Each check proves the response reached the expected service, reports the observed content type/status when available, parses the response with the production adapter, and distinguishes valid empty results from malformed responses.
- [X] Report per source: name, outcome, observed status code/content type, latency and failure reason, classified as connectivity, authentication, throttling, configuration or parsing/schema change. All sources are checked after a failure; the job fails if any required source is unhealthy and reports all results together.
- [X] No production writes, and no credentials or sensitive response content in logs.
- [X] Tests of the health-check runner with fixtures for healthy responses, valid empty results, upstream failures, throttling and malformed responses.

Verification and documentation

- [X] Run every suite and the coverage gates, validate the scheduled workflow configuration, and run the live check once if outbound access and credentials are available; record which sources were verified and which checks were blocked, and why. Report the schedule as configured until GitHub Actions has run it.
- [X] Document local test commands, coverage report location, scheduled times, the manual trigger and how to add a new source to the health check, in every README, the agent guide and the changelog.

Live verification on 2026-12-01: CI on main (run 46685531942) passed the PHP suite (587 tests, 3875 assertions), the three independent 80% coverage gates (line 94.19%, 8062/8559; method 81.20%, 998/1229; class 90.74%, 245/270), Vitest (17 tests), `npm run test:coverage` (17 tests), the type check, the production build and 11 Playwright journeys. A local `registries:check-health` from the app container verified ClinicalTrials.gov (HTTP 200, JSON), CTIS (HTTP 200, JSON), ISRCTN (HTTP 200, XML, valid empty result) and REec (HTTP 200, JSON, valid empty result). EUCTR, DRKS, ReBEC, RENIS, TFDA, PPB Kenya, EDA Egypt and MOZ Ukraine were blocked before any request because `REGISTRY_CONTACT` is not set. Health Canada was blocked by connectivity: the request timed out after 60 seconds with no bytes received. The scheduled registry health run 46645517084 (12:22 UTC) verified only ClinicalTrials.gov. CTIS, ISRCTN, REec and Health Canada failed before HTTP because the job copied `.env.example` (`CACHE_STORE=redis`, `REDIS_HOST=redis`) and has no Redis service; the runner classified that DNS failure as parsing. The same eight registries were blocked there because the `REGISTRY_CONTACT` secret was empty. The job now sets `CACHE_STORE=array`; GitHub Actions has not run that correction. The performance workflow is configured for Mondays at 05:00 UTC and `workflow_dispatch`. Actions has not run it. Its server now stays in the k6 step (`php artisan serve --no-reload`), and that correction has not been run either. An earlier local k6 run (10 VUs, 30 seconds) recorded p95 17.51 s and 24.39% request failures, so the baseline is not healthy. Playwright also passed locally against a disposable QA database (`clinical_saas_e2e`, `APP_ENV=testing`, `php artisan serve --no-reload`). After the Symfony 8.1 patch, CI (run 46700146269), Packages (run 46700146112) and Security (run 46700146046) passed on main; `composer audit` and `npm audit` reported no vulnerabilities. On 2026-12-06 a new `minimatch` advisory (GHSA-3924-r96c-gp9w) failed `npm audit` in Packages (run 47601772449) and Security (run 47601772359); with `minimatch` 11.0.10, CI (run 47615965422), Packages (run 47615965413) and Security (run 47615965300) passed on main.

### Stage 10. Public website

Objective: explain the product to visitors before they sign up, publish the terms of use, privacy policy and cookie policy, and let visitors choose which optional browser storage is used. The pages are routes of the Vue app, in all seven languages.

Layout and navigation

- [X] Public layout for visitors: a header (home, pricing, data sources, sign in, create account, language) and a four-column footer (brand and the notice that registry data is not medical advice, product, account, legal with trust badges; copyright, back to top and a link to trentin.software). Signed-in users keep the app header and reach the same pages from the footer.
- [X] `/` shows the home page to everyone (signed-in users get a link to open the app); the login stays at `/login`.

Pages

- [X] Home: what the product does, how search, alerts and digests work, the registries covered, the statement that registry data is not medical advice or an eligibility decision, and calls to create an account and see the sample digests.
- [X] Pricing (`/pricing`): Free, Pro AI and Team AI read from `GET /api/plans` (no prices in the web app), what each includes, and a link to the sample digests.
- [X] Data sources (`/sources`): the active registries with licence, attribution and terms link, from a new public endpoint `GET /api/registries` that exposes only public review fields (no settings, contacts or run errors).
- [X] Terms of use (`/terms`) and privacy policy (`/privacy`), dated and versioned, with sections for the EU/EEA (GDPR, ePrivacy), the United Kingdom (UK GDPR, PECR), Brazil (LGPD), the United States (CCPA/CPRA and other state laws), Canada (PIPEDA), Japan (APPI), South Korea (PIPA), mainland China (PIPL), Taiwan (PDPA) and Spanish-speaking Latin America (for example Mexico's LFPDPPP and Argentina's Law 25,326).
- [X] Operator details (legal name, address, contact, data protection contact, representatives) read from `config/legal.php` (`LEGAL_*`), never hard-coded; the documents show a draft notice until `LEGAL_DOCUMENTS_REVIEWED` confirms a lawyer reviewed them.
- [X] Cookie policy and preferences (`/cookies` and a first-visit banner): every cookie and browser storage item listed; essential items (sign-in token, session and XSRF cookies) always on; optional items stored only after consent; the choice changeable from the footer; a Global Privacy Control signal treated as a refusal.
- [X] Public Sans served from the app's own files instead of Google Fonts, so no visitor data reaches a third party before consent.
- [X] Registration links to the terms and privacy policy and requires accepting them; the accepted version and time are stored on the user (new migration).

Verification and documentation

- [X] Tests: the public registries endpoint (no sign-in, only public fields), registration acceptance and the stored version, every key in every language (including the legal documents), consent storage and public routes in Vitest, and a Playwright journey for a visitor (home, pricing, cookie banner, registration).
- [X] READMEs, changelog and agent guide updated.

Verification on 2026-12-02: the full PHP suite passed (590 tests, 3898 assertions), Vitest passed 25 tests (including the structure and placeholders of the legal documents in all seven languages and the consent rules), the type check and the production build passed, and Playwright passed 13 journeys against a disposable QA database (`clinical_saas_e2e`). The legal texts are drafts: they still need a lawyer's review and the operator's `LEGAL_*` details before launch.

### Stage 11. Website visuals

Objective: show the product on the public website with images and gentle motion, without loading anything from third parties.

- [X] AOS (Animate On Scroll) for section transitions, initialised once, refreshed on page changes and turned off when the visitor prefers reduced motion.
- [X] AOS also inside the app: page titles, panels, forms and list items (search results, alerts, digests, teams, plans) fade in; tables are animated as a whole section.
- [X] SVG illustrations in the brand palette (ink and mint) for the home hero and sections, following light and dark mode.
- [X] Product previews drawn in code with synthetic data (search results with the status track, an alert email and an AI digest), translated with the rest of the interface.
- [X] Real screenshots of the app with synthetic data, captured by a script from the QA environment and stored in `public/images/screenshots/`.
- [X] AI-generated decorative images (no patients, clinicians or treatments) stored in `public/images/`.
- [X] Font Awesome icons for the home, pricing and data source sections.
- [X] Tests and documentation updated.

Verification on 2026-12-02: Vitest passed 27 tests (including AOS start-up and reduced motion), the type check and the production build passed, Playwright passed 13 journeys against `clinical_saas_e2e` (the visitor journey checks that every website picture loads), and the home page was reviewed in light and dark mode with and without reduced motion.

### Stage 12. Payment configuration

Objective: configure Stripe for the paid plans and verify every billing flow end to end in a Stripe sandbox (test mode) before any live key is used.

- [X] Tooling for the sandbox, so the operator steps below need no code: `php artisan billing:create-test-prices` creates the Pro AI and Team AI monthly USD prices once (lookup keys) and refuses a live key; the `stripe` Docker Compose profile runs the Stripe CLI (`stripe listen`) forwarding Cashier's webhook events to `/stripe/webhook`.
- [X] Create a Stripe sandbox and set its test keys (`STRIPE_KEY`, `STRIPE_SECRET`) in `.env`; never commit them. Done 2026-12-06 in the local `.env` (test mode keys only).
- [X] Create the Pro AI ($19) and Team AI ($99) products with monthly USD prices in the sandbox, set `STRIPE_PRICE_PRO_AI` and `STRIPE_PRICE_TEAM_AI`, and run `php artisan billing:check-prices` to link and check them. Done 2026-12-06 with `billing:create-test-prices`; `billing:check-prices` reports $19.00 and $99.00 USD per month.
- [X] Receive webhooks locally with the Stripe CLI (`stripe listen` forwarding to `/stripe/webhook`) and set `STRIPE_WEBHOOK_SECRET`. Done 2026-12-06 with the `stripe` Compose profile: every forwarded event returned HTTP 200, and an unsigned request returns 403.
- [X] Test checkout, plan swap, cancellation, resumption and a failed payment with Stripe's test cards, and check that subscriptions, entitlements and the team workspace follow the webhook events. Done 2026-12-06 with synthetic local users: checkout with 4242 and with the 3-D Secure card 3155 made the subscription `active` on Pro AI through the webhooks; the swap to Team AI changed the Stripe price and enabled `team_workspace`; cancel and resume matched `cancel_at_period_end` in Stripe; the declined card 0341 was refused at checkout and the user stayed on Free; the portal endpoint returned a session URL. Not yet covered: a failed renewal (`invoice.payment_failed` on a later invoice), which needs a Stripe test clock.
- [X] Configure the Stripe customer portal and the receipt settings. Done 2026-12-06 in the sandbox: the portal allows invoice history, payment method updates, name, address, phone and tax ID edits, and cancellation at period end; pausing is off (the app has no paused state, so access would continue unpaid), email edits are off (the email belongs to the app account) and plan switching stays in the app. Receipts for successful payments and refunds are emailed. Repeat these settings in live mode.
- [X] Automatic tax in the app: `BILLING_AUTOMATIC_TAX=true` turns on Cashier's `calculateTaxes()`, so Checkout and new subscriptions send `automatic_tax`, Checkout requires the billing address, accepts a tax ID and saves the address on an existing Stripe customer (`customer_update[address]=auto`, which Stripe needs for the renewals). Off by default. Done 2026-12-06 with `AutomaticTaxTest` against a mocked Stripe client.
- [X] Tax decision, 2026-12-06: the $19 and $99 prices include tax (`billing.tax_behavior` = `inclusive`); `billing:create-test-prices` creates them that way, `billing:check-prices` reports a price that does not say so (checkout still sells it), and both sandbox prices were set to inclusive. No tax registration yet. Stripe Tax could not be activated: the Stripe account is Brazilian and Stripe answers "Stripe Tax isn't yet supported for your country", so `BILLING_AUTOMATIC_TAX` stays `false`.
- [ ] Operator: Brazilian taxes on the subscriptions (ISS, PIS/COFINS, service invoices) are outside Stripe; settle them with an accountant. Turn on `BILLING_AUTOMATIC_TAX` only if Stripe Tax becomes available for the account or the business moves to an account in a supported country, then check one sandbox checkout with an address before live mode.
- [X] Test a failed renewal in the sandbox with a Stripe test clock. Done 2026-12-06 (synthetic local user on a test clock): when the renewal failed, Stripe and the app both moved to `past_due` through the webhook and the account went back to Free at once (Cashier's default: `past_due` is not a valid subscription); paying the open invoice with a working card made it `active` and Pro AI again; after a second failure Stripe's retries ended in `canceled`, which the webhook copied, and the account stayed on Free. The portal allows payment method updates for that fix.
- [X] Document the sandbox setup in the README and every translated README, and list the steps to switch to live keys and a production webhook endpoint. Done 2026-12-06: "Billing setup" covers the sandbox (keys, prices, Stripe CLI, test cards, portal, tax and receipts) and going live (live prices and settings, `cashier:webhook` for the production endpoint, one real purchase refunded).

### Stage 13. Interface refinements

Objective: polish the web app and the website, make every registry visible, and make the local environment fast enough to work in.

- [X] Each registry shown with its country flag (flag-icons, bundled locally) or a globe for international registries, in search results, study pages, the home page and the data sources page.
- [X] Studies without an NCT number open at `/studies/{source}/{source_id}` (API `GET /trials/{source}/{source_id}`); before, they linked to `/studies/null`.
- [X] Registry filter in the search and alert filters (chips with flags, kept in the URL), with the source filter rewritten to compare ids from indexes instead of timing out.
- [X] Light, dark and system color themes, remembered on the device only with preferences consent and applied before the page draws.
- [X] Language follows the browser, then the device's time zone region, then English; the language menu restyled for contrast.
- [X] Animated SVG illustrations ("How it works" and the alerts section), a parallax hero with a soft edge, an icon-only header logo leading home, and a header that no longer wraps.
- [X] New app screenshots from the QA database with synthetic data.
- [X] Local Docker: PHP dependencies in a `vendor` volume (a warm request went from about 3.5 s to 0.15 s on Windows).
- [ ] Richer synthetic data for the screenshots: the QA database has a single study, so the search screenshot shows one result.

Verification on 2026-12-07, after all the changes: the full PHP suite passed (658 tests, 4634 assertions; line 94.83%, method 81.85%, class 91.30%), Vitest passed 47 tests, the type check and the production build passed, and Playwright passed 14 journeys against the disposable QA database `clinical_saas_e2e` (one journey first failed on a team left by an earlier run; it passed after that synthetic team was removed). The pages were checked in the browser: theme switch, parallax, alerts scene, logo link and the registry filter (100 UMIN studies in about 1 s).

### Stage 14. Every registry imported, and studies in the reader's language

Objective: import every registry that may run, not only ClinicalTrials.gov, and let readers see a study's text in the interface language.

- [X] Daily import of every open registry (one queued job each) on a dedicated `imports` queue connection whose `retry_after` outlasts an import, worked by a new `importer` container.
- [X] robots.txt read only for its Crawl-delay: Disallow rules are not applied and an unreadable robots.txt no longer stops a run (DRKS imports again and returns to the health check).
- [X] Study translation on request with a self-hosted LibreTranslate: translate the title, summary, conditions and eligibility criteria into the interface language, switch back to the original, store and share each translation, redo it when the text changes, free for everyone and limited per hour. Checked live on 2026-12-07: a ClinicalTrials.gov study translated into Portuguese in 14 s.
- [ ] Full first import of ClinicalTrials.gov (about 580,000 studies) on the scheduled run, then incremental runs.
- [X] Registry search without timeouts: the page is chosen by id from `(canonical_trial_id, sort column)` indexes (deferred join), then only its studies are loaded; local MySQL buffer pool raised to 1 GB.
- [X] Concurrent imports retry a study's transaction after a deadlock (six tries with a growing random pause) instead of failing it.
- [X] Commercial use permitted for every registry (per the operator, 2026-12-07): all records appear in AI digests and the sources page no longer marks any registry as free-only.
- [X] Create an alert from a study page, filled in with the study's main condition.
- [X] The data sources page shows each registry's licence and attribution in the reader's language.
- [X] Product renamed Clinical Trial Finder (site, emails, legal documents, registry user agent).

## Next steps

Found while building the stages above.

- [X] Mailpit in Docker Compose for local email testing: the app and the queue send through SMTP to Mailpit, whose web inbox is at `http://localhost:8025`; document it in every README.
- [X] Email content tests: every email (alert, team invitation, password reset, verification) is sent through the array mailer in all seven languages and checked for its subject, body, links and translated mail template; the AI digest email is checked against the stored report in the digest's language.
- [ ] Self-service account deletion and data export. Until then the privacy policy tells users to send these requests by email.
- [X] Legal documents published as final at the operator's request (2026-12-07): the draft notice and `LEGAL_DOCUMENTS_REVIEWED` are gone, and each language lists its own jurisdiction first, with local consumer remedies. They were not reviewed by a lawyer.
- [ ] Set the `LEGAL_*` operator details. Still open questions for counsel: whether users in mainland China need a separate consent to the overseas transfer at registration (PIPL Articles 38 and 39) and whether Korean users need itemized consents (PIPA), which would add checkboxes to the registration form.

- [ ] Switch the Redis client from Predis to the phpredis extension once a phpredis release builds on PHP 8.6 (installed with PIE, since PHP 8.6 images no longer include PECL). Checked 2026-12-04: only the release candidates 6.4.0RC1 and RC2 state and test PHP 8.6 support; the latest stable release is still 6.3.0. Wait for 6.4.0.
- [X] Decide whether the queue and sessions should also move to Redis; today only the cache uses it. Decision (2026-12-02): both stay on MySQL. The queue carries two low-volume jobs (`ImportClinicalTrialsJob`, `GenerateDigestJob`), a pending job commits or rolls back with the data that produced it and is backed up with the database, and the unique-job locks already use the Redis cache. Sessions hold no state: the API authenticates with JWT and the Vue app sends no CSRF token or session cookie of its own, so moving them would only relocate unused rows. Revisit the queue when it needs several workers, Horizon or higher throughput; on Redis, keep `--appendonly yes` and set no `maxmemory` eviction, because evicted keys would be lost jobs.
- [ ] Drop `@typescript/typescript6`, `scripts/vue-tsc.cjs` and the `glob`/`minimatch` overrides once `vue-tsc` supports TypeScript 7 and `@vue/test-utils` ships patched dependencies. Checked 2026-12-04: `vue-tsc` 3.3.14 still type-checks a TypeScript 7 project with TypeScript 6 through the `@typescript/typescript6` alias, and the native path (`@vue/content-mapper` 4.0) is in alpha; `@vue/test-utils` 2.6.0 still pulls vulnerable `glob` 13 and `minimatch` 10 through `js-beautify` 2.0.3.
- [X] Registry access guide in the admin panel: what each registry needs (key, written permission, confirmation of paid use), whom to contact, settings and steps, and the registries that cannot be imported yet.
- [ ] Operator actions for stage 8: set `REGISTRY_CONTACT`, rebuild the app image (`poppler-utils`), run each new importer once against the live registry with `--max-pages=1` and check the stored records, then decide which registries to schedule. Ask for written confirmations: EMA (automated calls to the CTIS portal API and the EU CTR export), DECIT/Fiocruz (ReBEC reuse or the TRDS XML), PPB Kenya, EDA Egypt and the Ukrainian Ministry of Health (commercial reuse), BfArM (DRKS records before 2025). Register keys for MFDS, CRIS and the NCI API.
- [X] `TextTable` keeps two columns printed under the same label (the EDA PDF repeats "Study"): the second is keyed "Study (2)".
- [ ] Stage 8 follow-ups found while building the importers: about 10 of 89 rows of the EDA July 2026 PDF parse badly because its columns are misaligned (tried on 2026-12-04: column cuts per row, cuts that split the fewest words, and whole words kept in the column where they start each fixed some rows and broke others or left titles empty; a reliable fix needs the PDF's text positions, for example `pdftotext -bbox`, instead of the layout text). Since 2026-12-06 (v0.4.0) the PDF is extracted with `pdftotext -fixed 4` and per-page cuts corrected for drift, and every one of the 87 rows of the 14/10/2026 edition parsed into its columns; `-bbox` stays the option if a later layout breaks this again; ISRCTN publishes no status, so it is derived from the recruitment and end dates; TFDA has several rows per trial and its sites and drugs files cannot be linked to trials; Health Canada, TFDA, PPB, EDA and MOZ publish no other registry's identifiers, so their trials can appear next to the same study from ClinicalTrials.gov.
- [X] Scheduled registry health run of 2026-12-07 (run 47723312200): eleven of twelve sources healthy; TFDA timed out after 60 s with 7.9 MB of its ZIP received. Fixed the same day: a source can allow a longer timeout (`SourceAccess::$timeoutSeconds`) and TFDA allows 300 s.
- [ ] Scheduled registry health runs of 2026-12-09 to 2026-12-14 (twelve runs): every one failed.
  - DRKS timed out after 60 s on every run, with 27 to 30 MB of its export received. Fixed: DRKS now allows 300 s. Checked locally: healthy in 195 s.
  - MOZ Ukraine had failed on every run since 2026-12-10, because the annex of order 1993 (09.12.2026) writes "код дослідження SL-325-201, редакція 1.0". Fixed: the mapper also accepts "редакція". Checked locally against the live annex: healthy.
  - TFDA (6 of 12 runs) still receives a truncated ZIP on every attempt, between 18 and 39 MB. The check rejects these bodies as intended, but the server keeps closing the transfer. Health Canada (4 of 12 runs) timed out with 0 bytes, and EU CTR timed out once while connecting. These need no code change yet. If they persist, decide whether an intermittent failure should be a warning instead of failing the workflow.
  - [X] TFDA marked degraded (2026-12-15, after run 49430782125, where 11 of 13 were healthy): the export is cut after 60-85 s from Brazil too, `Range` is ignored, and the JSON and legacy export URLs are cut the same way. `registries.health.degraded` lists it with its reason, so its failure is reported as `degraded` without failing the run. The new TFDA trial site (`e-sub.fda.gov.tw`) was reviewed and is blocked: its data-use statement forbids republishing the records.
  - [ ] Ask TFDA to fix the open data 205 export (or publish a static file), then remove `tfda` from `registries.health.degraded`.
  - [X] Health Canada marked degraded (2026-12-15): 4 of the 8 scheduled runs from 2026-12-12 to 2026-12-15 received no byte within 60 s on all three attempts. A longer `SourceAccess::$timeoutSeconds` was rejected: the runs that passed got the full list in 3 to 5 s. From Brazil one local check failed the same way and the next passed in 3 s, so the server is not slow but intermittently does not answer. `registries.health.degraded` lists it with its reason.
  - [ ] Remove `health_canada` from `registries.health.degraded` once it passes a week of scheduled runs.
- [ ] Scheduled registry health run of 2026-12-07 12:17 UTC (run 47818487575, with the 300 s timeout): ten of twelve healthy.
  - TFDA's ZIP arrived truncated (ZipArchive error 35) and was not retried. The export has no Content-Length, so the fetcher could not tell the body was short. Fixed the same day: `RegistryFetcher::get(..., isComplete:)` retries a body that fails the source's check and never stores it; TFDA requires the ZIP's end-of-central-directory record to close the file. A stored copy that fails the check no longer answers a conditional request. Four feature tests cover this. Confirm with the next scheduled run.
  - Health Canada timed out with 0 bytes on all three 60-second attempts. Locally it answered in 65 s with a retry. No code change; if it keeps failing on GitHub's runners, consider a longer timeout for it as for TFDA.
- [X] Registry health run of 2026-12-05 (manual run 47598185589, after the `REGISTRY_CONTACT` secret was set): eight of thirteen sources healthy. EDA Egypt and MOZ Ukraine failed because the runner had no `pdftotext`; the workflow now installs `poppler-utils` (not yet run in Actions). DRKS is blocked by its robots.txt (`Disallow: /*#downloadModal` reads as `Disallow: /*`) and left out of the health check until BfArM corrects the line or grants permission. RENIS reported a robots.txt block, but `datos.salud.gob.ar/robots.txt` disallows none of the URLs it reads; the runner probably could not fetch robots.txt (unreachable or HTTP 5xx is treated as disallow-all) and the message does not say so. TFDA received a truncated ZIP after 46 s. Watch the next scheduled runs.
  - Scheduled run of 2026-12-06 12:15 UTC (47648175423): ten of thirteen healthy, pdftotext working. Three failures, addressed in v0.4.0 (to confirm with the next scheduled run) by:
    - EDA Egypt: the edition of 14/10/2026 changed its table to twelve columns (decision and report link added, title before sponsor), dropped the "Registry updated" line and puts EDA's Arabic address under every page. The importer reads both layouts, extracts the PDF with a fixed pitch so columns keep their offsets on every page, takes the edition date from the landing-page link and maps the new "Active" and "Pending activation" statuses. Checked locally against the full live PDF (87 rows).
    - MOZ Ukraine: an annex of order 1936 (03.12.2026) writes "код дослідження …, Поправка 2" instead of "версія"; the mapper accepts both.
    - RENIS: confirmed that `datos.salud.gob.ar/robots.txt` allows the dataset page and its downloads, so the runner could not read the file. Such a failure is now reported as "robots.txt … could not be read" and classified as connectivity instead of a configuration block; no request is still made. The file is now retried with backoff and the message carries the cause (HTTP status or connection error); if it still fails, the next run shows whether the host refuses GitHub's runners, which needs another runner or a data export rather than code.
    - Manual run 47699454617 on v0.4.0: eleven of thirteen healthy (EDA Egypt and MOZ Ukraine fixed). The new message showed RENIS's real cause, cURL error 60: `datos.salud.gob.ar` omits its intermediate certificate, which OpenSSL does not fetch. v0.4.1 ships the public Sectigo DV R36 intermediate and adds it to the system roots for registry requests (verified in the Linux container: HTTP 200 with it, error 60 without). Health Canada timed out again with 0 bytes in 60 s on three attempts, while it answers in about 2 s from elsewhere: probably the host throttling GitHub's runners; watch the next runs.
    - Manual run 47702639568 on v0.4.1 (2026-12-06): all twelve checked sources healthy, RENIS and Health Canada included. Closed; reopen if a scheduled run fails again.
    - Earlier transient failures: TFDA received an incomplete ZIP (run 47598185589); downloads shorter than their Content-Length are now retried and not stored. Health Canada timed out after three 60-second attempts (run 47455031543) and passed later; no change.
- [X] Operator actions for stage 6: set the `AI_*` variables and test the digests against the chosen AI provider; automated tests use a fake provider. The Stripe setup moved to stage 12. Done 2026-12-07 with Z.ai GLM (`AI_BASE_URL=https://api.z.ai/api/paas/v4`, `AI_MODEL=glm-5.3`) through the OpenAI-compatible provider: a real call returned valid JSON, and `ChangeSummarizer` produced a factual Portuguese summary that passed `SummaryValidator` (296 input and 490 output tokens); the same change asked again came from the `ChangeSummary` cache with no call. Anthropic was tried first and refused for lack of API credit.
- [x] AI digests on request: the user asks for an alert's AI digest with a button instead of the 07:30 schedule, so the provider is called only when someone wants the summary. The edition for the alert's last day or week is generated once on the queue and reused when asked again; each change's summary stays shared across alerts and users through `ChangeSummary`; the digest is shown on screen and emailed. Verified on 2026-12-07: 9 feature tests (queue once and reuse, generation with e-mail, a summary shared across users, an empty window without a provider call, daily and weekly windows, team access, 401/403/404/402/422, the 20-per-hour limit, no schedule) and the 14 existing digest tests as regression; 6 Vue component tests; a Playwright journey (ask, then ask again for the same edition); the full PHPUnit suite (649 tests, 94.8% lines, 81.7% methods, 91.3% classes); and a visual check of the button and its message at desktop and phone widths on a QA database.
- [X] Speed up the test database setup: `database/schema/mysql-schema.sql` (`php artisan schema:dump`) builds an empty database in about 1.5 minutes on Docker Desktop instead of about 7 for every migration. The app image includes Oracle's MySQL 8.4 client, since the MariaDB client in Debian rejects MySQL's self-signed certificate.
