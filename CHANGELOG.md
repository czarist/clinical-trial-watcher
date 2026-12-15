# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Releases are identified by Git tags in the form `vMAJOR.MINOR.PATCH` and published as GitHub releases. While the version is `0.x`, minor versions may change the API.

## [Unreleased]

## [0.6.1] - 2026-12-15

### Fixed

- The registry health check lists Health Canada in `registries.health.degraded`: its API intermittently sends no byte within 60 s on all three attempts, while it answers in seconds when it responds. It is still checked and reported as `degraded`, without failing the run.

## [0.6.0] - 2026-12-15

### Added

- `RegistryFetcher::get(..., decodeContent: false)` keeps a body as sent when a server labels a compressed file with `Content-Encoding`, and checks it against its declared length.
- `CsvReader::rows($path, headerRows: 2)` reads a CSV whose first line labels groups of columns; a column name used more than once gets its group ("Funding Source: Organization").
- `GET /api/trials/{source}/{source_id}` returns any study by its registry and identifier there; the web app opens records without an NCT number at `/studies/{source}/{source_id}`.
- The website and the app show each registry's country flag (bundled `flag-icons`, MIT; no request to another site) on the home page, the sources page, search results and the study page. ISRCTN is shown as international.
- The "How it works" drawings move in a slow loop (the lens scans the list, the bell rings, the timeline advances), except when the visitor prefers reduced motion.
- With no saved choice and no offered browser language, the web app picks the usual language of the region the device's time zone is in (for example `America/Sao_Paulo` → Português), else English.
- Light, dark and system color themes: three buttons in the website header and one button in the app header. The choice is remembered on the device only when preferences storage is allowed (`ctw.theme`, listed in the cookie policy), and is applied before the page draws.
- The home page hero scrolls with a parallax effect and ends in a soft line instead of a hard edge; the alerts section shows an animated SVG scene (the bell rings, rows light up, an email floats out) instead of a picture. Both stay still when the visitor prefers reduced motion.
- New screenshots of the app on the home page, taken from a QA database with synthetic data.
- A registry filter in the search and alert filters: chips with each registry's flag, kept in the URL (`source`). A study registered in several registries matches any of them.
- The header shows only the logo, slightly larger, and it always leads to the home page.
- Study translation on request: a study page offers "Translate to <language>" for the interface language and a switch back to the original. Title, summary, conditions and eligibility criteria are translated by a self-hosted LibreTranslate (new optional `translator` service, `translation` Compose profile, `TRANSLATION_*` settings), labelled as machine translation, stored per study and language, shared with every reader and made again when the registry text changes. Free for every account, limited per hour (`GET`/`POST /api/trials/{source}/{source_id}/translations/{locale}`).
- A study page has a "Create an alert" button for the study's main condition, which opens a new alert with that condition filled in. It is hidden when the record lists no condition.
- The data sources page shows each registry's licence and attribution in the reader's language, as a public summary without the internal review notes.

### Changed

- The website footer has four columns on a dark background in both themes: the brand (a new all-white logo, `public/logo-white.svg`, a short description and the not-medical-advice notice), Product, Account (create account and log in, or the app pages once signed in) and Legal. Legal also shows SSL/HTTPS, privacy and secure payment (Stripe) badges, where the privacy badge names the law the reader's language usually follows (LGPD, GDPR, RGPD, 個人情報保護法, 개인정보 보호법, 个人信息保护法, 個人資料保護法). A bottom bar holds the copyright with "All rights reserved" and a back-to-top button, and a small icon links to trentin.software.
- The terms of use, privacy policy and cookie policy are published as final: the draft notice and the `LEGAL_DOCUMENTS_REVIEWED` setting are removed. In each language the applicable-law section lists that language's own jurisdiction first, with its local consumer remedies (for example Procon and consumidor.gov.br in Portuguese, the 188 hotline in Japanese, 1372 in Korean, 12315 in Simplified Chinese, 1950 in Traditional Chinese, and the Spanish and Latin American consumer authorities in Spanish).
- The product is now called Clinical Trial Finder (site, emails, legal documents, `APP_NAME` default). Registry requests identify as `ClinicalTrialFinder/1.0`. The repository, Docker image, Composer package and Stripe price lookup keys keep their old names.
- Commercial use is now permitted for every registry: records from ANZCTR, CRIS, EDA (Egypt), HRA, MOZ Ukraine, Orphanet, PPB Kenya, ReBEC, SÚKL and UMIN-CTR appear in AI digests too, and the data sources page no longer marks them "Shown free of charge; not used in paid features." The terms of use drop the sentence saying some registries are kept out of paid features (`legal.version` 2026-12-07).

### Fixed

- The registry health check no longer fails every run because of a registry-side fault already recorded: a source listed in `registries.health.degraded` with its reason is still checked, its failure is reported as `"outcome":"degraded"` with the reason in `known_issue`, and only other unhealthy sources fail the run. TFDA is listed: since 2026-12-14 its server closes the open data 205 export before the ZIP is complete. The new TFDA trial information site (`e-sub.fda.gov.tw`) was reviewed as a replacement and is blocked: its data-use statement forbids republishing the records (see `docs/registries-evaluation.md`).
- DRKS allows 300 seconds per request (`SourceAccess::$timeoutSeconds`), like TFDA. Its full JSON export is about 30 MB, and GitHub runners stopped after 60 s on every scheduled health run from 2026-12-09 to 2026-12-14.
- MOZ Ukraine reads the protocol code when an annex writes "редакція" (edition) instead of "версія" (order 1993 of 09.12.2026). Until this fix, the health check failed from 2026-12-10.
- Searching by registry no longer times out (HTTP 504): the page of results is chosen by id from new `(canonical_trial_id, sort column)` indexes and only its 20 studies are then loaded, instead of MySQL reading every candidate row with its raw registry record. Local MySQL gets a 1 GB buffer pool.
- Concurrent imports no longer lose studies to deadlocks: a study's transaction is tried up to six times, after a random, growing pause (it was tried three times at once, and a busy ClinicalTrials.gov run failed 498 of 1,243 studies).
- DRKS imports again: robots.txt Disallow rules are no longer applied to registry downloads and pages (they are public pages), and a robots.txt that cannot be read no longer stops a run. Crawl-delay is still honoured. DRKS is back in the scheduled health check.
- Only ClinicalTrials.gov was imported on schedule: every registry that may run (not waiting for an operator key or a written permission) now has its own daily import.
- Long imports failed as "attempted too many times" and stayed "running": the queue handed a job to another attempt after 90 seconds (`retry_after`) while it ran for hours. Imports now use their own `imports` connection (retry after 6 h 15 min) and the new `importer` container.
- The registry filter (`source[]`) no longer reads every study row: it compares only ids collected from indexes, so filtering 7,600 local studies takes about 1 s instead of timing out (HTTP 504).
- Slow local pages on Docker Desktop: PHP dependencies now live in a `vendor` Docker volume instead of the bind mount, installed by the entrypoint when the volume is empty or `composer.lock` changes. A warm API request went from about 3.5 s to 0.15 s and `artisan` from about 11 s to 1 s on Windows.
- UMIN-CTR imports its real dump, checked on 2026-12-06 (63,509 rows):
  - the line of column groups above the column names is read;
  - the sponsor comes from the "Institute" column;
  - pre-2006 `C000000000` numbers and numbers ending in `_` are accepted;
  - the whole IRB contact group stays out of the kept row.
- Search results, alert matches and duplicate links from registries other than ClinicalTrials.gov opened `/studies/null`; they now open the study.
- The language menu was unreadable when open in dark mode (dark text on a dark list); it now has its own colors, a globe icon and a visible focus ring.
- The app header no longer breaks "AI digests" over two lines, also with longer Spanish and Portuguese labels.
- The disclaimer said every study came from ClinicalTrials.gov; it now speaks of public registry data, in the app and in the search API's `meta.disclaimer`.
- The home and sources pages share one request for the registry list.
- The UMIN dump is now downloaded as sent, about 45 MB instead of about 185 MB inflated by the HTTP client, so an import fits in the default 128 MB of memory. A copy stored uncompressed earlier is still read.

### Security

- Updated `laravel/framework` to 13.46.0, `guzzlehttp/guzzle` to 8.7.0 and `predis/predis` to 3.8.1. These versions fix the advisories published from 2026-12-09 to 2026-12-14 that `composer audit` reported in the Packages and Security workflows: operator injection in `whereRelation()`/`wherePivot()`, `X-Forwarded-Prefix` handling with trusted proxies, an open redirect in `enforceSameOrigin()`, memory exhaustion in validation messages, Guzzle header parsing, and Predis RESP3 parsing. Symfony components moved to 8.2.1 along with them.
- The CodeQL workflow uses `github/codeql-action` v4, because v3 is deprecated in December 2026.

### Documentation

- Registry evaluation and roadmap, after the operator reported on 2026-12-07 that HRA, ANZCTR, SÚKL, Orphanet and UMIN-CTR gave written permission:
  - HRA and UMIN-CTR import, still outside AI digests;
  - ANZCTR's search sits behind reCAPTCHA and a Cloudflare challenge and needs an XML feed;
  - SÚKL's host did not answer;
  - Orphanet needs its contracted dump address.

## [0.5.0] - 2026-12-07

### Added

- `php artisan billing:create-test-prices` creates the Pro AI ($19) and Team AI ($99) monthly USD prices in a Stripe sandbox, once (each price has a lookup key), refuses a live key and prints the `STRIPE_PRICE_*` lines for `.env`.
- A `stripe` Docker Compose profile runs the Stripe CLI and forwards the webhook events Cashier handles to `/stripe/webhook` (`docker-compose --profile stripe up -d stripe`).

- `BILLING_AUTOMATIC_TAX` (off by default) turns on Stripe Tax through Cashier: Checkout and new subscriptions calculate tax, Checkout requires the billing address, accepts a tax ID and saves the address on an existing Stripe customer. Turn it on only after Stripe Tax is active in the Stripe account.
- Plan prices include tax (`billing.tax_behavior` = `inclusive`): `billing:create-test-prices` creates them that way and `billing:check-prices` reports a price that adds tax on top; checkout still sells it.
- A registry source can allow a longer request timeout than `REGISTRY_TIMEOUT` (`SourceAccess::$timeoutSeconds`); the per-registry lock follows it.
- AI digests on request: a **Get AI digest** button on the Alerts page and `POST /api/alerts/{id}/digests` ask for the alert's last full day or week. The edition is generated once on the queue, shown on the page and emailed; asking again returns the same edition, and each change's summary stays shared across users. Requests are limited to 20 per hour per account; a paused alert or one with AI digests off gets 422.

### Changed

- AI digests are no longer scheduled at 07:30, so the AI provider is called only for digests someone asked for. `digests:dispatch` stays available to the operator. Digest responses include `status` (`pending`, `generated`, `empty`, `skipped`).

### Fixed

- TFDA allows 300 seconds per request: its trials ZIP timed out after 60 seconds from GitHub's runners and failed the scheduled registry health run of 2026-12-07.
- A TFDA download that stops early is fetched again and never stored. The export has no Content-Length, so the 12:17 UTC health run of 2026-12-07 parsed a truncated ZIP (ZipArchive error 35) without retrying it. A download now counts as complete only when the ZIP ends with its end-of-central-directory record (`RegistryFetcher::get(..., isComplete:)`), and a stored copy that fails the check is not used for a conditional request.

### Documentation

- Billing setup in every README: a Stripe sandbox first (test keys, prices, webhooks through the Stripe CLI, test cards for checkout, plan swap, cancellation, resumption and a failed payment, customer portal, tax and receipts; pausing and email changes stay off in the portal, and `BILLING_AUTOMATIC_TAX` waits until Stripe Tax is active), then the steps to go live with a production webhook from `cashier:webhook`.
- Roadmap stage 12: the Stripe sandbox was configured and verified on 2026-12-06 (test keys, prices, webhook forwarding, checkout with the 4242 and 3-D Secure cards, a declined card, plan swap, cancellation, resumption, the customer portal and email receipts). A failed renewal was then checked with a Stripe test clock: `past_due` returns the account to Free, paying the open invoice restores the plan, and Stripe's cancellation after the retries reaches the app. Stripe Tax is not available for Brazilian Stripe accounts, so `BILLING_AUTOMATIC_TAX` stays off and the prices include tax.
- Registry evaluation: the RENIS certificate chain, the October 2026 EDA layout, the MOZ amendment wording and Health Canada's timeouts from GitHub's runners. AGENTS.md explains how to read an unreadable robots.txt and how to handle a missing intermediate certificate without turning off TLS verification.

## [0.4.1] - 2026-12-06

### Fixed

- RENIS could not be read on Linux (the Docker image, GitHub runners): `datos.salud.gob.ar` does not send its intermediate certificate (Sectigo Public Server Authentication CA DV R36) and OpenSSL, unlike Windows, does not fetch it. Registry requests now trust the system roots plus the public intermediates in `resources/certificates/registry-intermediates.pem`; certificate verification stays on.

## [0.4.0] - 2026-12-06

### Added

- Mailpit in Docker Compose for local email testing: `.env.example` sends mail by SMTP to the `mailpit` service, and its inbox is at `http://localhost:8025` (`FORWARD_MAILPIT_UI_PORT`). CI keeps `MAIL_MAILER=log`.
- Email content tests: the alert, team invitation, password reset and verification emails are sent through the real mail channel in all seven languages and checked line by line (subject, body, links, translated mail template), and the AI digest email is checked against the stored report, in the digest's language.

### Fixed

- `laravel/framework` updated to 13.45.0 (CVE-2026-142610), with the Symfony components it brings (8.2).
- Registry health workflow installs `poppler-utils`, so the EDA Egypt and MOZ Ukraine PDFs can be read on the runner. DRKS is left out of the scheduled health check while its robots.txt disallows every path.
- EDA Egypt importer reads the registry edition of October 2026 (twelve columns with a separate EDA decision, the Arabic address block on every page, no "Registry updated" line): the PDF is extracted with a fixed pitch, the edition is dated by its landing-page link, and the "Active" and "Pending activation" statuses map to active-not-recruiting and not-yet-recruiting. The July 2026 layout is still read.
- MOZ Ukraine importer accepts protocol codes followed by an amendment ("…, Поправка 2") instead of a version.
- A robots.txt that cannot be read (server error or no connection) is retried with the usual backoff, then reported with its cause ("HTTP 503", the connection error) and classified as a connectivity failure by the registry health check, instead of as a robots.txt rule; requests to that host are still refused, as RFC 9309 requires.
- Registry downloads shorter than their declared Content-Length are fetched again and never stored, so a connection that closes early (as in a TFDA run that got an incomplete ZIP) no longer reaches the parser or replays from the stored copy.
- Fixed-width PDF tables keep two columns printed under the same label: the second is keyed with a number ("Study (2)") instead of overwriting the first.

### Documentation

- Registry evaluation: INCa (France) is online again without an export or API and needs written permission; the ECLAIRE API (French trials, open, nightly) is listed as a candidate pending confirmation of commercial reuse.
- READMEs: the EDA PDF is read with a fixed character pitch (every row of the 14/10/2026 edition checked against the published PDF), and polite access describes the retried and reported unreadable robots.txt and the refetched cut-short downloads.
- Registry evaluation and READMEs: DRKS is blocked by its robots.txt since 2026-12-05 (`Disallow: /*#downloadModal` reads as `Disallow: /*`) until BfArM corrects the line or grants permission.

## [0.3.0] - 2026-12-03

### Added

- Public website for visitors, in all seven languages: home page, pricing (read from `GET /api/plans`), data sources (new public `GET /api/registries`, which lists only the registries studies can be imported from today, with licence, attribution and terms), and the terms of use, privacy policy and cookie policy. The legal documents have sections for the EU/EEA, the United Kingdom, Brazil, the United States, Canada, Japan, South Korea, mainland China, Taiwan and Spanish-speaking Latin America, name the operator from the `LEGAL_*` settings (new public `GET /api/legal`), and show a draft notice until `LEGAL_DOCUMENTS_REVIEWED=true`. `/` now shows the home page to everyone (it used to redirect to `/search`); signed-in users get a link to open the app.
- Website visuals: SVG illustrations, product previews drawn with synthetic data (search results with the status track and an alert email), AI-generated decorative images, screenshots of the app captured from a QA database by `scripts/capture-screenshots.mjs`, more Font Awesome icons, and AOS (Animate On Scroll, new `aos` dependency) for section transitions on the website and inside the app (page titles, panels and list items), off when the visitor prefers reduced motion.
- Cookie banner and preferences page: optional browser storage (the language remembered on the device) is written only after consent, refusing removes it, and a Global Privacy Control signal counts as a refusal.

### Changed

- Registration requires accepting the terms of use and privacy policy (`accept_terms`); the accepted version and time are stored on the user (new migration).
- The Public Sans font is served from `public/fonts/` instead of Google Fonts.

## [0.2.0] - 2026-12-02

### Added

- Stage 9 quality gates: an isolated scheduled/manual registry health workflow, a production-adapter health runner with observed HTTP metadata and structured failure reporting, independent 80% PHP line, method and class coverage gates, web coverage reports, Playwright critical journeys, scheduled k6 baselines, defensive response headers, authentication/authorization regression coverage, and CodeQL/Semgrep/Gitleaks/dependency audits. The Docker image now builds PCOV for reproducible local Clover reports. On 2026-12-01, CI on main (run 46685531942) passed 587 PHP tests / 3875 assertions and the independent 80% gates at 94.19% lines (8062/8559), 81.20% methods (998/1229) and 90.74% classes (245/270). Vitest passed 17 tests, web coverage passed 17 tests, the type check and the production build passed, and Playwright passed 11 journeys. A local health check verified ClinicalTrials.gov, CTIS, ISRCTN and REec; ISRCTN and REec parsed as valid empty results. EUCTR, DRKS, ReBEC, RENIS, TFDA, PPB Kenya, EDA Egypt and MOZ Ukraine stayed blocked before any request because `REGISTRY_CONTACT` is missing. Health Canada timed out after 60 seconds with no bytes received. The scheduled health run 46645517084 verified only ClinicalTrials.gov; CTIS, ISRCTN, REec and Health Canada failed on Redis name resolution before any registry request, and the same eight registries were blocked because the contact secret was empty. The checker still calculates class coverage by unique class names and covered statements/methods, and PHPUnit documents `app/` as the production-code scope while excluding vendor and test code. k6 ran locally for 30 seconds at 10 VUs and recorded p95 17.51 s with 24.39% failed requests. The performance workflow is configured for Mondays at 05:00 UTC and `workflow_dispatch`; GitHub Actions has not run it.
- Groundwork for more registries and duplicate handling: records keep their registry (`source`) and identifier there (`source_id`); registry identifiers are normalized (NCT, EU CT, EudraCT, ISRCTN, DRKS, ACTRN, ChiCTR, jRCT, UMIN, CRIS, CTRI, ReBEC, PACTR, UTN) and indexed; records that share one are linked and shown as one study, with the registry listed first in `config/registries.php` preferred. Same-registry matches and groups that would hold one registry twice wait for review at `/api/admin/trial-links`, and reviews survive re-imports. Searches list each study once (new `source[]` filter), the study API lists its other registrations, alerts do not repeat news reported by a second registry, and digests have one item per study. `clinicaltrials:fetch --source` and `trials:reconcile-duplicates` (run once after upgrading).
- Twelve more registries, imported with `clinicaltrials:fetch --source=<key>`: CTIS, ISRCTN, EU Clinical Trials Register, DRKS (CC BY 4.0 records only), REEC, ReBEC, RENIS, Health Canada, TFDA, Pharmacy and Poisons Board (Kenya), Egyptian Drug Authority and Ministry of Health of Ukraine orders. Each one records its legal review (terms, licence, attribution, whether automated access and commercial use are allowed); records of registries whose terms do not confirm commercial use are shown with attribution but left out of AI digests. The study API returns the registry's `attribution`, shown on the study page, and links registries without a page per identifier to the address the record was read from. IRAS and CAAE numbers are now linked too.
- Admin > Registry access (`GET /api/admin/registries`): for every registry, what is missing to use its data (an operator key, written permission or confirmation of paid use), whom to contact, the settings to change and whether they are set, the licence and the last import, with the steps to follow; plus the registries that cannot be imported yet and why. Draft request messages are in `docs/registry-access-requests.md`.
- Eight more importers, built and tested but off until the operator provides what each registry requires: NCI Clinical Trials Search API, MFDS and CRIS (operator keys; CRIS is non-commercial, so its records stay out of AI digests), and ANZCTR, UMIN-CTR, HRA, SÚKL and Orphanet (written permission recorded with `REGISTRY_PERMISSION_<KEY>`; until then every request is refused). API keys passed in a query string are sent but never stored or logged.
- Scraping base shared by every importer (`RegistryFetcher`): a user agent with a contact address (`REGISTRY_CONTACT`), robots.txt and Crawl-delay honoured for downloads and web pages, one request at a time per registry with a minimum interval, bounded retries honouring `Retry-After`, conditional requests, stored response bodies (`registry_pages`) and `clinicaltrials:fetch --from-cache` to parse them again after a parser fix. Logins, captchas and HTTP 401/403 stop the run and are never retried. Parsers for HTML, CSV (with encoding conversion), XLSX, PDF text (`pdftotext -layout`, `poppler-utils` added to the image) and fixed-width tables.
- Each study keeps the record as published (`raw_format`, `raw_document`, `raw_url`) and a hash of its normalized content; an unchanged record is not rewritten. Runs record the share of filled fields, and a run of a downloaded or scraped registry that parses far fewer records or fields than the last one is marked `partial` with the reason.
- `docs/registries-evaluation.md` records the legal review of 27 registries, including those blocked and what each needs (WHO ICTRP, UMIN-CTR, CRIS, ANZCTR, HRA, the HMA-EMA catalogue, RNEC, SÚKL, Plataforma Brasil, CDE/NMPA, TİTCK, Orphanet; INCa was unavailable; MFDS and NCI need an operator key).
- Roadmap stage 8 (more registries): a multi-registry schema, a scraping base with a legal check per source, and importers planned for ISRCTN, Health Canada, CTIS, EudraCT, DRKS, REEC, CRIS, MFDS, UMIN-CTR, TFDA, ANZCTR, RENIS, ReBEC, NCI, EDA, CDE/NMPA and others, with WHO ICTRP conditioned on WHO's confirmation of its terms.

### Changed

- The test database is built from a schema dump, `database/schema/mysql-schema.sql`, and then runs only newer migrations: on Docker Desktop a fresh migration went from 6 min 47 s to 1 min 31 s. The app image installs Oracle's MySQL 8.4 client (signing key pinned by fingerprint) to create and load the dump. The dump holds no data; new installs still create plans, roles and permissions with `db:seed`. 587 PHP tests passed locally on the dump-built database.
- Composer lock updates the Symfony components flagged by `composer audit` to the patched 8.1 releases: `http-kernel` 8.1.13, `http-foundation` 8.1.13, `mailer` 8.1.12, `mime` 8.1.12, `routing` 8.1.12 and `var-dumper` 8.1.12. On main, CI (run 46700146269), Packages (run 46700146112) and Security (run 46700146046) then passed; `composer audit` and `npm audit` reported no vulnerabilities.
- npm lock updates `minimatch` from 11.0.9 to 11.0.10 for GHSA-3924-r96c-gp9w (low severity), which failed `npm audit --audit-level=low` in the Packages and Security workflows on main (runs 47601772449 and 47601772359). `npm audit` reports no vulnerabilities; CI (run 47615965422), Packages (run 47615965413) and Security (run 47615965300) then passed on main.
- The registry health workflow sets `CACHE_STORE=array` so a missing Redis service is not reported as a registry parse failure. The performance workflow starts `php artisan serve --no-reload` in the same step as k6. GitHub Actions has not run either corrected workflow yet.
- Stage 9 browser checks now exercise search filters, profile persistence, alert creation/editing/deletion, workspace creation/deletion, digest samples and a fake checkout redirect. Tests share only the admin authentication token, require an actual 401 for invalid credentials, run with one worker and an English locale, and are included in TypeScript checking. CI preserves QA environment variables with `artisan serve --no-reload`, replaces the unsupported `cache:put` command with a cache round-trip check, and retains browser failure diagnostics for seven days. The browser suite passed in CI on main (run 46685531942).
- The web app uses Tailwind CSS 4 (`@tailwindcss/vite`), with the existing palette as theme tokens that follow the light and dark schemes. The header and the search page were redesigned: results are cards, the status track is a progress rail with a status label, filter choices are chips, and on small screens the menu and the filters open as panels. The account, alerts, study, digest, team and administration pages, and the shared auth, digest, language, loading and pagination components, now use the same utilities. No Vue file keeps a scoped style block.
- npm 12.2.3 is pinned in the Docker image, the `node` service and CI.
- Font Awesome 7 Free icons in the header, the admin tabs, the search page, the filters and the pagination.
- Loading feedback: a start screen until the first page is ready, a progress bar at the top while any request or page change is running, placeholder cards on the first search, and spinners on the pages that load data.

### Fixed

- The Secret scanning job passes the workflow token to gitleaks-action, which now refuses to scan pull requests without it; it had failed on every pull request before scanning anything.
- The "public digest samples load" browser journey finds the report by its structure; the Tailwind move had removed the CSS classes it looked for.

## [0.1.0] - 2026-11-23

First release.

### Added

- READMEs in Spanish, Simplified Chinese, Traditional Chinese, Japanese and Korean, next to the English and Brazilian Portuguese ones, linked from each other.
- Internationalization: the web app, API messages (validation, authentication, business errors), emails and AI digests in English (default and fallback), Brazilian Portuguese, Spanish, Simplified Chinese, Traditional Chinese, Japanese and Korean. The API answers in the `Accept-Language` language and sends `Content-Language`; accounts store a `locale` (set at registration, changed with `PUT /api/account/locale`) used for their emails; AI digests can be written in all seven languages, with localized factual fallbacks and dates and advice/efficacy checks for each language. The web app has a language menu, starts in the browser's language and formats dates, numbers and prices for the chosen language. Tests check that every language has every key and placeholder.
- Free core with paid AI digests. New plans in USD: Free ($0), Pro AI ($19/month) and Team AI ($99/month per team). Search, study details, change history, saved searches and basic alerts are free on every plan.
- AI digests for saved searches: daily or weekly, in English or Brazilian Portuguese, turned on or off without touching the basic alert. The backend counts and ranks the matching changes from the saved-search criteria and links every study to ClinicalTrials.gov; the model (any OpenAI-compatible API, `config/ai.php`) only words factual summaries from public registry facts, and its JSON answer is validated. Invalid output, provider failures after bounded retries and a disabled provider fall back to a factual summary, recorded on the edition. Summaries are cached per change version, language and prompt version. Editions have a stable identity and one delivery per recipient; `digests:dispatch daily|weekly` is scheduled at 07:30.
- Team AI workspaces: one team per subscriber, invitations of registered users by email with explicit acceptance, member removal and leaving, shared saved searches managed by the owner, team digests to members who opted in, and a report page for each team digest.
- Structured change tracking: site-level recruitment status, a snapshot of tracked facts per study, before-and-after details for overall status, sites added, removed or updated, key dates (original precision kept) and posted results, and a stable fingerprint per change. Reordered site lists are not a change.
- `php artisan billing:check-prices` links the configured Stripe prices (`STRIPE_PRICE_PRO_AI`, `STRIPE_PRICE_TEAM_AI`) to the plans and checks amount, currency and interval; checkout refuses a mismatched price.
- Web app: plan cards with USD prices, AI digest controls with a preview and upgrade action for free users, two sample digest editions (`/digests/samples`), digest reports, and team pages.
- `GET /api/admin/digests` and `GET /api/admin/plans` for operators.
- Search API: `GET /api/trials` with pagination and filters for text (MySQL full-text), condition, keyword, MeSH term, status, phase, study type, sponsor, country, city, dates, results and distance; `GET /api/trials/{nct_id}` with every related list, PubMed links and recorded status changes.
- Alerts: saved searches limited by the plan's `alerts_limit`, matched after each import, with instant, daily or weekly emails and optional status-change notices (`alerts:send-digests`).
- Billing with Stripe through Laravel Cashier: checkout, plan changes with proration, cancellation, resuming, customer portal, a 14-day signup trial, and webhooks that keep the account's plan in sync.
- Registration, email confirmation, token refresh, password reset, profile and password changes, and a rate limit on login.
- Permission middleware on every protected route, and administration endpoints for users, plans, roles and imports, with the new `manage_imports` permission.
- Vue 3 web app (Vue Router, Pinia, TypeScript) served by Laravel: search, study pages, alerts, account and plan, and administration.
- Import runs (`import_runs`) and study changes (`clinical_trial_changes`), a queued import job scheduled daily, and `queue` and `scheduler` Docker services.
- Redis 8.10 service as the cache store (also used by rate limiting and the JWT blacklist), through the Predis client.
- `clinicaltrials:fetch` options `--since`, `--full`, `--max-pages` and `--queue`.
- `primary_completion_date` and `has_results` are stored; search indexes and a full-text index on titles and summary.
- Model factories for the clinical trial tables, alerts and users; PHPUnit tests for the API, the import (with a recorded API response and `Http::fake()`), alerts, billing and administration; Vitest tests for the web app; a GitHub Actions workflow.
- `Packages` workflow that audits the Composer and npm lock files, with *tests* and *packages* status badges in both READMEs.
- Evaluation of other registries (WHO ICTRP, EU CTR/CTIS, ReBEC) in `docs/registries-evaluation.md`, and a project logo.

- English and Brazilian Portuguese READMEs, a roadmap, this changelog, and an `AGENTS.md` guide.
- `php artisan clinicaltrials:fetch` imports studies from the ClinicalTrials.gov API v2. `--pageSize` sets how many studies are read (default 100). Studies are matched by NCT number, so re-running the import updates existing records, and related lists are replaced with the current version from the API.
- Partial dates from the API (`YYYY`, `YYYY-MM`) are stored as full dates.
- Clinical trial tables for secondary identifiers, collaborators, publications and MeSH terms, and new study fields: organization study ID, status verified date, detailed description, eligibility criteria, minimum and maximum age, sex, first posted and last updated dates, acronym, responsible party type, FDA-regulated drug and device flags, expanded access, IPD sharing, and the raw API response.
- JWT authentication with `tymon/jwt-auth`: `POST /api/auth/login`, `POST /api/auth/logout` and `GET /api/auth/me`, with the `api` guard using the `jwt` driver.
- Clinical trial data model: studies with conditions, keywords, locations, interventions, arm groups and outcomes.
- Roles, permissions, plans and subscriptions, with a seeder for the Basic, Pro and Enterprise plans, the `Admin` and `User` roles, their permissions, and an administrator account.
- Laravel 11 application with a Docker Compose stack: PHP 8.3 FPM, MySQL 8.0, nginx and a Vite dev server. The `app` container waits for MySQL, installs dependencies, generates the app key and runs migrations on start.

### Changed

- New accounts start on Free without the 14-day trial (`TRIAL_DAYS` removed). One saved-search limit for every plan (`SAVED_SEARCH_LIMIT`, default 100) replaces the per-plan `alerts_limit`; saved searches above it are kept.
- Basic, Pro and Enterprise are legacy plans: no longer offered or seeded on new installs and without AI features. Their subscriptions, prices, Stripe price IDs and customers are unchanged, and their subscribers can still cancel, resume, use the portal or move to a current plan.
- Alert matching skips changes already matched, so a retried job does not duplicate matches or notifications.
- TypeScript 7 checks the web app's `.ts` files; `vue-tsc` checks the `.vue` files on the official TypeScript 6 package (`@typescript/typescript6`), because TypeScript 7 no longer has the JavaScript compiler API. `npm run typecheck` runs both.
- npm audit reports no vulnerabilities: `picomatch` updated, and `glob` and `minimatch` overridden with patched versions for `@vue/test-utils`.
- The cache moved from the database to Redis (`CACHE_STORE=redis`, Predis client, Redis database 1). The queue and sessions still use the database.
- The GitHub Actions workflow runs on pushes and pull requests to `main`, on tags, and by hand; pushes to `dev` and `hom` do not start it. Branches flow from `dev` to `hom` to `main`.
- Upgraded to PHP 8.6, Laravel 13, PHPUnit 13, Guzzle 8, Tinker 3, MySQL 8.4 LTS, Node.js 26 and Vite 8, with every other dependency on its latest release.
- The import uses the production endpoint `https://clinicaltrials.gov/api/v2/studies`, verifies TLS certificates, follows every page, retries rate limits and server errors with backoff, and by default reads only studies updated since the last successful run. Each study is saved in its own transaction.
- Related lists are always replaced, so an empty list from the API removes the old rows.
- The import logic moved from the command into services (`app/Services/ClinicalTrials/Import`); the command keeps its name and `--pageSize`.
- A failed login returns HTTP 401 instead of HTTP 200 with `status_code` in the body. Logout returns 204.
- `subscriptions` adapted to Cashier: `payment_provider_id` renamed to `stripe_id`, `status` to `stripe_status`; `plan_id` is now nullable.
- Long free-text columns (outcome measure and time frame, intervention name, arm label, facility, reference URL) widened to `TEXT`.
- Composer package and `APP_NAME` renamed from the Laravel skeleton defaults; `.env.example` has the Docker database values, `JWT_SECRET` and the Stripe settings. Host ports are configurable.

- Clinical trial models moved to `App\Models\ClinicalTrials`.
- Long text fields of `clinical_trials` widened: `official_title` and `brief_summary` to `TEXT`, and `detailed_description`, `eligibility_criteria` and `raw_json` to `LONGTEXT`, so long API values are no longer truncated.

### Fixed

- `ClinicalTrialMeshTerm` had the namespace `App\Models\clinicalTrials`, which broke PSR-4 autoloading.
- Plan `features` were JSON-encoded twice by the seeder.
- Expected API errors, such as invalid credentials, are no longer written to the log, and the container keeps `storage/` writable by PHP-FPM.
- Vitest failed in CI because `laravel-vite-plugin` refuses to start when the `CI` variable is set; the plugin is now skipped while Vitest runs.

### Removed

- Laravel Sanctum; the API uses JWT only.
- The framework's example tests and welcome page.

[Unreleased]: https://github.com/czarist/clinical-trial-watcher/compare/v0.6.1...HEAD
[0.6.1]: https://github.com/czarist/clinical-trial-watcher/compare/v0.6.0...v0.6.1
[0.6.0]: https://github.com/czarist/clinical-trial-watcher/compare/v0.5.0...v0.6.0
[0.5.0]: https://github.com/czarist/clinical-trial-watcher/compare/v0.4.1...v0.5.0
[0.4.1]: https://github.com/czarist/clinical-trial-watcher/compare/v0.4.0...v0.4.1
[0.4.0]: https://github.com/czarist/clinical-trial-watcher/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/czarist/clinical-trial-watcher/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/czarist/clinical-trial-watcher/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/czarist/clinical-trial-watcher/releases/tag/v0.1.0
