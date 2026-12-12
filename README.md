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

Start the Laravel application:

```bash
php artisan serve
```

In parallel, keep the React components updated:

```bash
npm run dev
```
