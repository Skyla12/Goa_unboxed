# Goa Unboxed

Goa Unboxed is a heritage-focused web experience for exploring Goan culture through an interactive map, language practice, and a community hub.

## Features

- Interactive heritage map with curated locations.
- Konkani practice with quizzes and voice-friendly learning flows.
- Community hub for stories, photos, recipes, and events.
- Lightweight PHP API with MySQL storage for auth and community content.

## Tech Stack

- HTML, CSS, JavaScript
- PHP (API endpoints)
- MySQL/MariaDB

## Local Setup

1. Install PHP 8+ and MySQL/MariaDB.
2. Create a database named `goaunboxed` (or set env vars to point elsewhere).
3. Optional: set environment variables `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`.

### Option A: PHP Built-in Server

Start a local server from the project root:

```bash
php -S localhost:8000 -t .
```

Open the app in your browser:

- `http://localhost:8000/project.html`
- `http://localhost:8000/login.html`
- `http://localhost:8000/content.html`
- `http://localhost:8000/php/map.php`
- `http://localhost:8000/php/speak.php`

### Option B: XAMPP (Apache)

1. Copy the project into `C:\xampp\htdocs\goaunboxed`.
2. Start Apache in the XAMPP control panel.
3. Open the app:

- `http://localhost/goaunboxed/project.html`
- `http://localhost/goaunboxed/login.html`
- `http://localhost/goaunboxed/content.html`
- `http://localhost/goaunboxed/php/map.php`
- `http://localhost/goaunboxed/php/speak.php`

The API will create the `users` and `community_contributions` tables automatically on first use.

## Project Structure

- `api/` PHP API endpoints and CSV data sources.
- `css/` Stylesheets.
- `images/` Image assets.
- `js/` Front-end scripts.
- `php/` PHP-driven pages (map and language practice).
- `index.html` Quiz entry page.
- `project.html` Main landing page.

## Deployment

Deploy the project to any PHP-capable host (Apache, Nginx + PHP-FPM, or a managed PHP service). Be sure to configure the database environment variables on the server.

## License

MIT License. See `LICENSE`.
