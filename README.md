# HabitWell Backoffice

Source code for the HabitWell admin dashboard and Laravel API.

## Run the Laravel application

1. Open `habitwell-admin-laravel` and copy `.env.example` to `.env`.
2. Set `APP_KEY`, MySQL connection values, and a strong unique `HABITWELL_ADMIN_PASSWORD`.
3. For a new, empty database, run:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve --host=127.0.0.1 --port=8000
   ```

4. Open <http://127.0.0.1:8000/habitwell/index.html>.

Do not run the seed command on an existing database unless you intend to refresh its admin and catalog seed data. Never commit `.env`.

The standalone dashboard in `habitwell-admin` can also be opened with Live Server while the Laravel API is running on port 8000.

Run the API test suite from `habitwell-admin-laravel` with `php artisan test`.
