# My Diary

A private, installable diary app (PWA) built with Laravel. It works like a phone notes app: folders on the side, your entries in a list, and the open entry next to it.

## What you can keep
- 📝 **Notes**: anything on your mind
- 📅 **Events**, with a date and place, plus a "Coming up" list on the home screen
- ✨ **Unforgettable moments**, 🚀 **New experiences** and 📸 **Personal memories**, with date, place, mood and photos
- 🌠 **Wishes**: tick them off when they come true
- ✅ **To-do lists**: checklists that finish themselves when every item is ticked
- 🎯 **Goals**: a target date and steps, or a progress slider
- 📁 **Your own folders**, 📌 pinning and search

**Picked at registration:**
- 👩 **Women** get a **cycle tracker**: log periods with flow, symptoms and mood, and see the next period, cycle day, fertile window and ovulation estimate on a calendar. It learns her average cycle from her own history.
- 👨 **Men** get a **wealth history**: log assets, savings, investments, debts and income, and see net worth over the last 12 months.

**Fun extras:** a daily writing prompt, a writing streak, "On this day" memories from earlier years, a random photo memory, a trophy count, confetti when you reach a goal, finish a list or a wish comes true, dark mode, and quick-add shortcuts.

**Privacy:** each person only ever sees their own entries. Photos are stored outside the public folder and are only sent to their owner. Deleting your account deletes every entry and photo.

## Requirements
PHP 8.3+, Composer, and SQLite or MySQL. PHP extensions: mbstring, xml, curl, fileinfo, pdo_sqlite or pdo_mysql. No Node build step is needed: the CSS and JavaScript are plain files in `public/`.

## Run it locally
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```
Open http://localhost:8000 and create an account.

## Put it online
1. Upload the project (or `git clone` it) and run `composer install --no-dev --optimize-autoloader`.
2. Copy `.env.example` to `.env`, run `php artisan key:generate`, and set:
   - `APP_ENV=production`, `APP_DEBUG=false`
   - `APP_URL=https://your-diary-domain` (your real address)
   - your database (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), or SQLite
   - `APP_TIMEZONE` if you are not in East Africa
3. Run `php artisan migrate --force`, then `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
4. Point the web server's document root at the **`public`** folder and use **HTTPS** (phones only install apps from secure sites).
5. Make sure `storage/` and `bootstrap/cache/` are writable. Photos are saved in `storage/app/private/photos`, so include that folder in your backups.

If photo uploads fail on your host, raise `upload_max_filesize` and `post_max_size` in PHP (8M or more). The app already shrinks large phone photos before uploading them.

## Tests
```bash
php artisan test
```
