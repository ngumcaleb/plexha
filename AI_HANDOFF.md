# Plexha Web: AI Agent Handoff

Reviewed 2026-12-24. This document describes the current code in `plexer-web`; inspect the referenced files before changing behavior because this handoff can drift.

## Start here

This is the Laravel web/API backend and public site for Plexha (legacy application/config key spelling remains `plexa`), a Buea, Cameroon discovery marketplace. The product connects students to local business discounts, opportunities (jobs, internships, scholarships, training) and events. Businesses submit listings; admins verify businesses and review listings before they become public. The mobile app lives in the sibling `plexer-app` project; API contracts here are therefore likely consumed outside this repo.

For production environment variables, release steps, persistent storage, queue workers, and scheduler setup, use [`DEPLOYMENT.md`](DEPLOYMENT.md). The regular database seeder is for baseline roles/categories/templates; demo seeders are local-only.

Current active surfaces:

- Public Blade website: `/`, `/explore`, `/b/{business:slug}`, `/listings/{listing:slug}`.
- Admin Blade portal: `/admin/*`, protected by web auth, active-user check, `admin` enum role, then Spatie permissions.
- Student discovery app experience: `/student/*`, with signup/sign-in, first-run onboarding, a listings-first Home, filtered Discover, Saved, Profile/preferences, and notifications from the app header. Mobile layouts use a bottom Home/Discover/Saved/Profile navigation bar. Public listing detail pages keep the same app shell when viewed by a signed-in student.
- Business Blade portal: `/business/*`, with signup/sign-in, overview, profile, notifications and full listing lifecycle screens. On phones it follows a commerce-style app pattern: white compact header, dark business-status feature card, image-led listing cards, lime primary actions, rounded form surfaces, and a fixed Overview/Listings/Create/Profile bottom bar. Successful portal login goes directly to that portal's dashboard; logged-in business owners also get a Business portal link on public pages. Authenticated student/business portal responses are marked `no-store` to reduce stale portal pages reappearing through browser history after sign-out.
- JSON API: `/api/v1/*` (prefix configured in `bootstrap/app.php`), primarily Sanctum personal access tokens; stateful SPA middleware is also enabled.
- Student/business routes are registered in `routes/web.php` and use web session auth plus `active` and role middleware. Student screens use `components.layout.student-app` for the consumer app shell; business management screens use `components.layout.portal`. Their controllers live in `app/Http/Controllers/{Student,Business,Portal}` and views in `resources/views/portal`.

## Stack and local conventions

- Laravel 11, PHP `^8.2`, Sanctum 4, Spatie Laravel Permission 6. API resources define response shape; Form Requests validate API writes; Policies enforce ownership and listing transitions; Services coordinate transactional domain changes.
- Frontend is mostly server-rendered Blade with static CSS at `public/css/plexa.css`. `resources/css/app.css`, `resources/js/app.js`, and Vite exist but the current layouts link the static CSS directly; `resources/js/app.js` only imports bootstrap. `package.json` scripts are `npm run dev` and `npm run build`.
- Standard backend code is under `app/`; web/API route tables are `routes/web.php` and `routes/api.php`; domain configuration is `config/plexa.php`.
- Do not edit `vendor/`. `README.md` is still the stock Laravel README and is not product documentation.
- Main tests are PHPUnit feature tests under `tests/Feature/{Api,Admin}` using `RefreshDatabase` and `WithPlexaData`. They cover registration/access, discovery/engagement, business listing lifecycle, and admin moderation/permissions. Tests were inspected but not run during this handoff.

## Architecture and request flow

### Public discovery

`PublicController` renders Blade pages from `Listing::publicActive()` and `Business::verified()`. Public discovery, explore, business profiles, and listing details share a responsive social/discovery shell in `components/layout/app`: on desktop, `public-three-column` gives a left navigation/profile rail, central feed/content, and right context/filter rail; on phones the side rails collapse into a compact app-like feed with fixed bottom navigation. The home page includes Buea context, search, type/category shortcuts, approved offer/opportunity/event cards, verified local businesses, and review/trust messaging. Explore puts filters in the right rail; business and listing details place business/listing context there. When no public listings exist, it shows an empty state and never exposes pending demo listings. `DiscoveryController` mirrors listing search/filter/pagination for the API. Both listing detail endpoints only return active public listings. `ListingResource` and `BusinessResource` are the API contract; check those before adding/renaming fields. Public listing cards use `resources/views/components/listing/card.blade.php`; the discovery feed uses `resources/views/components/discovery/listing-card.blade.php`.

`Listing::scopePublicActive()` is the canonical publication filter: listing status must be `approved`, the owning business must be `verified`, its owner must have status `active`, and each applicable `end_date`, `deadline`, and `event_date` must not be in the past. Keep this rule consistent in new discovery queries. Category filtering accepts slug or id. Discovery supports `q`, `type`, `category`, `featured`, `sort`, and `per_page`; public web explore omits `featured` and `per_page` controls.

### Authentication and roles

`User` has two parallel authorization concepts:

1. `role` enum (`student`, `business`, `admin`) gates broad API access through `EnsureRole`.
2. Spatie roles/permissions gate admin capabilities (`Super Admin`, `Content Moderator`). Admin login requires both enum role `admin` and one of those Spatie roles. Seed definitions are in `RolesAndPermissionsSeeder`.

API registration accepts student/business only. `RegistrationService` creates a student profile or a pending business, creates a notification for a new business, and sends email verification. `AuthController` returns a Sanctum token. Authenticated routes generally include `auth:sanctum` and `active`; role-prefixed routes then apply student/business checks. Email verification is sent, but the main authenticated API group does not require the `verified` middleware. The web student and business portals share `/login`; after valid credentials the portal auth controller sends the user to the dashboard selected from the account role. `/student/login` and `/business/login` remain compatibility redirects to that shared screen. Admin sign-in remains separate at `/admin/login`.

### Student app onboarding and personalization

Student web accounts are sent through `/student/onboarding` the first time they enter the student portal. `EnsureStudentOnboardingComplete` is attached to the authenticated portal route group and bypasses only the onboarding GET/POST routes; completion is stored in `student_profiles.preferences.onboarding_completed`. The onboarding wizard collects optional institution/course/year, up to eight active category slugs as interests, and three notification preferences. “Skip for now” marks onboarding complete with blank study details and no interests. `StudentProfileService::completeOnboarding()` owns persistence. The student Home uses selected interests to populate its “Picked for you” list; an empty selection simply omits that section. Profile preferences can be edited later through the student profile form and `UpdateProfileRequest`.

The wizard is rendered at `resources/views/portal/student/onboarding.blade.php`; it progressively reveals four screens with inline JS and still displays the sections if JS is unavailable. Its visual styles live in `public/css/plexa.css`. The mobile app API registration path is not gated by this web middleware; this onboarding flow currently belongs to the web student portal.

### Business and listing lifecycle

Business owners are one-to-one with businesses. New businesses start `pending`; public visibility requires verification and an active owner. Admin business decisions go through `ModerationService::setBusinessStatus()` and create `ReviewAction` audit entries plus owner notifications.

Listings are owned by a business, have a category and enum `type` (`offer`, `opportunity`, `event`) and enum `status` (`draft`, `pending_review`, `approved`, `rejected`, `paused`, `expired`, `archived`). Offer-specific fields live in `offer_details`; opportunity-specific application/eligibility fields live in `opportunity_details`; events use base listing fields. Opportunity subtypes (`job`, `internship`, `scholarship`, `training`, `mentorship`, `volunteer`, `competition`, `grant`, `other`) are represented by `OpportunityType`, while discount benefits include percentage, fixed amount, buy-one-get-one, free item and descriptive offer. Detail records are one-to-one. `ListingService` owns create/update/submit/pause transitions and synchronizes the type-specific details.

Businesses choose an opportunity subtype and application method in the listing form. `ApplicationMethod::Plexha` enables native applications; external link, email, contact and in-person methods continue to direct students according to the business selection. Native applications are submitted through `OpportunityApplicationService`, stored in `opportunity_applications` with a unique listing/student pair, and trigger a business notification. Job/internship applications request experience and an optional CV/portfolio URL; scholarship/grant applications request school and programme; training/mentorship/volunteer applications request availability. Businesses view submissions from the listing detail page at `/business/listings/{id}/applications`. The matching Sanctum endpoint for the mobile app is `POST /api/v1/listings/{slug}/applications`; listing API resources expose `opportunity_type`, `application_method`, and `accepts_applications_in_plexha`.

Business API flow: create draft or submit immediately; submit draft/rejected listing for review; owner can update non-archived/non-expired listing, pause approved listing, or request changes for rejected/paused listing. Editing an approved listing's material fields normally sets it back to `pending_review`, clears feature placement, and records a review action. This is controlled by platform setting `listings.require_rereview_on_edit` with config fallback. Admin decisions map approve/reject/request correction/pause/archive into statuses through `ModerationService::reviewListing()`. Approval is rejected if business is unverified/inactive or the listing has expired. `ListingPolicy` plus scoping listings through the authenticated user's business prevent cross-owner writes.

`ReviewAction` is a polymorphic audit log for listing, business, and report operations. When adding state transitions, preserve audit history and notifications in the service layer rather than duplicating controller logic.

### Admin

`routes/web.php` applies `auth`, `active`, and `role:admin` to admin pages, with route-specific Spatie `permission:*` middleware. Admin CRUD/review controllers live under `app/Http/Controllers/Admin`; corresponding screens are `resources/views/admin`. Permission-aware sidebar counters are composed in `AppServiceProvider` for `components.layout.admin`.

`ModerationService` also handles featured placement and expiration. Feature capacity comes from platform settings/config; feature toggle lasts 30 days and only allows currently active approved listings. Reports are polymorphic and can be anonymous on the public web form; API reports require an authenticated user.

### Notifications, settings, uploads

`NotificationService` loads active templates from `notification_templates`, interpolates `{key}` placeholders, persists user notifications, then invokes `FcmSender`. FCM is opt-in via `PLEXA` config and uses a legacy FCM HTTP endpoint/server-key configuration; do not assume modern FCM HTTP v1 support. Student notification preferences are JSON in `student_profiles.preferences`.

`Settings::get()` reads `platform_settings` with a config fallback and catches DB errors (useful before migrations); admin settings are defined in `Admin\SettingsController`. `PlatformSetting` stores JSON values.

`MediaUploader` stores validated images on Laravel's `public` disk and returns paths; public URLs are built with `asset('storage/'.$path)`. Listing validation limits media to four JPG/JPEG (including `.jfif`)/PNG/WEBP images, 4096 KB each; profile, business logo/cover, and listing upload pickers accept JFIF too. Extension and size allowlists are configured in `config/plexa.php`.

## Data model map

- `users`: identity, password, email verification, enum role/status, soft deletes; has student profile, business, tokens, notifications, saves.
- `student_profiles`: institution/course/year, image path, JSON preferences.
- `categories`: active/sortable soft-deletable taxonomy used by businesses and listings.
- `businesses`: unique owner, category, contact/social/location/media, verification state, soft deletes.
- `listings`: business/category, type/status/content/media/date fields, approval/rejection and featured metadata, soft deletes.
- `offer_details` / `opportunity_details`: type-specific one-to-one listing data.
- `opportunity_applications`: student submissions to opportunities that use Plexha application; one application per student per listing, with contact, motivation, subtype-specific answers and optional CV/portfolio URL.
- `saved_listings`: student-listing unique pair.
- `notifications`, `device_tokens`, `notification_templates`: in-app/push notifications.
- `review_actions`: polymorphic state/audit trail.
- `reports`: polymorphic listing/business reports, reporter/moderator and decision.
- `platform_settings`: key/value JSON runtime overrides.
- Laravel/Sanctum/Spatie infrastructure: users, sessions/cache/jobs, personal access tokens, roles/permissions.

Migrations are the source of truth for exact constraints. Current migrations are timestamped 2026-12-24 plus Laravel/Spatie base migrations.

## Important observed caveats / likely defects

These are observations from the checked-in code; verify each against current call sites before changing it:

1. **Listing expiration is not visibly scheduled.** `app/Console/Commands/ExpireListings.php` defines `plexa:expire-listings`, but `routes/console.php` only imports the class, and `bootstrap/app.php` has no `withSchedule()` registration. Expired records are filtered from public queries even before the status changes, but the status transition/audit/notification needs the command to be run or scheduled externally.
2. **Feature-toggle UI check should be reviewed.** Admin controller computes `$featured` as `! $listing->featured_at`, while an expired feature may retain a non-null `featured_at`; `scopeFeatured()` correctly treats an expired `featured_until` as unfeatured. Consider using the scope/feature expiry when toggling.
3. **Some settings/permissions look ahead of implementation.** Seeder grants `manage notification templates`, but routes/views do not expose template management. `business.verification_required` and `business.allow_unverified_publish` are configurable, but observed listing approval still requires a verified business unconditionally. Check call sites before assuming these toggles change behavior.
4. **No verification gate in normal API auth group.** Email verification links and resend exist, but the API routes use `active`, not `verified`. This may be intentional for current mobile UX.
5. **Static assets / setup docs need care.** Public/admin/portal layouts load `public/css/plexa.css` directly. Do not assume changes to `resources/css/app.css` affect current pages. README does not document project setup or test credentials; seeders and `.env` are the relevant sources.

## Useful files by task

| Task | Start with |
|---|---|
| API endpoint/contract | `routes/api.php`, `app/Http/Controllers/Api/V1`, `app/Http/Requests/Api`, `app/Http/Resources/Api`, feature tests |
| Listing behavior | `ListingService`, `ModerationService`, `Listing`, `ListingPolicy`, `ListingRules`, listing migrations |
| Opportunity applications | `OpportunityApplicationService`, `OpportunityApplication`, `OpportunityApplicationController`, `StoreOpportunityApplicationRequest`, `OpportunityType`, application migration, public listing form, business listing applications view |
| Business profile | `BusinessProfileService`, `BusinessProfileController`, `UpdateBusinessProfileRequest`, `BusinessPolicy` |
| Admin moderation/UI | `routes/web.php`, `app/Http/Controllers/Admin`, `ModerationService`, `resources/views/admin`, `components/layout/admin.blade.php` |
| Public site/UI | `PublicController`, `resources/views/public`, `resources/views/components`, `public/css/plexa.css` |
| Student discovery UI | `Student/PortalController`, `resources/views/portal/student`, `components/layout/student-app.blade.php`, `public/css/plexa.css` |
| Business management UI | `Business/PortalController`, `Business/ListingController`, `resources/views/portal/business`, `components/layout/portal.blade.php` |
| Auth/permissions | `AuthController`, `RegistrationService`, `User`, middleware, `RolesAndPermissionsSeeder`, auth feature tests |
| Schema/seed content | `database/migrations`, `database/seeders`, `tests/Concerns/WithPlexaData.php` |

## Working notes for the next agent

- Begin in `plexer-web` (not the sibling mobile app) and read this handoff plus the exact route/controller/request/resource/service path related to the task.
- Preserve API response formats and public visibility rules; mobile clients may depend on them.
- Prefer adding behavior to the existing service/policy/request/resource boundaries. Keep controller methods thin and use database transactions for multi-record transitions.
- Portal registration reuses the API `RegisterRequest` and `RegistrationService`; `PortalAuthController` forces the role from the portal URL, so keep both portal registrations consistent with API account creation.
- Business profile and listing forms submit multipart requests; preserve the validated Form Request contracts and test role ownership/state transitions when changing those paths.
- Seed data is demo content, not production state. `DatabaseSeeder` calls the role/category/template/demo seeders; demo admin creation requires `PLEXA_ADMIN_EMAIL` and `PLEXA_ADMIN_PASSWORD`. Local `DemoSeeder` includes verified Old Town Prints (`prints@plexa.local`, password `password`) with job, internship and training listings plus a student print discount in `pending_review`. Admins must approve these listings before students can see or apply; the business applicant inbox fills after students submit applications. To reset this fixture after testing, run `php artisan db:seed --class=PrepareOldTownPrintsForReviewSeeder` (local environment only); it returns the four listings to review and removes fixture applicants.
- Do not infer environment readiness from tracked source. `.env`, database driver, storage symlink and mail/FCM credentials are deployment-specific.
- No tests or builds have been run during portal implementation.
