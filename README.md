Kartun Football Manager — Laravel Blade / SQLite

Run from the football-manager-app directory:
php artisan key:generate
php artisan migrate --seed
php artisan serve

Create a career and walk around the training campus with WASD or arrow keys. Visit the academy and training pitch. Training is saved in SQLite and raises the selected attribute. Seed data imports the existing game leagues and clubs and adds fictional squad and academy players.

## Temporary public demo

The `render.yaml` blueprint deploys the `PDHIL12` branch as a free Docker web service on Render. The demo uses an ephemeral SQLite database: career saves can reset when the free service restarts or redeploys. To create it, connect the public GitHub repository to Render and deploy the Blueprint.
