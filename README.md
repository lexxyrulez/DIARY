# My Diary

A private, installable diary app (PWA) built with Laravel. It works like a phone notes app: folders on the side, your entries in a list, and the open entry next to it.

## What you can keep
- 📝 **Notes**: anything on your mind
- 📅 **Events**, with a date and place, plus a "Coming up" list on the home screen
- ✨ **Unforgettable moments**, 🚀 **New experiences** and 📸 **Personal memories**, with date, place, mood and photos
- 🌠 **Wishes**: tick them off when they come true
- ✅ **To-do lists**: checklists that finish themselves when every item is ticked
- 🎯 **Goals**: a target date and steps, or a progress slider
- 🤝 **Promises**: promises to yourself or someone else, with a "keep it by" date, an overdue reminder and a "promise kept" celebration
- 📁 **Your own folders**, 📌 pinning and search

**Picked at registration:**
- 👩 **Women** get a **cycle tracker**: log periods with flow, symptoms and mood, and see the next period, cycle day, fertile window and ovulation estimate on a calendar. It learns her average cycle from her own history.
- 👨 **Men** get a **wealth history**: log assets, savings, investments, debts and income, and see net worth over the last 12 months.

**Fun extras:** a daily writing prompt, a writing streak, "On this day" memories from earlier years, a random photo memory, a trophy count, confetti when you reach a goal, keep a promise, finish a list or a wish comes true, dark mode, and quick-add shortcuts.

**Privacy:** each person only ever sees their own entries. Photos are stored outside the public folder and are only sent to their owner. Deleting your account deletes every entry and photo.

**Themes:** women get the rose-and-plum **Blossom** theme and men get the deep-blue **Midnight** theme, in both light and dark mode. The sign-up page previews the theme as soon as you pick.

## Requirements
PHP 8.3+, Composer and MySQL/MariaDB (SQLite also works). PHP extensions: mbstring, xml, curl, fileinfo, gd, pdo_mysql. No Node build step is needed: the CSS and JavaScript are plain files in `public/`.

## The database
`database/diary.sql` contains every table the app needs plus two demo diaries, so you can test straight away:

| Login | Password | Shows |
|---|---|---|
| `amina@demo.test` | `demo1234` | a woman's diary: Blossom theme and cycle tracker |
| `juma@demo.test` | `demo1234` | a man's diary: Midnight theme and wealth history |

Delete the demo accounts (Me > Delete my diary) before real people start using the app, because their password is public.

## Put it on the server (pull from GitHub)
On the server, in the folder where your apps live (for example your home folder on cPanel):
```bash
git clone https://github.com/lexxyrulez/DIARY.git diary
cd diary
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```
Then:
1. **Create a MySQL database and user** (cPanel > MySQL Databases) and give the user all privileges on it.
2. **Fill in `.env`:**
   - `APP_ENV=production` and `APP_DEBUG=false`
   - `APP_URL=https://diary.empoweredmindslearning.co.tz`
   - `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` for the database you just made
3. **Load the database**, using one of these:
   - phpMyAdmin > select the database > **Import** > choose `database/diary.sql`, or
   - `php artisan migrate --seed --force`, which creates the same tables with fresh demo diaries dated from today.
4. Run `php artisan optimize`.
5. **Point the (sub)domain's document root at `diary/public`** and turn on **HTTPS** (AutoSSL). Phones only install apps from secure sites.
6. Make sure `storage/` and `bootstrap/cache/` are writable. Photos are saved in `storage/app/private/photos`, so include that folder in your backups.

If photo uploads fail, raise `upload_max_filesize` and `post_max_size` in PHP to 8M or more. The app already shrinks big phone photos before uploading them.

### Updating later
```bash
cd diary
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

## Run it on your computer (Laragon)
Create a MySQL database called `diary`, then:
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Open http://localhost:8000 and sign in with a demo account, or create your own.

## Tests
```bash
php artisan test
```
