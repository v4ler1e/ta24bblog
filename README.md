# BLOG

A Laravel 13 practice project with Blade, Breeze, Tailwind CSS, and daisyUI. The home page shows posts generated with Faker. The `/buttons` page demonstrates the Bootstrap primary button styles using Tailwind utility classes.

## 1. Install the tools

- Install [Git for Windows](https://gitforwindows.org/) and open Git Bash.
- Install [VS Code](https://code.visualstudio.com/download).
- Install PHP 8.5 from PowerShell with `winget install --id PHP.PHP.8.5 -e`, then install [Composer 2](https://getcomposer.org/download/) using the Windows installer.
- Install [Node.js LTS](https://nodejs.org/en/download) for Vite and the development launcher. Install [Bun](https://bun.sh/docs/installation) using the Windows instructions.
- Install [Docker Desktop](https://docs.docker.com/desktop/setup/install/windows-install/) and start it if you want to use MariaDB.

Open a new Git Bash window and check the tools.

```bash
git --version
php -v
composer --version
node -v
bun --version
```

## 2. Enable the PHP extensions

Run `php --ini`. Open the file shown under **Loaded Configuration File** in VS Code. Find the extension lines below and remove the leading semicolons. Use `pdo_mysql` for MariaDB and `pdo_sqlite` for SQLite.

```ini
extension=fileinfo
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

Save the file and run `php -m` to confirm that the extensions are listed.

## 3. Clone the repository

Clone the project in Git Bash.

```bash
git clone https://github.com/v4ler1e/ta24bblog.git
cd ta24bblog
code .
```

## 4. Install project dependencies and generate the app key

```bash
composer install
bun install
cp .env.example .env
php artisan key:generate
```

You can use `npm ci` in place of `bun install` to install from the committed npm lockfile.

## 5. Set up MariaDB

Set these values in `.env`. The Compose service uses port 33062 on the local machine and these credentials are for local development.

```dotenv
APP_NAME=BLOG
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=33062
DB_DATABASE=blog
DB_USERNAME=blog
DB_PASSWORD=blog-local
```

```bash
docker compose up -d --wait
php artisan migrate
php artisan db:seed
```

For SQLite, keep `DB_CONNECTION=sqlite` in `.env` and use the following commands in place of the MariaDB steps.

```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

## 6. Run the application

```bash
composer run dev
```

Open [http://localhost:8000](http://localhost:8000) for the blog, [http://localhost:8000/buttons](http://localhost:8000/buttons) for the button exercise, or use the navigation to register or log in. Press Ctrl+C to stop the development server. Run `docker compose stop` to stop the MariaDB container while keeping its data.

Run `php artisan test` to check the application and `npm run build` to compile the front-end assets for a production build.
