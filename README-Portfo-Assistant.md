# Changes made by assistant

Files added:
- app/Models/Project.php
- app/Models/ContactMessage.php
- database/migrations/2025_09_16_000001_create_projects_table.php
- database/migrations/2025_09_16_000002_create_contact_messages_table.php
- database/seeders/ProjectSeeder.php
- Updated app/Http/Controllers/PortfolioController.php (dynamic projects & contact handling)
- routes/web.php (added dynamic routes)
- resources/views/layouts/app.blade.php (Tailwind layout)
- resources/views/portfolio/*.blade.php (index, projects, show, contact)
- public/images placeholders

Next steps to run locally (on your machine):
1. Copy the project and run `composer install` (needs PHP and Composer).
2. Create `.env` from `.env.example`, set DB credentials and mail settings.
3. Run `php artisan key:generate`.
4. Run `php artisan migrate --seed` to create tables and seed sample projects.
5. Run `php artisan storage:link` if you plan to use storage uploads.
6. Run `npm install && npm run dev` if you want to compile front-end assets.

Notes:
- Mail sending uses your Laravel mail config. If mail fails it will still store contact messages.
- You can edit sample data in database/seeders/ProjectSeeder.php
