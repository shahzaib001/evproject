# Put the site online

Use a new subdomain first, such as `new.evchargernearme.pk`. Your old site stays as it is until you are happy.

You need PHP 8.2 or newer with the SQLite or MySQL extension, HTTPS, and a terminal (SSH, or "Terminal" in cPanel). Browsers only share a location with HTTPS sites.

1. Create the subdomain. Upload the zip **outside** the public web folder and unzip it, for example to `/home/YOURNAME/evcharger`.
2. Set the subdomain's document root to `/home/YOURNAME/evcharger/public`. It must end in `/public`, or your settings file could be exposed.
3. In the terminal:

       cd ~/evcharger
       cp .env.example .env
       php artisan key:generate

4. Edit `.env`:

       APP_ENV=production
       APP_DEBUG=false
       APP_URL=https://new.evchargernearme.pk
       SESSION_SECURE_COOKIE=true

   The default database is a single file and needs no setup. To use MySQL, set `DB_CONNECTION=mysql` and fill in the `DB_` lines with a **new, empty** database, never the old site's.

5. Finish the setup:

       touch database/database.sqlite
       php artisan migrate --force
       php artisan chargers:import
       php artisan team:add you@example.com "Your Name"
       php artisan optimize

   `team:add` asks for a password. Run it again to add a person or reset a password.

6. Open the site on your phone, log in at `/login`, and tap "Use my location".

Back up `database/database.sqlite` every day. It holds all your call results.
