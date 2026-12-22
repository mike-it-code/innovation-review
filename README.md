# Innovation Review — Astro + Tailwind CSS + Laravel

The approved Innovation Review website rebuilt as a production-ready publishing platform: an **Astro 7 SSR frontend** with **Tailwind CSS 4**, a **Laravel 12 admin CMS and JSON API**, and a **MySQL** database.

The editorial team manages articles, images, categories, pages, events, magazines and homepage placements in the Laravel admin. The public site reads that content server-side from the API.

**Live:** <https://innovationreview.co.ke> · **Admin:** <https://admin.innovationreview.co.ke/admin/login> · **GitHub:** <https://github.com/mike-it-code/innovation-review>

![Innovation Review live homepage](docs/screenshots/live-home.png)

More in [docs/screenshots](docs/screenshots): the live ABC Bank article and the editorial dashboard.

**Owner super admin:** `oluoch48@gmail.com` — the generated password is kept in the local secret store (`owner-admin-credentials.json`), never in this repository. The **Users** screen lets a super admin add, edit, reset and remove other editorial accounts.

## Repository layout

| Path | What it is |
|---|---|
| `frontend/` | Astro 7 server-rendered site with the approved Innovation Review design, Tailwind tokens and lightweight vanilla JS interactions |
| `backend/` | Laravel 12 CMS, admin panel, API, migrations, seeders and feature tests |
| `docs/` | Deployment, admin and architecture notes |
| `.github/workflows/` | GitHub Actions checks for the Laravel API and the Astro build |

## Local development

### Requirements

- PHP **8.3+** with `pdo_sqlite` (local) or `pdo_mysql` (production), `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`
- Composer 2
- Node.js **22.23+** and npm

### 1. Backend — Laravel CMS

```powershell
cd backend
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite
# Set ADMIN_EMAIL and a strong ADMIN_PASSWORD in .env before seeding.
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

The admin is at <http://127.0.0.1:8000/admin>. The seeder imports all supplied article bodies, seven PDFs, images, event samples, the magazine issue and site text. Local development uses SQLite; production uses MySQL.

### 2. Frontend — Astro

```powershell
cd frontend
npm install
Copy-Item .env.example .env
npm run dev -- --host 127.0.0.1 --port 4321
```

Open <http://localhost:4321>. `.env` values:

| Variable | Meaning |
|---|---|
| `CMS_API_URL` | Laravel API base used server-side, e.g. `http://127.0.0.1:8000/api` locally or `https://admin.innovationreview.co.ke/api` in production |
| `PUBLIC_ADMIN_URL` | Laravel admin base baked into "Sign in" links, e.g. `http://127.0.0.1:8000` or `https://admin.innovationreview.co.ke` |

The Astro server proxies `/api/search` and `/api/newsletter` to Laravel, so the browser never needs cross-origin API access.

### 3. Production build

```powershell
cd backend
npm ci
npm run build

cd ..\frontend
npm ci
npm run build
```

Astro builds a standalone Node server in `frontend/dist` (`server/entry.mjs` plus `client/`). The Laravel admin's compiled CSS/JS is committed in `backend/public/build` for shared hosting.

## What the admin manages

- **Articles** — headline, slug, desk/category, display type, standfirst, byline, read time, hero image, attached PDF, status, publish date and the rich-text or special-report HTML body.
- **Homepage placement** — Main story, The Briefing (with order), Stories & insights (with order), Editor's selection (with order), From the archive, Research & reports (with order), Resources (with order) and featured Resources card. Only one Main story and one Archive pick can be active.
- **Categories** — name, slug, description, colour key, order, active flag. The homepage filter reads these live.
- **Media library** — batch image/PDF upload, alt text and title editing, previews, safe delete (files in use are blocked). Inline images can be uploaded from the article editor.
- **Pages** — editable standalone pages using the same article design; the About page powers `/about` and is protected from deletion.
- **Events** — title, slug, summary, full description, format, venue, city, start/end dates, registration link, hero image, featured flag and status. Drives the homepage block, `/events` and `/events/{slug}`.
- **Magazines** — issue metadata, cover lines, cover image, issue PDF and current-issue flag.
- **Site text** — tagline, short description, homepage section headings/copy, About teaser, newsletter copy and contact details.
- **Subscribers** — view and remove Daily Brief signups collected by the public form.
- **Editorial accounts** — super admins can add and remove admins, change roles and reset passwords. Super admins cannot delete their own account, demote themselves or remove the last super admin. Every signed-in user can update their own name, email and password under **My account**.

### Admin sign-in

`ADMIN_EMAIL` and `ADMIN_PASSWORD` in the backend `.env` are used by `AdminUserSeeder` to create/update the first editor. Do not commit `.env`. After deployment, sign in at `https://admin.innovationreview.co.ke/admin/login`. Use a password manager and rotate the initial password.

### Article layouts

- **Standard** — rich-text editor (Quill) in the admin. Body HTML is sanitised through an allow-list on every save.
- **Special report** — raw HTML editor to preserve key-figure blocks, data tables, figures and pull quotes. The seeded ABC Bank report uses this layout. The "In this story" contents are generated from `<h2 id="…">` headings, plus a key-figures link when present.

PDF-backed articles open the supplied PDF directly from story cards, resources and search. HTML articles open at `/articles/{slug}`.

## Public routes

| Route | Source |
|---|---|
| `/` | `GET /api/home` (main story, briefing, stories, rails, magazine, reports, resources, events, site text) |
| `/articles/{slug}` | Published HTML article; PDF-only articles redirect to their media URL |
| `/about` | Published Page with slug `about` |
| `/events` | Published Events |
| `/events/{slug}` | Published Event detail |
| `/api/search?q=` | Same-origin Astro proxy to Laravel search |
| `/api/newsletter` | Same-origin Astro proxy to Laravel subscription endpoint |

The existing homepage navigation to Magazines, Reports, Contracts, Consultancy and Resources uses homepage anchors; Events and About Our Work have their own pages. Contracts and Consultancy remain placeholder content until supplied.

## Database content model

| Table | Purpose |
|---|---|
| `categories` | Desks/categories and colour keys |
| `articles` | All stories, essays, case studies, insights and PDF reports, with placement flags |
| `media` | Uploaded images and PDFs with metadata and alt text |
| `pages` | Standing pages (About) |
| `magazines` | Issues with cover, cover lines and PDF |
| `events` | Events calendar |
| `settings` | Labelled site text edited from the admin |
| `newsletter_subscribers` | Daily Brief email list |

Seeded content lives in `backend/database/seeders/data/content.json`; original seed assets are in `backend/database/seeders/assets/`. Both are safe to re-seed.

## Quality checks

```powershell
cd backend
php artisan test          # 13 feature/unit tests, 91 assertions

cd ..\frontend
npm run build             # SSR production build
```

The local QA pass also covered Playwright browser flows: admin sign-in, creating and publishing an article with a Quill body and uploaded lead image, saving the special-report HTML without losing key figures/tables/figures, and public rendering of the new story. Production QA also verified search, newsletter signup, a draft article with an uploaded image, and clean deletion afterwards.

## Deployment

Production runs at **<https://innovationreview.co.ke>** with the Laravel admin at **<https://admin.innovationreview.co.ke>**. See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) for hosting paths, environment variables, database and Node.js setup. See [docs/ADMIN-GUIDE.md](docs/ADMIN-GUIDE.md) for editor workflows.

## Security notes

- Secrets live only in `.env` files and the cPanel Node.js environment; `.env` files are git-ignored.
- Admin uses Laravel session auth, CSRF protection and escaped Blade output. Rich-text HTML is sanitised on save.
- Uploads accept only JPG, PNG, WebP, AVIF and PDF; file names are randomised on disk and served through a controller with `nosniff`.
- Public media URLs are unguessable by name only because the route is by numeric ID; do not upload confidential documents.
- The seeded ABC Bank article is still supplied draft journalism. Editorial sign-off on figures and legal claims is a content responsibility, not a code control.
