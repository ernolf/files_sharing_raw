<!--
  SPDX-FileCopyrightText: 2026 [ernolf] Raphael Gradenwitz <raphael.gradenwitz@googlemail.com>
  SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.10.1] - 2026-12-10

### Fixed

- Legacy shims in order, no redirect loop below /rss (#292)

[0.10.1]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.10.1

## [0.10.0] - 2026-12-08

### Added

- Support Nextcloud 36 on PHP 8.3 to 8.6 (#211)
- Declare csp_editor_group in a config lexicon (#270)

### Changed

- Ship composer/autoload.php with the class map (#224)
- Resolve the local path only for an offload (#232)
- Read the share and its raw row once per request (#235)
- Fewer database queries on share pages and in the share API (#278)

[0.10.0]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.10.0

## [0.9.1] - 2026-12-01

### Fixed

- Match path_contains against the requested path (#134)
- Declare the redirect query string safe for the redirect target (#180)
- Keep the app icon an outline in the app list (#201)
- Exclude vendor-bin/ from the string extraction (#204)

[0.9.1]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.9.1

## [0.9.0] - 2026-10-10

### Added

- Add app icon (#110)
- Confirm saved raw link settings with a toast (#119)
- Refuse raw access on password-protected shares (#124)
- Accept /raw and /rss as absolute path_prefix in raw_csp (#125)

### Fixed

- Move app icon bottom edge closer to the chain link (#111)
- Load dialogs styles in the sidebar bundle (#118)

[0.9.0]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.9.0

## [0.8.0] - 2026-10-06

### Added

- Choose the CSP editor group in the admin settings (#89)

### Changed

- Require Nextcloud 34 and PHP 8.2 (#92)
- Legacy URLs under /apps/files_sharing_raw/ always redirect to /raw/ with 307, and the setup check for cores without root routes is gone (#96)

### Fixed

- Register services through IRegistrationContext for Nextcloud 36 (#87)
- Point the raw-public-url route at PublicUrlController (#97)

[0.8.0]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.8.0

## [0.7.3] - 2026-09-19

### Fixed

- Read the per-share CSP even when raw_csp is unset (#71)

[0.7.3]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.7.3

## [0.7.2] - 2026-08-18

### Fixed

- Keep the stored CSP when a share is updated (#54)

[0.7.2]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.7.2

## [0.7.1] - 2026-07-25

### Fixed

- Align the raw-link sidebar entries

[0.7.1]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.7.1

## [0.7.0] - 2026-07-24

### Added

- Show raw-link option wherever sharing sidebar is used

### Fixed

- Prevent the app from being limited to groups
- Adapt source strings for translation

[0.7.0]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.7.0

## [0.6.0] - 2026-07-10

### Changed

- **BREAKING** The patch era is over: Nextcloud core grants `files_sharing_raw` its root routes since **32.0.7 / 33.0.1**, so the manual `RouteParser.php` patch is no longer needed nor supported. On older cores the app keeps working with the longer `/apps/files_sharing_raw/…` fallback URLs, and a setup check reports when the root aliases are inactive.
- The supported range is now Nextcloud 32–35 on PHP 8.1–8.5.
- Internal modernization: the build moved to [ncmake](https://github.com/ernolf/ncmake), the licensing is REUSE compliant, and every change now passes CI gates (php-lint, coding standard, psalm, eslint, stylelint, phpunit, vitest) backed by first unit test suites.

### Fixed

- The CSP save button in the Files sidebar is no longer squeezed to an unreadable width.
- The "Enable raw link" toggle icon now matches the size of the native share toggles.
- The share-update listener was registered for an event that does not exist in OCP and never fired; the dead code was removed.

### Removed

- `patch-route-parser.sh` and the AIO patch guide (`Readme-aio.md`) — obsolete since the core ships the root route grant.

[0.6.0]: https://github.com/ernolf/files_sharing_raw/releases/tag/v0.6.0

## [0.5.3] - 2026-05-17

### Fixed

- `Content-Type` response header now includes `; charset=utf-8` for `text/*` and
  XML-based MIME types (`application/xml`, `*+xml`). Previously, RSS feeds and other
  XML files were served without a charset declaration, causing W3C validators and some
  clients to misinterpret the encoding.

## [0.5.2] - 2026-03-12

### Added

- `Readme-aio.md`: step-by-step patch guide for Nextcloud AIO / Docker users; linked from the
  Installation section of `Readme.md`.

### Fixed

- Requests to `/apps/files_sharing_raw/{token}` (and `/{token}/{path}`, `/rss`, `/u/{userId}/{path}`)
  on installations with the `rootUrlApps` patch applied now correctly `307`-redirect to the
  canonical `/raw/...` or `/rss/...` URL. Previously, these URLs returned Nextcloud's own 404
  because the routes ceased to exist once the patch was active.
- `/raw/rss` is now redirected to the canonical `/rss` URL when root aliases are active.
- `CspManager`: `/rss`-prefixed request paths are now correctly normalized to
  `/apps/files_sharing_raw/rss/...` before CSP rule matching, consistent with `/raw/...` handling.

## [0.5.1] - 2026-03-05

### Added

- Admin setup check (Settings → Administration → Overview): warns when
  `files_sharing_raw` is not yet registered in Nextcloud core's `rootUrlApps`
  list, with a direct link to the documentation.

### Changed

- `patch-route-parser.sh`: now auto-detects the Nextcloud root by walking up
  the directory tree until `occ` is found; prompts interactively if
  auto-detection fails.
- Built JS assets (`js/`) removed from git tracking; generated by the build
  process and excluded via `.gitignore`.

### Fixed

- Readme: Installation and Updating sections restructured; webserver offload
  security warning added; table of contents completed.

## [0.5.0] - 2026-03-03

### Breaking Changes

- **App renamed** from `raw` to `files_sharing_raw`; PHP namespace from `OCA\Raw`
  to `OCA\FilesSharingRaw`. All routes are now exclusively available under the
  `/raw/` root alias (requires `files_sharing_raw` entry in Nextcloud core
  `RouteParser.php`). Config keys (`raw_*`) are **unchanged**.
- Routes without root alias removed: `/apps/raw/s/{token}`, `/apps/raw/{token}`,
  `/apps/raw/{token}/{path}`, `/apps/raw/u/{userId}/{path}`.
  Private access now requires `/raw/u/{userId}/{path}`.

### Added

- **UI-based raw share management** (Files sidebar integration):
  - "Enable raw link" toggle in the share's Advanced settings panel.
  - REST API: `GET/POST /api/v1/raw-share/{shareId}`,
    `GET /api/v1/raw-shares/{fileId}`, `GET /api/v1/raw-public-url`
  - DB table `raw_shares`: stores per-share enabled state and optional
    custom CSP override per share.
  - `ShareDeletedListener`: auto-purges DB entry on share deletion.
  - `ShareUpdatedListener`: handles token rotation and share updates.
  - `FilesLoadAdditionalScriptsListener`: injects sidebar JS bundle into
    the Files app.
- **DB-based share authorization** (additive to config allowlist):
  - Config (`allowed_raw_tokens`, `allowed_raw_token_wildcards`) retains highest priority.
  - UI toggle creates a DB row that additively allows the share.
- **Canonical URL redirect**: when `files_sharing_raw` is in `rootUrlApps`,
  requests to `/apps/files_sharing_raw/{token}/...` are 307-redirected to
  canonical `/raw/{token}/...`
- **`PublicUrlBuilder`** service + `PublicUrlController`
  (`/api/v1/raw-public-url`) for generating canonical raw URLs.
- **Per-share DB CSP override**: `CspManager` reads a custom CSP string from
  the DB for raw-enabled shares
  (priority: config token > DB CSP > path/extension/mimetype rules).
- **CSP preset selector** in the Files sidebar: choose from predefined CSP
  templates (Server default, Sandbox, Images only, Documents, Audio/Video)
  or enter a custom policy.
- **`raw_only` flag per share**: mark a share as raw-only to block the standard
  Nextcloud `/s/{token}` share page; only the `/raw/{token}` URL remains active.
  `ShareRawOnlyMiddleware` enforces this globally.
- **CSP editor group restriction**: the **Edit CSP** option in the sidebar
  three-dot menu is only visible to members of a configurable group
  (default: `admin`). Users outside the group cannot change a share's CSP via
  the API - existing values are silently preserved. Configure via:

  ```sh
  occ config:app:set files_sharing_raw csp_editor_group --value="raw_csp_allowed"
  ```

- `patch-route-parser.sh`: idempotent helper script to add `files_sharing_raw`
  to the `rootUrlApps` constant in Nextcloud core `RouteParser.php`.
- **`IBootstrap`** interface implemented; event listeners registered via
  `register()` (modern Nextcloud pattern).
- **SPDX copyright/license headers** added to all source files.

### Fixed

- Canonical URL redirect uses 307 (Temporary Redirect) instead of 301
  (Permanent Redirect) to prevent permanent browser caching.

### Changed

- Requirement bump: PHP min-version 8.0 → 8.1, Nextcloud min-version 26 → 32.
- `CspManager`: all URL forms (`/raw/...`, `/rss/...`) normalized to
  `/apps/files_sharing_raw/...` before CSP matching rules are applied.
- `PubPageController`: share type now validated (must be `SHARE_TYPE_LINK`);
  non-directory shares accessed with a sub-path return plain 404 instead of
  throwing an exception; dead wrapper methods removed.
- Readme restructured into feature-oriented chapters.

## [0.4.1]

### Added

- Root aliases: /raw/{token}, /raw/{token}/{path}, and /rss shortcuts (requires rootUrlApps allowlist).
- Optional webserver offload helpers (Apache X-Sendfile / Nginx X-Accel-Redirect).
- Offload debug header support.

### Changed

- Raw responses stream file bodies where possible to reduce memory usage.
- Conditional requests optimized (avoid content reads for 304/HEAD).

### Fixed

- MIME detection avoids forcing content reads when not needed.

## [0.4.0]

### Added

- README overhaul:
  - Added “Design goals”, “Table of contents”, “Quickstart”, and a structured “HTTP behavior & performance” section.
  - Added explicit documentation for:
    - Cookie-free responses (best effort)
    - Directory handling via `index.html`
    - HEAD support
    - Plain text 404 behavior for public endpoints (invalid/disallowed token, missing share/path)
  - Added reference links for CSP directive docs (MDN) and expanded CSP docs structure (matching priority, policy formats, allowed directives list, testing section).
  - Recommended keeping raw-specific config in a dedicated `config/raw.config.php` (loaded from `config/` alongside config.php).
- Public controller behavior:
  - Introduced a minimal plaintext `404 Not found` response helper for public routes (`plainNotFound()`), removing cookies and disabling caching.

### Changed

- Public share failure mode:
  - Public endpoints now return a minimal `text/plain` 404 (“Not found”) instead of Nextcloud error pages / framework NotFoundResponse.
  - `getShareByToken()` failures are caught and mapped to plaintext 404 to keep responses quiet and lightweight.
- MIME detection behavior:
  - `RawResponse::getMimeType()` now also sniffs content when Nextcloud reports `application/octet-stream` (not only when filename has no extension).
  - `getMimeType()` accepts the already-loaded `$content` buffer to avoid a second `getContent()` read.
- CSP manager defaults and normalization:
  - Updated the hard-coded fallback CSP string ordering (same semantics, re-ordered directives).
  - Tightened/updated the allowlisted directives list (removed deprecated/less-used entries like `prefetch-src`, `block-all-mixed-content`).
  - CSP canonical directive ordering now prefers `child-src` earlier (after style/script) when present.

### Fixed

- Avoids double-reading file contents for MIME sniffing:
  - By passing `$content` into `getMimeType()`, the code can sniff from the existing buffer instead of calling `$fileNode->getContent()` again.
- Public 404 responses are now explicitly non-cacheable and cookie-free:
  - Sends `Cache-Control: no-store, max-age=0`
  - Removes `Set-Cookie` and closes active session (best effort)
  - Sends deterministic `Content-Length: 9` + body “Not found”

### Notes

- This release is heavily documentation-focused (large README rewrite) plus a behavioral change for public errors (plaintext 404) and small performance improvements around MIME sniffing.

## [0.3.1]

### Added

- `appinfo/info.xml`: Explicitly documents that CSP is configurable via `raw_csp` (per token/path/extension/mimetype, with hard-coded fallback).
- App dependency requirements updated:
  - Nextcloud min-version set to 26
  - PHP min-version set to 8.0

### Changed

- Private controller storage access wiring:
  - Switched private file resolution from `IServerContainer->getUserFolder()` to `IRootFolder->getUserFolder()`
  - DI wiring in `Application.php` updated accordingly (inject `IRootFolder` + `IUserSession`)
- CSP service wiring simplified:
  - `CspManager` no longer depends on `ILogger` (constructed with `IConfig` only)
- Public route handler signature corrected:
  - `getByTokenWithoutS()` now correctly takes only `$token` (no unused `$path` argument)
- Response headers improved:
  - `Content-Length` prefers node size (`getSize()`) when available, falling back to `strlen($content)`

### Fixed

- CSP token parsing no longer mis-detects private URLs as tokens:
  - `CspManager` now explicitly detects `/apps/raw/u/{userId}/...` as private
  - Token extraction is skipped for private URLs (prevents accidental token-based CSP matching)
  - Relative path computation for CSP matching correctly strips `/apps/raw/u/{userId}` for private URLs
- Minor README text fix:
  - “resource exits” → “resource exists” (If-None-Match wildcard description)
- Minor code hygiene:
  - `\Exception` fully-qualified where thrown (avoids missing import / ambiguity)

### Documentation

- README formatting polish

## [0.3.0]

### Added

- Configurable Content-Security-Policy support via Nextcloud system config key `raw_csp`, with selector-based matching:
  - `token` (public share token, exact match)
  - `path_prefix` (absolute and relative prefixes; longest match wins)
  - `path_contains` (substring match, checked against both full request path and the path after `/apps/raw`)
  - `extension` (file extension)
  - `mimetype` (MIME type)
  - fallback to a strict hard-coded CSP if nothing matches
- Conditional request / cache validation support:
  - `ETag` + `If-None-Match` (supports `*`, multiple values, weak ETags)
  - `Last-Modified` + `If-Modified-Since` (HTTP-date, plus optional unix timestamp convenience)
- Cookie-minimizing responses (best-effort): remove queued `Set-Cookie` headers and close session early where applicable.
- Centralized DI wiring via `lib/AppInfo/Application.php`:
  - registers `CspManager` as a shared service (IConfig-backed)
  - injects dependencies into controllers instead of manual/implicit wiring

### Changed

- Controllers migrated from AppFramework docblock annotations to PHP attributes (`#[PublicPage]`, `#[NoCSRFRequired]`, `#[NoAdminRequired]`).
- Private access controller no longer receives a userId via constructor; it derives the logged-in user from `IUserSession`.
- Raw response handling now delegates CSP selection to `CspManager` (instead of a fixed hard-coded CSP only).

### Fixed

- More robust raw response behavior for caching/conditional requests:
  - consistent 304 handling with validators
  - HEAD requests supported (headers-only)
- MIME type detection behavior retained but documented and integrated with the new response flow.

### Documentation

- README substantially expanded/reworked:
  - detailed `raw_csp` configuration section (formats, matching priority, examples, testing)
  - added documentation for ETag / Last-Modified conditional requests and cookie behavior
- `appinfo/info.xml` description extended with a short “Caching and conditional requests” section and CSP link placement cleanup.

## [0.2.0]

### Added

- Token allowlist for public raw access via Nextcloud system config:
  - `allowed_raw_tokens` (exact matches)
  - `allowed_raw_token_wildcards` (simple `*` patterns)
- Additional public routes without `/s/` for convenience:
  - `/apps/raw/{token}`
  - `/apps/raw/{token}/{path}`
  (in addition to the existing `/apps/raw/s/...` routes)

### Changed

- Public endpoints now deny non-allowlisted tokens by returning a Not Found response.
- MIME type detection now uses content sniffing when the filename has no extension (via finfo(FILEINFO_MIME_TYPE)), instead of relying only on Nextcloud’s reported MIME type.

### Documentation

- README gained a detailed section explaining the allowlist / wildcard mechanism and includes example config.
- README clarifies which URL forms work (and that private /u/... cannot omit /u/).
- Added reference to the optional “human-readable share tokens” helper app (`cfg_share_links`).

## [0.1.1]

### Added

- Directory handling: when a shared path points to a folder, raw now tries to serve index.html from that folder (and otherwise returns a plain 404).

### Changed

- Project metadata moved to GitHub (repository + issue tracker) and the maintainer/author was added to `appinfo/info.xml`
- Nextcloud dependency constraint was relaxed by removing the explicit `max-version` pin (keeps `min-version`).

### Fixed

- `Content-Type` header interpolation was corrected to use proper PHP variable expansion (`{$mimetype}`), avoiding potential header formatting issues.

### Documentation

- Installation instructions were clarified with an explicit git clone example and a short “enable in Apps” step.

## [0.1.0]

### Added

- Initial release (forked from `gerben/nextcloud-raw` on Codeberg).
