# Legacy Elderly Homes Foundation Uganda Limited

Production-ready full-stack website for a Ugandan non-profit caring for
elderly persons: healthcare, nutrition, residential care, counselling,
advocacy, community outreach, and dignified aging.

## Architecture

Monorepo with two applications:

| Path | Stack | Purpose |
|---|---|---|
| `backend/` | Laravel 13 (PHP 8.3+), Sanctum, Fortify, Spatie Permission/Media/Activitylog, MySQL 8 | JSON API + RBAC + core business logic |
| `frontend/` | Next.js 15 (App Router), React 19, TypeScript, Tailwind CSS 4 + shadcn/ui | Public website + admin CMS shell |
| `docker/` | Docker Compose + Dockerfiles | Local development environment |
| `docs/` | Schema, API contract | Design documentation |

## Requirements

- PHP 8.3+ with extensions: ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, pdo, pdo_mysql, session, tokenizer, xml
- MySQL 8.0+
- Composer 2.0+
- Node.js 18+ / NPM 9+
- Nginx or Apache with mod_rewrite
- SSL certificate (required for production)

## Quick Start (Local Development)

### Backend

```bash
cd backend
cp .env.example .env
php artisan key:generate
# Edit .env with your MySQL credentials
php artisan migrate:fresh --seed
composer install
npm install
npm run dev
php artisan serve
```

### Using Docker

```bash
docker compose up -d
docker compose exec backend php artisan migrate:fresh --seed
```

Default admin: `admin@legacyelderlyhomes.org` / `ChangeMe!2026`
Content editor: `editor@legacyelderlyhomes.org` / `ChangeMe!2026`

### Frontend

```bash
cd frontend
cp .env.example .env.local
# Edit .env.local with your API URL (default: http://127.0.0.1:8000/api/v1)
npm install
npm run dev
```

## Production Deployment

See [DEPLOYMENT.md](DEPLOYMENT.md) for the complete deployment checklist.

### Quick Summary

```bash
# Backend
cd backend
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Frontend
cd frontend
npm install
npm run build
npm run start
```

## Database

See [docs/schema.md](docs/schema.md) for the full schema reference.

## API Reference

See [docs/api.md](docs/api.md) for the complete REST API documentation.

## Project Structure

```
backend/
├── app/
│   ├── Console/Commands/     # Artisan commands
│   ├── Enums/                # PHP enums
│   ├── Events/               # Event classes
│   ├── Http/Controllers/     # API controllers (public + admin)
│   ├── Http/Requests/        # Form request validation
│   ├── Http/Resources/       # API resource transformers
│   ├── Listeners/            # Event listeners
│   ├── Mail/                 # Mailable classes
│   ├── Models/               # Eloquent models (23)
│   ├── Notifications/        # Notification classes
│   ├── Policies/             # Authorization policies
│   ├── Providers/            # Service providers
│   ├── Services/             # Business logic services
│   └── Support/              # Helper traits/classes
├── config/                   # Configuration files
├── database/
│   ├── migrations/           # Database migrations (30)
│   ├── seeders/              # Database seeders (8)
│   └── factories/            # Model factories (16)
├── routes/                   # Route definitions
├── storage/                  # Logs, cache, sessions
└── tests/                    # Pest test suite

frontend/
├── app/                      # Next.js App Router pages
├── components/
│   ├── site/                 # Custom site components (15)
│   └── ui/                   # shadcn/ui primitives (28)
├── hooks/                    # React hooks
├── lib/                      # Utilities, types, API client
└── public/                   # Static assets
```

## Conventions

- **Schema**: every content model soft-deletes; money is `DECIMAL(14,2)`; JSON columns for structured lists
- **RBAC**: Spatie permission matrix in `RolesAndPermissionsSeeder`, kept in sync via `php artisan app:sync-permissions`
- **Media**: files live in the Spatie media library, never in the web root
- **Tests**: Pest; `tests/Pest.php` exposes `seedRbac()` and `userWithRole()` helpers

## Security

- `APP_DEBUG=false` in production
- `.env` excluded from version control
- CSRF protection enabled on all web routes
- Sanctum token authentication for API
- RBAC via Spatie Permission for admin access
- Form request validation on all inputs
- Rate limiting on authentication routes

## License

Proprietary — Legacy Elderly Homes Foundation Uganda Limited
