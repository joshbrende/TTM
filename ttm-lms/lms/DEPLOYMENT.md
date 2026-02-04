# TTM Group LMS – Deployment (ttm-group.co.za)

## Database (hosting panel)

Your control panel shows:

- **Database:** `ttmgroup_lms`
- **User:** `ttmgroup_lms`
- **Password:** (use the one you have – do not commit it to git)

The database is currently empty (0 tables). Laravel will create all tables when you run migrations.

## On the server

1. **Create `.env`** from `.env.example` and set at least:
   - `APP_KEY` – run `php artisan key:generate` once on the server.
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://www.ttm-group.co.za` (or your actual LMS URL)

2. **Set MySQL in `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=ttmgroup_lms
   DB_USERNAME=ttmgroup_lms
   DB_PASSWORD=your_actual_password_here
   ```

3. **Run migrations** (SSH or host’s “Run PHP” / terminal):
   ```bash
   php artisan migrate --force
   ```
   This creates all LMS tables (users, courses, enrollments, etc.).

4. **Optional – charset:** The panel may show default charset `latin1`. Laravel creates tables with `utf8mb4` by default, which is correct. If you see odd characters in text, in phpMyAdmin you can change the database default collation to `utf8mb4_unicode_ci`; existing Laravel-created tables will already be utf8mb4.

5. **Seed roles** (if you use Spatie Permission and have a seeder):
   ```bash
   php artisan db:seed --force
   ```

6. **Cache config** (recommended in production):
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

Keep your real `DB_PASSWORD` only in `.env` on the server and out of version control.
