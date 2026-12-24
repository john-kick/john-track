# John Track

John Track is a personal Kanban web application for capturing tickets and moving work from To do through In progress to Done. The MVP should be usable for real work. Version 1.0 should be dependable enough to use as the owner's everyday tracker.

The application currently renders the John Track home page. Development runs locally on the owner's workstation. Production will run on a homelab server and be reachable over the internet, with ticket data accessible to the owner after sign-in. `track.server-kicker.de` is the proposed production hostname.

## MVP

- Show one board with three columns named **To do**, **In progress**, and **Done**.
- Create, open, and edit tickets. Each ticket has a title, an optional description, and a status.
- Move tickets between columns with a keyboard-accessible control. Confirm a successful save and show a useful error when a save fails.
- Preserve tickets and their status across page reloads and application restarts.
- Give the owner a single account and require sign-in for all ticket access.

**Acceptance check.** From outside the home network, open the production HTTPS address in a signed-out browser and confirm that ticket data is inaccessible. Sign in, create and edit a ticket, move it using the keyboard, and confirm its content and status survive a browser reload and application restart. Use the board for a real set of tasks and capture anything that interrupts the workflow.

## Version 1.0

- Search ticket titles and descriptions, and filter by status and priority.
- Assign ticket priorities and reorder tickets within a column.
- Archive and restore tickets.
- Export tickets in a readable format.
- Document deployment and updates. Restore a production backup into a clean instance and verify ticket contents, statuses, and ordering.

Version 1.0 remains a single-user release. Multiple boards, customizable workflows, and multi-user features are candidates for later releases. General availability is a separate release decision.

## Project documentation

- [Roadmap](ROADMAP.md) tracks completed work and sequences the MVP and 1.0 releases.
- [Architecture](ARCHITECTURE.md) covers the application stack, deployment, and non-functional requirements.
- [Agent instructions](AGENTS.md) describe how AI tools help prioritize work, define tasks, and support implementation and review.

## Quick Start

### Requirements

- PHP 8.5.x with these extensions enabled for the command-line PHP:
  - **Application runtime:** `ctype`, `fileinfo`, `filter`, `hash`, `iconv`, `json`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_sqlite`, `session`, and `tokenizer`.
  - **Local development and tests:** `dom`, `libxml`, `phar`, `reflection`, `simplexml`, `xml`, and `xmlwriter` in addition to the runtime extensions.
  - The application uses SQLite by default, so `pdo_sqlite` is required even though it is not declared as a Composer package requirement. Extensions such as `curl`, `intl`, `gd`, `gmp`, `pcntl`, `posix`, and `redis` are optional for features that this project does not enable by default.
- Composer 2.x. Use a current Composer 2 release; the Debian/Ubuntu Composer 2.2 package is too old for PHP 8.5 and emits deprecation notices during installation.
- Node.js 22.x, version 22.18.0 or later, with npm.
- Git and an SSH key configured for GitHub if you use the clone command below.

On Debian or Ubuntu with the PHP 8.5 packages installed, enable the extensions needed by
the application and its test tools with:

```bash
sudo apt-get update
sudo apt-get install --reinstall php8.5-cli php8.5-common php8.5-sqlite3 php8.5-mbstring php8.5-xml
sudo phpenmod -v 8.5 -s cli mbstring pdo_sqlite
```

If PHP still reports `Module "fileinfo" is already loaded`, `Module "sqlite3" is
already loaded`, or an `undefined symbol: pdo_dbh_ce` warning, remove the duplicate
manual extension lines from `/etc/php/8.5/cli/php.ini`. Comment out these lines if they
are present, leaving the package-managed files in `/etc/php/8.5/cli/conf.d/` enabled:

```ini
; extension=fileinfo
; extension=pdo_sqlite
; extension=sqlite3
```

Use `sudoedit /etc/php/8.5/cli/php.ini` to make the change, then verify the CLI has one
SQLite PDO driver and no startup warnings:

```bash
php -m | grep -E 'fileinfo|mbstring|PDO|pdo_sqlite|sqlite3|xml'
php --ri pdo_sqlite
```

If `composer --version` reports an old distribution package such as 2.2.x, install the
current Composer release in your user-local bin directory:

```bash
mkdir -p ~/.local/bin
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php --install-dir="$HOME/.local/bin" --filename=composer
rm composer-setup.php
export PATH="$HOME/.local/bin:$PATH"
composer --version
```

Add `~/.local/bin` to your shell's `PATH` permanently if the new `composer` command is
not available in new terminals.

Open a new shell, then confirm the important modules are loaded:

```bash
php -m | grep -E 'ctype|fileinfo|mbstring|pdo_sqlite|xml'
```

The Docker image is another easy setup option, but the Dockerfile must install the PHP
extensions before running Composer. Add this after the `FROM php:8.5-fpm-bookworm AS build`
stage begins if you use that workflow:

```dockerfile
RUN docker-php-ext-install mbstring pdo_sqlite
```

```bash
php --version
php --ri pdo_sqlite
composer --version
node --version
npm --version
```

### Checkout

Clone the repository and run the remaining commands from its root directory.

```bash
git clone git@github.com:john-kick/john-track.git
cd john-track
```

### Install dependencies and initialize SQLite

Install the PHP and frontend dependencies from the committed lockfiles.

```bash
composer install
npm ci
```

Create the local environment file. On Windows PowerShell, use `Copy-Item .env.example .env`.

```bash
cp .env.example .env
```

The environment template selects SQLite. Generate an application key, create the database file, and run the migrations.

```bash
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
```

### Create the owner

Run the Laravel `create:owner` command and enter the required information.

```bash
php artisan create:owner
```

### Start the app

Run the Laravel server in one terminal.

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Run the frontend development server in a second terminal from the same directory.

```bash
npm run dev
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in a browser. The page should display **John Track**.

### Verify the setup

Stop both development servers with Ctrl+C, then run the Laravel tests, TypeScript check, and frontend production build.

```bash
php artisan test
npm run types:check
npm run build
```

The Laravel tests use an in-memory SQLite database configured in `phpunit.xml`. Your local database is stored in `database/database.sqlite`.

Check that setup and verification left the checkout clean.

```bash
git status --porcelain --untracked-files=all
```

The command should print nothing when you follow these steps from a fresh checkout.

## Run locally with Docker

Run these commands from the root of a fresh checkout. The image includes PHP, Composer dependencies, and compiled frontend assets, so Docker handles the build and serves the app directly.

### Prerequisites

Install Docker with the Buildx plugin. If you use the optional Compose workflow, install the Compose plugin too. See the [Docker installation guide](https://docs.docker.com/engine/install/), [Buildx setup](https://github.com/docker/buildx#installing), and [Compose installation guide](https://docs.docker.com/compose/install/).

```bash
docker version
docker buildx version
```

### Build the image

```bash
docker build -t john-track:local .
```

### Prepare runtime settings

On the first run, generate a Laravel application key using the image and save it with the local runtime settings in `.env.docker`. Reuse this Git-ignored file on subsequent runs.

```bash
app_key=$(docker run --rm --entrypoint php john-track:local artisan key:generate --show --no-ansi) &&
cat > .env.docker <<EOF
APP_NAME=John Track
APP_ENV=local
APP_KEY=$app_key
APP_DEBUG=false
APP_URL=http://127.0.0.1:8080
DB_CONNECTION=sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
EOF
```

### Start the container

Publish the HTTP port on localhost.

```bash
docker run --detach --rm --name john-track \
  --env-file .env.docker \
  --publish 127.0.0.1:8080:8080 \
  john-track:local
```

If port 8080 is in use, change the host port in the publish mapping and use the same port in `APP_URL` and the browser.

#### Optional Docker Compose workflow

To start the container with Compose instead, use the following configuration in a local `docker-compose.yaml`. Git ignores this file.

```yaml
services:
  app:
    container_name: john-track
    image: john-track:local
    env_file: .env.docker
    ports:
      - "127.0.0.1:8080:8080"
```

```bash
docker compose up --detach
```

### Verify the container

Open [http://127.0.0.1:8080](http://127.0.0.1:8080) in a browser. The page should display the **John Track** heading. The browser's Network tab should show the compiled JavaScript and CSS loading from the same address.

Run a query against an in-memory SQLite database inside the running container. The command should print `1`.

```bash
docker exec john-track php -r '$db = new PDO("sqlite::memory:"); echo $db->query("SELECT 1")->fetchColumn(), PHP_EOL;'
```

### Stop the container

For `docker run`, stop the container. Docker removes it automatically because it was started with `--rm`.

```bash
docker stop john-track
```

For Compose, stop and remove the container and its network.

```bash
docker compose down
```

Check that the procedure left the checkout clean. From a fresh checkout, this command should print nothing.

```bash
git status --porcelain --untracked-files=all
```
