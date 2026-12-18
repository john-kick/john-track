# John Track

John Track is a personal Kanban web application for capturing tickets and moving work from To do through In progress to Done. The MVP should be usable for real work. Version 1.0 should be dependable enough to use as the owner's everyday tracker.

The repository is in the planning stage. Development runs locally on the owner's workstation. Production will run on a homelab server and be reachable over the internet, with ticket data accessible to the owner after sign-in. `track.server-kicker.de` is the proposed production hostname.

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

- [Architecture](ARCHITECTURE.md) covers the application stack, deployment, and non-functional requirements.
- [Agent instructions](AGENTS.md) describe how AI tools help prioritize work, define tasks, and support implementation and review.

## Quick Start

### Requirements

- PHP 8.5.x with the `pdo_sqlite` extension enabled for the command-line PHP.
- Composer 2.x.
- Node.js 22.x, version 22.18.0 or later, with npm.
- Git and an SSH key configured for GitHub if you use the clone command below.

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
