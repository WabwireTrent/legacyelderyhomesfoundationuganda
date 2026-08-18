# Database Schema — Legacy Elderly Homes Foundation Uganda Limited

Comprehensive reference for the MySQL 8 schema managed by the Laravel backend.
All tables use the `utf8mb4_unicode_ci` collation. Content tables use soft
deletes. Money is stored as `DECIMAL(14,2)` to safely handle large UGX amounts.

## Table of Contents

1. [Auth & Identity](#1-auth--identity)
2. [RBAC (Spatie Permission)](#2-rbac-spatie-permission)
3. [Content](#3-content)
4. [Media & Gallery](#4-media--gallery)
5. [Community & Impact](#5-community--impact)
6. [Volunteers](#6-volunteers)
7. [Donations & Financials](#7-donations--financials)
8. [Communications & Ops](#8-communications--ops)
9. [ERD summary](#erd-summary)

---

## 1. Auth & Identity

### `users`
Platform account. May be an admin (via RBAC) or a public portal user.

| Column             | Type                 | Notes                                  |
| ------------------ | -------------------- | -------------------------------------- |
| id                 | BIGINT UNSIGNED PK   |                                        |
| name               | VARCHAR(255)         |                                        |
| email              | VARCHAR(255) UNIQUE  |                                        |
| phone              | VARCHAR(255) NULL    | e.g. `+256772000001`                   |
| country            | CHAR(2) NULL         | ISO country code (`UG`)               |
| locale             | VARCHAR(5) default `en` |                                        |
| is_active          | BOOLEAN default true | Login blocked when false               |
| last_login_at      | TIMESTAMP NULL       |                                        |
| email_verified_at  | TIMESTAMP NULL       |                                        |
| password           | VARCHAR(255)         | Hashed (bcrypt/argon2id)               |
| remember_token     | VARCHAR(100) NULL    |                                        |
| two_factor_secret  | TEXT NULL            | Fortify 2FA                            |
| two_factor_recovery_codes | TEXT NULL     | Fortify 2FA                            |
| two_factor_confirmed_at | TIMESTAMP NULL   | Fortify 2FA                            |
| created_at/updated_at | TIMESTAMP          |                                        |
| deleted_at         | TIMESTAMP NULL       | Soft delete                            |

### `sessions`
Laravel session store (database driver in local; Redis in production).

### `personal_access_tokens`
Sanctum API tokens. Standard columns: `id, tokenable_type, tokenable_id,
name, token, abilities, last_used_at, expires_at, created_at, updated_at`.

### `passkeys`
Fortify passkey (WebAuthn) support. Standard columns.

---

## 2. RBAC (Spatie Permission)

| Table | Purpose |
|---|---|
| `roles` | `id, name, guard_name` |
| `permissions` | `id, name, guard_name` |
| `role_has_permissions` | pivot `permission_id, role_id` |
| `model_has_roles` | polymorphic pivot `role_id, model_type, model_id` |
| `model_has_permissions` | polymorphic pivot `permission_id, model_type, model_id` |

### Seeded roles (guard `web`)
`super_admin`, `admin`, `content_manager`, `volunteer_manager`,
`donation_manager`, `communications_manager`.

### Permission matrix (42 permissions, `module.action`)
| Module | Actions |
|---|---|
| `users` | view, create, update, delete |
| `programs` | view, create, update, delete |
| `services` | view, create, update, delete |
| `news` | view, create, update, delete |
| `events` | view, create, update, delete |
| `pages` | view, create, update, delete |
| `menus` | view, update |
| `media` | view, upload, delete |
| `volunteers` | view, update, export |
| `donations` | view, update, export |
| `communications` | view, update, manage |
| `reports` | view, export |
| `settings` | view, update |

---

## 3. Content

### `programs`
| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| slug | VARCHAR UNIQUE | |
| title | VARCHAR(255) | |
| excerpt | VARCHAR(255) | Card summary |
| description | LONGTEXT | Full HTML |
| objectives | JSON NULL | List of strings |
| activities | JSON NULL | List of strings |
| is_active | BOOLEAN default true | |
| is_featured | BOOLEAN default false | Homepage spotlight |
| sort_order | UNSIGNED INT default 0 | |
| meta_title / meta_description / meta_keywords | VARCHAR NULL | SEO |
| published_at | TIMESTAMP NULL | |
| deleted_at | TIMESTAMP NULL | |

Indexes: `(is_active, sort_order)`, `(is_featured)`.
Media collections: `cover` (single), `brochure` (single PDF), `gallery`.

### `services`
| Column | Type | Notes |
|---|---|---|
| slug | VARCHAR UNIQUE | |
| title | VARCHAR(255) | e.g. Healthcare Support |
| icon_key | VARCHAR default `heart` | Maps to a Lucide icon |
| summary | VARCHAR(255) | Card text |
| description | LONGTEXT | |
| is_active / sort_order / SEO fields / published_at / deleted_at | — | Same pattern as programs |

Indexes: `(is_active, sort_order)`.

### `categories`
`id, name, slug UNIQUE, description, is_active, timestamps, deleted_at`.
Taxonomy for news (and program groupings).

### `news`
| Column | Type | Notes |
|---|---|---|
| user_id | FK → users NULL ON DELETE | Author |
| category_id | FK → categories NULL ON DELETE | |
| title | VARCHAR(255) | |
| slug | VARCHAR UNIQUE | |
| excerpt | VARCHAR(255) | |
| body | LONGTEXT | |
| tags | JSON NULL | Array of strings |
| is_published | BOOLEAN default false | |
| published_at | TIMESTAMP NULL | |
| SEO fields / deleted_at | — | |

Indexes: `(is_published, published_at)`, `(category_id, is_published)`.
Media collections: `cover` (single), `gallery`.

### `events`
| Column | Type | Notes |
|---|---|---|
| slug / title | — | |
| description | LONGTEXT | |
| venue | VARCHAR(255) | |
| address | VARCHAR(255) NULL | |
| start_date / end_date | DATE / NULL | |
| start_time / end_time | TIME NULL | |
| capacity | UNSIGNED INT NULL | |
| registration_deadline | DATETIME NULL | |
| is_featured / is_active | BOOLEAN | |
| SEO fields / deleted_at | — | |

Index: `(start_date)`. Media collection: `cover` (single).

### `event_registrations`
| Column | Type | Notes |
|---|---|---|
| event_id | FK → events CASCADE | |
| name / email / phone / organization | — | phone/organization NULL |
| notes / dietary_requirements | TEXT / VARCHAR NULL | |
| status | VARCHAR default `pending` | pending, confirmed, cancelled, attended |
| attended_at | TIMESTAMP NULL | |

Unique: `(event_id, email)`. Index: `(status)`.

### `pages`
`slug UNIQUE, title, excerpt NULL, body LONGTEXT, template default 'default',
is_published, published_at NULL, sort_order, SEO fields, deleted_at`.
Index: `(is_published, published_at)`. Media collection: `hero` (single).

### `menus` / `menu_items`
- `menus`: `name, location UNIQUE` (`header`, `footer`, `footer_links`), `description NULL, is_active`.
- `menu_items`: `menu_id FK CASCADE, parent_id FK→menu_items CASCADE NULL,
  title, url NULL, route NULL, target default '_self', sort_order, is_active`.
- Index: `(menu_id, parent_id, sort_order)`.

### `settings`
| Column | Type | Notes |
|---|---|---|
| key | VARCHAR UNIQUE | e.g. `organization.phone` |
| value | JSON NULL | Typed by `type` column |
| group | VARCHAR default `general` | org / social / seo / hero / donation / stats |
| type | VARCHAR default `string` | string, integer, boolean, json |
| is_public | BOOLEAN default false | Exposed via public API |

---

## 4. Media & Gallery

### `media` (Spatie Media Library)
Standard polymorphic table: `id, model_type, model_id, uuid, collection_name,
name, file_name, mime_type, disk, conversions_disk, size, manipulations,
custom_properties, generated_conversions, responsive_images, order_column`.
Files are stored outside the web root (local `storage/app/public` in dev,
S3 in production) and served via signed/`storage:` URLs.

### `gallery_albums`
`name, slug UNIQUE, description NULL, is_active, sort_order`.
Media collection: `cover` (single).

### `gallery_media`
| Column | Type | Notes |
|---|---|---|
| album_id | FK → gallery_albums CASCADE NULL | |
| title / description | VARCHAR NULL | Caption |
| type | VARCHAR default `image` | image, video |
| is_featured | BOOLEAN default false | |
| sort_order | UNSIGNED INT default 0 | |

Index: `(album_id, sort_order)`. Media collection: `file` (single).

---

## 5. Community & Impact

### `testimonials`
`author_name, role NULL, organization NULL, quote TEXT, rating TINYINT NULL
(1–5), is_featured, is_active, sort_order, deleted_at`.
Index: `(is_active, is_featured)`. Media: `photo` (single).

### `partners`
`name, website NULL, description NULL, is_active, sort_order, deleted_at`.
Index: `(is_active, sort_order)`. Media: `logo` (single).

### `team_members`
`name, position, department NULL, bio LONGTEXT NULL, email NULL, phone NULL,
socials JSON NULL, is_board_member default false, is_active, sort_order,
deleted_at`. Index: `(is_active, is_board_member)`. Media: `photo` (single).

---

## 6. Volunteers

### `volunteer_applications`
| Column | Type | Notes |
|---|---|---|
| user_id | FK → users NULL ON DELETE | Optional portal account |
| first_name / last_name | VARCHAR | |
| email | VARCHAR(255) | |
| phone / country / occupation | VARCHAR NULL | |
| date_of_birth | DATE NULL | Must be 18+ (validated) |
| skills / interests / availability | JSON NULL | |
| why_volunteer | TEXT NULL | |
| emergency_contact_name / _phone | VARCHAR NULL | |
| status | VARCHAR default `new` | new, under_review, approved, rejected, withdrawn |
| reviewed_by | FK → users NULL ON DELETE | |
| review_notes | TEXT NULL | |
| reviewed_at | TIMESTAMP NULL | |

Indexes: `(status, created_at)`, `(email)`.

### `volunteers`
Active volunteer records, created on approval.
`application_id FK UNIQUE NULL, user_id FK NULL, first_name, last_name,
email, phone NULL, country NULL, skills/interests/availability JSON NULL,
emergency_contact_name/_phone NULL, status default 'active' (active,
inactive), joined_at DATE NULL`.
Indexes: `(status, joined_at)`, `(email)`.

---

## 7. Donations & Financials

### `donations`
| Column | Type | Notes |
|---|---|---|
| donor_user_id | FK → users NULL ON DELETE | Linked portal donor |
| impact_program_id | FK → programs NULL ON DELETE | Earmarked program |
| transaction_reference | VARCHAR(255) UNIQUE | `TXN-XXXX` public ID |
| donor_first_name / donor_last_name | VARCHAR | |
| donor_email | VARCHAR(255) | |
| donor_phone / donor_address / donor_country | VARCHAR NULL | |
| currency | CHAR(3) default `UGX` | |
| amount | DECIMAL(14,2) | |
| is_recurring | BOOLEAN default false | |
| frequency | VARCHAR default `one_time` | one_time, monthly, quarterly, annual |
| payment_method | VARCHAR default `card` | mtn_momo, airtel_money, card, bank_transfer, cash |
| payment_gateway | VARCHAR default `manual` | flutterwave, pesapal, manual |
| gateway_reference | VARCHAR NULL | Provider txn ID (indexed) |
| status | VARCHAR default `pending` | pending, completed, failed, refunded, void |
| is_anonymous | BOOLEAN default false | |
| dedication | VARCHAR NULL | In-honour / in-memory note |
| receipt_no | VARCHAR NULL UNIQUE | Generated on completion |
| received_at | TIMESTAMP NULL | |
| notes | TEXT NULL | |
| deleted_at | TIMESTAMP NULL | |

Indexes: `(status, received_at)`, `(donor_email)`, `(is_recurring, frequency)`,
`(gateway_reference)`.

### `donation_receipts`
`donation_id FK CASCADE, receipt_number UNIQUE, issued_at`.
Index: `(donation_id, issued_at)`.

---

## 8. Communications & Ops

### `contacts`
`name, email, phone NULL, subject, message TEXT, status default 'new' (new,
read, replied, archived), replied_by FK → users NULL, reply_notes TEXT NULL,
replied_at TIMESTAMP NULL, deleted_at`.
Indexes: `(status)`, `(email)`.

### `newsletter_subscribers`
`email UNIQUE, name NULL, status default 'subscribed' (subscribed,
unsubscribed, bounced), token UNIQUE NULL (double opt-in), subscribed_at NULL,
unsubscribed_at NULL, deleted_at`. Index: `(status)`.

### `activity_logs` (Spatie Activitylog)
`id, log_name, description, subject_type/subject_id, causer_type/causer_id,
properties JSON, event NULL, batch_uuid NULL, created_at`.
Used for the full admin audit trail.

---

## ERD summary

```
users 1─n news (author)             categories 1─n news
users 1─n donations (donor)         programs 1─n donations (impact)
users 1─n volunteer_applications    users 1─n contacts (replied_by)
menus 1─n menu_items (recursive parent_id)
gallery_albums 1─n gallery_media
events 1─n event_registrations
volunteer_applications 1─1 volunteers (application_id)
donations 1─n donation_receipts
```
