# sshrishti.com

My portfolio site, built with Laravel 12 and Tailwind CSS.

## What's in it

- A home page with scroll animations (GSAP, with Lenis for smooth scrolling)
- A work section that loads my projects from the database
- An admin area at `/admin/works` where I add, edit and delete projects and upload images. Only my account can get in.
- A contact form that emails me through Mailgun. To cut down on spam it has a hidden honeypot field, a check that rejects forms submitted too fast, per-IP rate limiting, and it rejects messages with more than two links or long runs of the same character.
- Login is locked after 5 failed attempts for the same email and IP.

Stack: Laravel 12 (PHP 8.2+), Blade, Tailwind CSS 3, Vite, GSAP, Lenis.

## Running it locally

You need PHP 8.2+, Composer and Node.js 18+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Fill in the database and `MAIL_*` settings in `.env`, then:

```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

The site is at http://localhost:8000. To use the admin area, create (or seed) the owner account and sign in at `/login`.

## Deploying

`public/build/` isn't committed, so the assets have to be built on the server:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
```

Make sure `.env` has `APP_ENV=production` and `APP_DEBUG=false`.
