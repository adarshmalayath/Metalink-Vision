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

- Fonts: Space Grotesk (headings), Inter (body)
- Colours: dark teal `#0f6b66`, teal gradient `#36ab9f → #1a746e`, ink `#0b2b2b`, muted `#5b6b69`, mint `#e6f3f1`, border `#dee8e6`
- Breakpoints: designed for laptop (1512px) and mobile (402px); tablet falls back to a 2-column grid
- Covers are teal gradient placeholders; swap them for images in `resources/views/partials/cover.blade.php`
