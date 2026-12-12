# Architecture

John Track is a single Laravel application with a React and TypeScript frontend connected through Inertia. SQLite stores its data. React is a project learning goal, and the board provides practice with component boundaries, forms, interaction state, and accessible controls. The [README](README.md) defines the MVP and 1.0 scope.

## Application boundaries

| Component            | Responsibility                                                                                               |
| -------------------- | ------------------------------------------------------------------------------------------------------------ |
| Laravel              | Own routes, input validation, authentication, authorization, ticket rules, and database transactions.        |
| Inertia              | Deliver page data from Laravel and connect React navigation and form submissions to Laravel routes.          |
| React and TypeScript | Render the board and ticket forms, handle keyboard interaction, and show pending, success, and error states. |
| SQLite               | Store application data with versioned Laravel migrations and database constraints.                           |

The browser renders the React pages. Laravel is the source of truth for saved ticket data. Keep ticket rules on the server and use the React components for presentation and interaction. Serve the built frontend assets with the Laravel application.

## Data and workflow

- A board contains columns and tickets. The MVP exposes one board and establishes a stable display order for its three columns.
- A ticket belongs to a column and has a required title and an optional description. Its column determines its board status.
- Persist ticket ordering. When moving a ticket affects its column and position, save the changes together in one transaction. Version 1.0 adds user-controlled reordering within a column.
- Version 1.0 adds priority and archive state. Archived tickets stay available for restoration while active board views omit them.

## Deployment and access

Develop on the owner's workstation with a local database and development configuration. Run the production application on the homelab with persistent database storage and separate configuration and secrets.

Route traffic from the public HTTPS hostname through a reverse proxy to Laravel. The proxy handles TLS and certificate renewal. Keep the Laravel listener on the private side of the proxy. The proposed public hostname is `track.server-kicker.de`.

Provision one owner account and disable public registration. Use Laravel's session authentication with Fortify as the baseline. Require authentication on all board and ticket routes, including export when it ships. Use the framework's CSRF protections for writes, secure session cookies, and login rate limiting. Keep production debug output disabled.

## Non-functional requirements

| Area               | Acceptance criteria                                                                                                                                                              |
| ------------------ | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Access and privacy | From an external network, confirm that HTTPS works and that signed-out requests cannot read or modify ticket data. Keep ticket contents and credentials out of application logs. |
| Data integrity     | A failed save leaves the previous ticket state intact. Check migrations against a populated database and verify that moves persist across restarts.                              |
| Accessibility      | Complete the create, edit, and move flows with the keyboard. Give interactive controls visible focus and convey status in text.                                                  |
| Performance        | Measure initial board load and ticket moves with a representative dataset on the homelab. Set response-time targets once the expected board size and deployment are known.       |
| Recovery           | Before 1.0, store backups separately from the live database and restore one into a clean instance. Verify ticket contents, statuses, and ordering.                               |
| Maintainability    | Keep environment-specific configuration outside source control and document the 1.0 deployment and update procedure.                                                             |

The reverse proxy, account provisioning procedure, and backup schedule are deployment decisions to record once selected.
