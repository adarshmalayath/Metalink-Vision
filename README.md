# MetaLink Vision — Blog

Frontend-only blog for **MetaLink Vision**, built with **Laravel 13**, **Blade** and **Tailwind CSS v4** (via Vite).
There is no database and no admin: posts are a static PHP array.

## Pages

| URL | Page |
| --- | --- |
| `/` | Redirects to `/blog` |
| `/blog` | Blog list: header with search + category chips, featured post, latest-articles grid, newsletter box |
| `/blog?category=sales` | Filter by category |
| `/blog?q=crm` | Search titles and excerpts |
| `/blog/{slug}` | Post detail: breadcrumb, title, author, share links, cover, sticky "On this page" contents, article body, CTA, author box, related posts |

Featured post: `/blog/ai-sales-crm` ("AI Sales CRM: How Artificial Intelligence Is Transforming B2B Sales and Customer Relationships").

## Accounts: Register, Login, Dashboard (MySQL stored procedures)

| URL | Page |
| --- | --- |
| `/register` | Free-trial sign-up (all "Start free trial" buttons link here) |
| `/login` | Log in |
| `/dashboard` | Placeholder dashboard, needs a valid login token |

How it works:

- **MySQL 8.4** runs in Docker (`docker-compose.yml`). On first start it runs `database/mysql/01_schema.sql`: table `mv_users` and stored procedures `mv_register_user`, `mv_login_user`, `mv_get_user`. Laravel only ever calls these procedures (`app/Auth/MySqlUserDirectory.php`).
- **AES-256**: passwords are encrypted inside MySQL with `AES_ENCRYPT` in `aes-256-cbc` mode, with a random 16-byte IV per password (stored as IV + ciphertext). The 32-byte key is `AUTH_AES_KEY` in `.env` and is passed to the procedure on each call; it is never stored in the database or in git.
- **JWT**: on register/login Laravel issues an HS256 JWT (`firebase/php-jwt`, secret `JWT_SECRET`, 2 hours, or 7 days with "Keep me logged in") in an httpOnly, SameSite=Lax cookie `mv_token`. Middleware `AuthenticateWithJwt` verifies it on `/dashboard` and `/logout`.

Run it:

```bash
# 1. In .env set DB_CONNECTION=mysql, DB_* (see .env.example), and
#    AUTH_AES_KEY / JWT_SECRET  (generate each with: openssl rand -hex 32)
docker compose up -d          # MySQL on 127.0.0.1:3306 (first start ~30s)
npm run build                 # CSS/JS for the new pages
php artisan serve             # http://127.0.0.1:8000/register
```

Useful: `docker compose logs -f mysql`, `mysql -h 127.0.0.1 -u metalink -p metalink`, `docker compose down` (keeps data) or `docker compose down -v` (wipes the database; the SQL script runs again on next start).

**Security note.** AES-256 is reversible: anyone holding `AUTH_AES_KEY` can decrypt every password. The industry standard for passwords is a one-way hash (Argon2id or bcrypt). To switch: hash with `Hash::make()` in `AuthController::register`, store the hash in `password_enc`, and have `mv_login_user` return the stored hash so PHP checks it with `Hash::check()`. Only `MySqlUserDirectory` and the procedures change.

## Requirements

- PHP 8.3+ and Composer
- Node.js 20+ and npm

## Run locally

```bash
git clone https://github.com/adarshmalayath/Metalink-Vision.git
cd Metalink-Vision
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build        # or `npm run dev` for hot reload while editing
php artisan serve
```

Open http://127.0.0.1:8000/blog

No database setup is needed: sessions and cache use files (see `.env.example`).

## Where things live

| What | File |
| --- | --- |
| Posts, categories, featured flag | `app/Data/Posts.php` |
| Routes | `routes/web.php` |
| Controller (list, filter, search, detail) | `app/Http/Controllers/BlogController.php` |
| Layout (fonts, meta) | `resources/views/layouts/app.blade.php` |
| Nav, footer, card, cover, tag, share, newsletter | `resources/views/partials/` |
| Blog list / detail pages | `resources/views/blog/index.blade.php`, `resources/views/blog/show.blade.php` |
| Featured article body | `resources/views/blog/content/ai-sales-crm.blade.php` |
| Placeholder body for sample posts | `resources/views/blog/content/placeholder.blade.php` |
| Colours, fonts, article typography | `resources/css/app.css` |

### Add a post

1. Add an entry to `Posts::all()` in `app/Data/Posts.php` (slug, category, title, excerpt, author, role, date, read_time, gradient, icon).
2. Optional full body: create `resources/views/blog/content/<slug>.blade.php`, set `'body' => 'blog.content.<slug>'` and list its headings in `'toc' => ['heading-id' => 'Label']`. Headings need matching `id`s.
3. To make it the featured post, move `'featured' => true` onto it.

## Design

Matches the MetaLink Vision brand from https://metalink.vision:

- Logo: `public/images/metalink-vision-logo.webp` (favicon: `public/favicon.png`)
- Fonts: Poppins (headings), Inter (body)
- Colours: dark teal `#00383F` / `#063F46`, cyan accent `#2AC8D2`, call-to-action red-orange `#C2412C`, muted text `#4B6C71`, mint `#E4F5F7`, border `#D6E6E8` (all in `resources/css/app.css`)
- Layout follows the Figma blog page; responsive for laptop (1512px) and mobile (402px)
- Cover images: original animated SVG illustrations in `public/images/blog/` (made for this project, free to use). To use your own image or GIF, put it in `public/images/blog/` and change that post's `'image'` path in `app/Data/Posts.php`. Posts without an image fall back to a teal gradient.
