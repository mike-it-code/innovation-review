# Production deployment — cPanel / Namecheap

Last verified: **22 December 2026**.

| Item | Value |
|---|---|
| Public site | <https://innovationreview.co.ke> |
| Laravel admin | <https://admin.innovationreview.co.ke/admin/login> |
| GitHub repository | <https://github.com/mike-it-code/innovation-review> (public) |
| Source branch | `main` |
| Frontend deploy branch | `deploy-frontend` (built Astro app at branch root) |
| cPanel account | `effihatc` on `business21.web-hosting.com` |
| Laravel application path | `/home/effihatc/apps/innovation-review-backend/backend` |
| Laravel document root | `/home/effihatc/apps/innovation-review-backend/backend/public` → subdomain `admin.innovationreview.co.ke` |
| Frontend Node app path | `/home/effihatc/apps/innovation-review-web` |
| Frontend runtime | Node.js **22** via cPanel Node.js app, startup `server.js` |
| Frontend environment | `CMS_API_URL=https://admin.innovationreview.co.ke/api` |
| Database | MySQL `effihatc_ireview` at `localhost:3306`, user `effihatc_ireview` |
| Old static site backup | `/home/effihatc/legacy-innovationreview-static-20261222` |
| Pre-migration snapshot | `03c1e1b69e51d9a24044fde5ca5408eb8bf4cccf` (`git_snapshot`, code only) |

Secrets — database password, application key and production admin password — are stored outside this repository in the operator’s local secret store (`C:\Users\Administrator\AppData\Local\innovation-review-secrets`). No `.env` is committed.

## Editorial accounts and roles

On 22 December 2026 the owner account **oluoch48@gmail.com** was created as a **super admin** (user id 2). Its generated password is stored in the operator’s local secret store as `owner-admin-credentials.json` and was not committed. The original setup account **admin@innovationreview.co.ke** remains a super admin as a recovery/backup account; the owner can edit or remove it from **Users** after signing in.

- **Super admin** — all content tools plus **Users** (add, edit, reset password, remove accounts).
- **Admin** — all content tools; no access to **Users**.
- A signed-in user can change their own name, email and password at **My account** (click the email address in the top bar). The current password is required.
- Super admins cannot delete or demote their own account, and the last remaining super admin cannot be removed.

The live role flow was verified after deployment: the owner signed in, opened **Users**, added a temporary admin, saw it in the account list, then removed it. No test account remains.

## How production is wired

1. **Public domain** points at a cPanel Node.js application at `apps/innovation-review-web`. It runs the pre-built Astro standalone server (`dist/server/entry.mjs` via `server.js`) as `https://innovationreview.co.ke/`.
2. The Astro server reads `CMS_API_URL` at runtime and calls the Laravel JSON API server-side. Search and newsletter calls from the browser go to same-origin Astro routes (`/api/search`, `/api/newsletter`) which proxy to Laravel.
3. **Admin subdomain** has its document root set to Laravel’s `public/` directory. Laravel reads MySQL and has its own session login at `/admin/login`.
4. Uploaded media is stored under `backend/storage/app/public/` and served by Laravel at `https://admin.innovationreview.co.ke/media/{id}/{filename}`. No directory listing is exposed.
5. The public homepage navigation keeps homepage sections for Magazines, Reports, Contracts, Consultancy and Resources; Events and About are standalone pages.

## GitHub and deployment branches

- `main` contains Astro source, Laravel source, seed content/assets, tests, workflows and docs.
- `deploy-frontend` is a build-artifact branch: `package.json`, `package-lock.json`, `server.js` and `dist/` at its root. cPanel `node_deploy` pulls this branch into the Node app folder.
- Build the frontend with production URL env variables:

```powershell
cd frontend
$env:PUBLIC_ADMIN_URL = 'https://admin.innovationreview.co.ke'
$env:CMS_API_URL = 'https://admin.innovationreview.co.ke/api'
npm run build
```

- Update the deploy worktree (`D:\Documents\innovationreview-deploy-frontend`), replace its `dist/` with the new `frontend\dist\`, commit and push `deploy-frontend`. In cPanel, run `node_deploy` for `apps/innovation-review-web` using `ref: deploy-frontend`, then `node_app action=restart`.

The cPanel credentials/tooling used for the initial deployment are described in the next section. Normal GitHub push does not automatically deploy; source changes on `main` need the deliberate server pull/redeploy step.

## Updating the Laravel backend

On the server (cPanel Terminal, SSH, or the cPanel MCP `exec_run`):

```bash
cd ~/apps/innovation-review-backend
git pull --ff-only origin main
cd backend
php artisan migrate --force
php artisan config:cache
php artisan view:cache
```

Composer on this account is not on PATH; it is run as:

```bash
env HOME=/home/effihatc COMPOSER_HOME=/home/effihatc/.composer \
  /opt/alt/php83/usr/bin/php ~/composer.phar install \
  --no-dev --no-interaction --prefer-dist --optimize-autoloader --working-dir=~/apps/innovation-review-backend/backend
```

Never commit `.env`. If environment values change, run `php artisan config:clear` then `config:cache`.

Local admin built assets (`backend/public/build`) are committed so the server does not need to run npm for the admin. After changing admin Tailwind classes or JS, run `npm ci && npm run build` in `backend/` and commit the new build files.

## cPanel MCP agent access

- MCP endpoint: `https://business21.web-hosting.com/mcp` (Bearer token auth).
- An access token named **InnovationRev** was generated in cPanel → *AI Agents* and saved only in the operator’s local secret store. Its 7-day expiry is **29 December 2026** (about 14:27 EAT). Revoke it in cPanel → AI Agents when it is no longer needed, or before sharing this workstation.
- The token gives broad hosting-account control. Treat it as a password, never paste it into chat, commits or `.env.example`.

The following was provisioned with the cPanel MCP tools:

- MySQL database/user `effihatc_ireview` (`db_create`).
- `admin.innovationreview.co.ke` subdomain with docroot `apps/innovation-review-backend/backend/public`.
- Backend repository clone, Composer install, migrations and seeding.
- Frontend deploy branch, cPanel Node.js app registration, `node_install` and health checks.
- Code snapshot before migration and local copy of the old static docroot.

## TLS certificates

- **Main domain:** SSL.com certificate covering `innovationreview.co.ke` and `www.innovationreview.co.ke`, valid to 8 July 2027 (auto-renewal through the account hosting certificate management).
- **Admin subdomain:** a Let’s Encrypt certificate for `admin.innovationreview.co.ke` was issued via ACME HTTP-01 and installed with cPanel `SSL::install_ssl` on 22 December 2026. It expires **22 March 2027**.
- The account’s UAPI does not expose cPanel AutoSSL (`autossl` feature unavailable), so the admin certificate needs renewal before expiry. Renew/reissue via an ACME client (HTTP-01 using `/.well-known/acme-challenge/` in the admin docroot) or through Namecheap support. Keep the private key and chain safe; do not commit them.

The temporary ACME challenge files and certificate staging files on the server were removed after installation.

## Rollback

- Old static site is preserved at `/home/effihatc/legacy-innovationreview-static-20261222`; cPanel also has the pre-migration snapshot ref above (code only).
- Frontend: push a previous `deploy-frontend` commit, redeploy through `node_deploy`, and restart.
- Backend: `git checkout` a previous `main` commit, composer install if needed, then run migrations as applicable. Database changes need a MySQL dump/restore separately — a code snapshot does not cover the database.
- To revert to the old static site, stop the Node app, copy the backup folder contents back into `innovationreview.co.ke` (temporarily remove the Node app registration first), and restore the old `.htaccess`.

## Post-deploy verification (22 Dec 2026)

- `https://innovationreview.co.ke/` returns HTTP 200 over valid TLS, renders “The reckoning at ABC Bank”, 18 images (zero broken once scrolled), no horizontal overflow at 1440, no browser console errors.
- `https://innovationreview.co.ke/articles/abc-bank-reckoning` returns 200 and renders 4 key figures, 2 tables and all 7 images; About and Events pages return 200; Events lists 4 events.
- `/api/search?q=insurance` returns 3 results over HTTPS and the browser search dialog displays them.
- The Daily Brief signup wrote a test subscriber to production MySQL; it was removed via the admin.
- Admin login at `https://admin.innovationreview.co.ke/admin/login` works with valid TLS. Production dashboard shows 9 articles, 21 media files and upcoming events.
- A temporary draft article was created in production through the admin with a Quill body and uploaded hero image, then deleted along with its uploaded media. No test records remain.
- `node_health` for the frontend reports **running**.

## Before handover

1. Change the production admin password (the initial one was generated during deployment) and store it in a password manager.
2. Revoke the cPanel MCP token when deployment work is finished.
3. Set up a renewal reminder for the admin subdomain certificate (before 22 March 2027).
4. Configure real mail delivery/double opt-in for the Daily Brief if needed.
5. Add cPanel credentials to a deployment pipeline or document the manual `node_deploy`/backend pull process for future editors.
