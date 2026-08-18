# API Reference — Legacy Elderly Homes Foundation Uganda Limited

Reference for the public and admin REST API served by the Laravel backend.
All endpoints live under `/api` and version 1 under `/api/v1`. See
[schema.md](schema.md) for the underlying database.

## Conventions

- **Base URL:** `https://api.example.org/api/v1`
- **Format:** JSON only. Requests with a JSON body must send `Content-Type: application/json`.
- **Auth:** Sanctum bearer tokens — `Authorization: Bearer <token>`. Tokens are
  issued by `POST /auth/login` and `POST /auth/register`. Admin routes also
  require the appropriate RBAC permission (policies or the `permission:` middleware).
- **Resource envelope:** single items are wrapped in `data`; paginated
  collections use the standard Laravel shape `{ data, links, meta }`.
- **Status codes:** `200` OK, `201` Created, `204`/`200` after delete,
  `400` Bad Request, `401` Unauthenticated, `403` Forbidden, `404` Not Found,
  `422` Unprocessable Entity (validation errors), `429` Too Many Requests.
- **Validation errors:** `{ "message": "...", "errors": { "field": ["..."] } }`.
- **Pagination:** collection endpoints accept `per_page` (defaults are noted per
  endpoint) and return `meta.total`, `meta.current_page`, `meta.last_page`, etc.
- **CSV exports:** admin export endpoints stream a `text/csv` download.

## Table of Contents

1. [Health & system](#1-health--system)
2. [Public read](#2-public-read)
3. [Public write](#3-public-write)
4. [Authentication](#4-authentication)
5. [Portal "Me"](#5-portal-me)
6. [Admin](#6-admin)
   - [Dashboard](#61-dashboard)
   - [Users](#62-users)
   - [Programs](#63-programs)
   - [Services](#64-services)
   - [News](#65-news)
   - [Events](#66-events)
   - [Pages](#67-pages)
   - [Categories](#68-categories)
   - [Menus](#69-menus)
   - [Testimonials](#610-testimonials)
   - [Partners](#611-partners)
   - [Team members](#612-team-members)
   - [Gallery](#613-gallery)
   - [Volunteers](#614-volunteers)
   - [Donations](#615-donations)
   - [Contacts](#616-contacts)
   - [Newsletter](#617-newsletter)
   - [Settings](#618-settings)
   - [Media uploads](#619-media-uploads)

---

## 1. Health & system

### `GET /up`

Liveness probe. Unauthenticated.

```json
{
  "status": "ok",
  "service": "Legacy Elderly Homes Foundation",
  "version": "1.0.0",
  "timestamp": "2026-07-31T09:00:00+00:00"
}
```

---

## 2. Public read

### `GET /home`

Aggregated payload for the homepage. Unauthenticated. Returns a flat object,
not a `data` envelope.

| Field | Contents |
|---|---|
| `programs` | up to 3 active programs, featured first (collection envelope) |
| `news` | up to 3 published news items |
| `events` | up to 3 upcoming active events |
| `testimonials` | up to 6 active testimonials, featured first |
| `partners` | up to 12 active partners |
| `services` | all active services |
| `settings` | all public settings (collection envelope) |

### `GET /settings`

Public settings only (`is_public = true`). Returns:

```json
{
  "settings": { "data": [ { "key": "organization.name", "group": "organization", ... } ] },
  "grouped": { "organization": { "organization.name": "Legacy Elderly Homes" } }
}
```

Values are cast to their configured `type` (string / integer / boolean / json).
Private settings are never exposed to guests.

### `GET /pages/{slug}`

Public published page by slug. `404` if unpublished or missing.

### `GET /menus`

All active menus with their active items, keyed by location.

### `GET /menus/{location}`

Single active menu by location (`header`, `footer`, `footer_links`).

### `GET /programs`

Active programs. Query params: `per_page` (default 12). Ordered by
`is_featured` desc, then `sort_order`.

### `GET /programs/{slug}`

Active program by slug.

### `GET /services` · `GET /services/{slug}`

Active services; paginated list (`per_page`, default 12), single by slug.

### `GET /news`

Published news. Query params: `per_page` (default 9), `category` (category slug).
Ordered by `published_at` desc.

### `GET /news/{slug}`

Published article by slug (includes `author` and `category`).

### `GET /news/categories`

Active news categories.

### `GET /events`

Upcoming active events. Query params: `per_page` (default 10).

### `GET /events/{slug}`

Active event by slug.

### `GET /gallery/albums`

Public gallery albums.

### `GET /gallery/albums/{slug}`

Public album by slug, including its media items.

---

## 3. Public write

### `POST /contact`

Store a contact message. Creates a `new` contact and notifies staff with the
`communications.manage` permission. Returns `201` with the created contact.

| Field | Type | Required |
|---|---|---|
| `name` | string | yes |
| `email` | email | yes |
| `phone` | string | no |
| `subject` | string | yes |
| `message` | string | yes |

### `POST /newsletter/subscribe`

Double opt-in subscription. Returns `201` with the subscriber (status
`subscribed`, a confirmation `token`, and `subscribed_at`).

| Field | Type | Required |
|---|---|---|
| `email` | email | yes |
| `name` | string | no |

### `POST /newsletter/confirm`

Confirm opt-in with the emailed token. Returns `200` with the subscriber, or
`404` for an unknown token.

| Field | Type | Required |
|---|---|---|
| `token` | string | yes |

### `POST /newsletter/unsubscribe`

Unsubscribe with the token. Returns `200` and a message, or `404` for an
unknown token.

| Field | Type | Required |
|---|---|---|
| `token` | string | yes |

### `POST /volunteer-applications`

Submit a volunteer application. Optional auth: when authenticated, the
applicant's account is linked. Returns `201` with the application (status
`new`).

| Field | Type | Required |
|---|---|---|
| `first_name`, `last_name` | string | yes |
| `email` | email | yes |
| `phone`, `country`, `occupation` | string | no |
| `date_of_birth` | date | no (must be 18+) |
| `skills`, `interests`, `availability` | array | no |
| `why_volunteer` | string | no |
| `emergency_contact_name`, `emergency_contact_phone` | string | no |

### `POST /donations`

Initiate a donation. Creates a `pending` donation and asks the gateway for a
payment intent.

| Field | Type | Required | Notes |
|---|---|---|---|
| `amount` | numeric | yes | minimum `1000` |
| `payment_method` | enum | yes | `mtn_momo`, `airtel_money`, `card`, `bank_transfer`, `cash` |
| `currency` | string(3) | no | default `UGX` |
| `payment_gateway` | string | no | `flutterwave`, `pesapal`, `manual`; auto-resolved when omitted (`cash`/`bank_transfer` → `manual`, else `flutterwave`) |
| `frequency` | enum | no | `one_time`, `monthly`, `quarterly`, `annual` |
| `is_recurring` | boolean | no | |
| `impact_program_id` | int | no | must reference an active program |
| `first_name`, `last_name` | string | no | defaults to the logged-in donor |
| `email`, `phone`, `country` | string | no | country is `2` chars |
| `is_anonymous` | boolean | no | |
| `dedication` | string | no | max 500 |

Response `data` includes `transaction_reference`, `status` (`pending`),
`payment_gateway`, `payment_method`, and `payment_intent` — an object shaped
`{ kind, data, reference }` where `kind` is `manual`, `payload`, or `redirect`.

### `POST /donations/verify`

Verify settlement for a manual donation. Public.

| Field | Type | Required |
|---|---|---|
| `transaction_reference` | string | yes |

Returns the donation. Manual donations are marked `failed` here — an admin
completes them with a receipt in the CMS. `404` for an unknown reference.

### `POST /event-registrations`

Register for a public event. Returns `201` with the registration (status
`pending`).

| Field | Type | Required |
|---|---|---|
| `event_id` | int | yes |
| `name`, `email` | string | yes |
| `phone`, `organization` | string | no |
| `notes`, `dietary_requirements` | string | no |

---

## 4. Authentication

### `POST /auth/register`

Create a public portal account. Returns `201` with `user` and a Sanctum `token`.

| Field | Type | Required |
|---|---|---|
| `name` | string | yes |
| `email` | email | yes |
| `password` | string | yes |
| `phone`, `country` | string | no |
| `locale` | string | no (default `en`) |

### `POST /auth/login`

Returns `200` with `user` and a Sanctum `token`. Throttled to 5 attempts per
minute.

| Field | Type | Required |
|---|---|---|
| `email` | email | yes |
| `password` | string | yes |

Deactivated accounts are rejected with `422`.

### `POST /auth/logout`

Revokes the current token. Auth required. Returns `200` and a message.

---

## 5. Portal "Me"

All require `auth:sanctum`.

| Method | Endpoint | Description |
|---|---|---|
| GET | `/me` | Authenticated profile |
| PATCH | `/me` | Update profile (name, phone, country, locale, password) |
| GET | `/me/donations` | The user's donations, with `impact_program` (`per_page`, default 10) |
| GET | `/me/applications` | The user's volunteer applications (`per_page`, default 10) |
| GET | `/donations/{donation}` | Donation detail; owner or staff with `donations.view` |

---

## 6. Admin

All admin routes require `auth:sanctum` **and** the relevant RBAC permission.
Content routes resolve to controllers that authorize through policies; requests
without permission return `403`. Content entities support soft deletes.

### 6.1 Dashboard

`GET /admin/dashboard` — requires `reports.view`. Returns:
`stats.totals`, `stats.donation_series`, `contact_series`, and `recent`
(shape asserted by `AdminAccessTest`).

### 6.2 Users

Standard resource under `GET/POST /admin/users`, `GET/PUT/DELETE /admin/users/{user}`
(no `create`/`edit`). `POST`/`PUT` accept `roles[]` as role ids and sync the
user's roles. Roles: `super_admin`, `admin`, `content_manager`,
`volunteer_manager`, `donation_manager`, `communications_manager`.

### 6.3 Programs

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/programs` | list — `per_page` (default 20), `search`, `status` |
| POST | `/admin/programs` | create — `title`, `slug` (auto from title), `excerpt`, `description`, `objectives[]`, `activities[]`, `is_active`, `is_featured`, `sort_order`, SEO |
| GET/PUT/DELETE | `/admin/programs/{program}` | show / update / destroy |
| POST | `/admin/programs/{program}/media/cover` | upload cover (multipart `file`) |
| POST | `/admin/programs/{program}/media/brochure` | upload brochure |
| POST | `/admin/programs/{program}/media/gallery` | upload gallery image |

### 6.4 Services

CRUD under `/admin/services` (list params `per_page`, `search`, `status`).
Fields: `title`, `slug`, `icon_key`, `summary`, `description`, `is_active`,
`sort_order`, SEO.

### 6.5 News

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/news` | list — `per_page`, `search`, `status`, `category` |
| POST | `/admin/news` | create — `title`, `slug`, `category_id`, `excerpt`, `body`, `tags[]`, `is_published`, `published_at`, SEO; author is the authenticated user |
| GET/PUT/DELETE | `/admin/news/{news}` | show / update / destroy |
| POST | `/admin/news/{news}/media/cover` | upload cover |
| POST | `/admin/news/{news}/media/gallery` | upload gallery image |

### 6.6 Events

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/events` | list — `per_page`, `search`, `status` |
| POST | `/admin/events` | create — `title`, `slug`, `description`, `venue`, `address`, `start_date`, `end_date`, `start_time`, `end_time`, `capacity`, `registration_deadline`, `is_featured`, `is_active` |
| GET/PUT/DELETE | `/admin/events/{event}` | show / update / destroy |
| POST | `/admin/events/{event}/media/cover` | upload cover |
| GET | `/admin/events/{event}/registrations` | event registrations (`per_page`, default 20) |

### 6.7 Pages

CRUD under `/admin/pages` plus `POST /admin/pages/{page}/media/hero`. Fields:
`title`, `slug`, `excerpt`, `body`, `template`, `is_published`, `published_at`,
`sort_order`, SEO.

### 6.8 Categories

Standard resource under `/admin/categories` (no `create`/`edit`). Fields:
`name`, `slug`, `description`, `is_active`.

### 6.9 Menus

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/menus` | list |
| POST | `/admin/menus` | create — `name`, `location`, `description`, `is_active` |
| GET/PUT/DELETE | `/admin/menus/{menu}` | show / update / destroy |
| POST | `/admin/menus/items` | create item — `menu_id`, `parent_id`, `title`, `url`/`route`, `target`, `sort_order`, `is_active` |
| PUT/DELETE | `/admin/menus/items/{item}` | update / delete item |

### 6.10 Testimonials

CRUD under `/admin/testimonials` plus `POST /admin/testimonials/{testimonial}/media/photo`.
Fields: `author_name`, `role`, `organization`, `quote`, `rating` (1–5),
`is_featured`, `is_active`, `sort_order`.

### 6.11 Partners

CRUD under `/admin/partners` plus `POST /admin/partners/{partner}/media/logo`.
Fields: `name`, `website`, `description`, `is_active`, `sort_order`.

### 6.12 Team members

CRUD under `/admin/team-members` plus
`POST /admin/team-members/{team_member}/media/photo`.
Fields: `name`, `position`, `department`, `bio`, `email`, `phone`, `socials`,
`is_board_member`, `is_active`, `sort_order`.

### 6.13 Gallery

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/gallery/albums` | list |
| POST | `/admin/gallery/albums` | create album — `name`, `slug`, `description`, `is_active`, `sort_order` |
| GET/PUT/DELETE | `/admin/gallery/albums/{album}` | show / update / destroy |
| POST | `/admin/gallery/albums/{album}/media/cover` | upload album cover |
| GET | `/admin/gallery/albums/{album}/media` | album media items |
| POST | `/admin/gallery/media` | create media item — `album_id`, `title`, `description`, `type` (`image`/`video`), `is_featured`, `sort_order` |
| PUT/DELETE | `/admin/gallery/media/{gallery_media}` | update / delete media item |
| POST | `/admin/gallery/media/{gallery_media}/file` | upload the file for a media item |

### 6.14 Volunteers

| Method | Endpoint | Requires |
|---|---|---|
| GET | `/admin/volunteers/applications` | `volunteers.view` — list, `per_page`, `search`, `status` |
| GET | `/admin/volunteers/applications/{application}` | detail with applicant + reviewer |
| PUT | `/admin/volunteers/applications/{application}/review` | `volunteers.update` — `status` (`under_review`, `approved`, `rejected`, `withdrawn`), `review_notes`; approval creates a volunteer record |
| GET | `/admin/volunteers/active` | active volunteer records |
| GET | `/admin/volunteers/export` | `volunteers.export` — CSV download |

### 6.15 Donations

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/donations` | `donations.view` — list, `per_page`, `status`, `method`, `search`; eager loads `impactProgram` + `donor` |
| GET | `/admin/donations/{donation}` | detail with receipts |
| PUT | `/admin/donations/{donation}/status` | `donations.update` — `status` (`completed`, `failed`, `refunded`, `void`); completing a `manual` donation issues a `receipt_no` and a receipt row |
| GET | `/admin/donations/export` | `donations.export` — CSV download |

### 6.16 Contacts

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/contacts` | `communications.view` — list |
| GET | `/admin/contacts/{contact}` | detail |
| PUT | `/admin/contacts/{contact}` | `communications.update` — `status`, `reply_notes`; sets `replied_at` |
| GET | `/admin/contacts/export` | `communications.export` — CSV download |

### 6.17 Newsletter

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/newsletter` | `communications.view` — subscriber list |
| GET | `/admin/newsletter/export` | `communications.export` — CSV download |

### 6.18 Settings

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/settings` | all settings (requires `settings.view` for values) |
| PUT | `/admin/settings/{setting}` | update one setting (`settings.update`) |
| POST | `/admin/settings/bulk` | upsert multiple settings (`settings.update`) |

Settings use dot-notation keys grouped as `organization.*`, `site`, `social`,
`seo`, `hero`, `donation.*`, `stats`. Public read of a setting's value is gated
by `settings.view`.

### 6.19 Media uploads

`POST /admin/media` — upload a standalone hero image (multipart `file`). Media
management generally follows the pattern above: uploads return `201` with the
media item and live in the configured disk outside the web root.
