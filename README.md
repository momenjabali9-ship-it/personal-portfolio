# Momen Al-Jabali | Portfolio

My personal website, with a Laravel back end and an Arabic dashboard.

**Live page:** https://momenjabali9-ship-it.github.io/personal-portfolio/

## What it does

- Shows projects, skills, courses, articles and certificates from a database
- Saves contact messages and sends them by email
- Student accounts, course enrollment, lessons and progress tracking
- Paid courses through Stripe Checkout, or manual approval when Stripe is off
- Arabic dashboard to edit every section without touching the code

## Built with

PHP 8.3+, Laravel 13, Blade, Tailwind CSS, JavaScript, Vite, SQLite or MySQL, PHPUnit

## Folders

| Path | Contents |
| --- | --- |
| `backend/` | The Laravel application. [How to run it](backend/README.md) (Arabic) |
| `index.html`, `site/` | Static copy of the home page for GitHub Pages, written by `php artisan site:export` |

GitHub Pages cannot run PHP, so sign-in, lessons and the dashboard work only on the Laravel site.
