# John Track roadmap

The MVP gives the owner a board they can use for real work. Version 1.0 makes it dependable enough for everyday use. See the [README](README.md) for release scope and [Architecture](ARCHITECTURE.md) for technical constraints.

## Completed foundation

- The Laravel, Inertia, React, TypeScript, and SQLite scaffold runs locally and renders the John Track home page. [Initial project setup](https://github.com/john-kick/john-track/issues/1)
- Pull requests run Laravel tests, TypeScript checks, and the frontend production build. [Automated checks on pull requests](https://github.com/john-kick/john-track/issues/5)

## MVP — Use one board for real work

Build and run a container image of the existing home page first. Add the build to pull request CI as soon as it works locally. Registry publishing and the first Argo CD sync can then proceed alongside owner sign-in and the board data model.

| Work item | Depends on | Acceptance criteria |
| --- | --- | --- |
| Build and run the application image locally | Foundation | A documented command builds the image from a clean checkout using the committed lockfiles. The image includes Laravel, PHP with SQLite support, and compiled frontend assets. It starts with runtime configuration and renders the John Track home page. |
| Build the application image on pull requests | Local image build | A dedicated CI job builds the same image on each pull request and reports any build failure. The job runs without registry credentials. |
| Publish the application image | Image build in CI and registry choice | The publishing workflow pushes an image identified by its source commit. The homelab cluster can pull that image. |
| Deploy to Kubernetes through Argo CD | Published image | An Argo CD Application syncs version-controlled manifests into the homelab cluster and reports the deployment as healthy. The app uses one replica and stores SQLite on a persistent volume claim. Runtime secrets are supplied separately from the manifests. |
| Add owner sign-in | Foundation | The provisioned owner can sign in and out. Public registration is disabled. Signed-out requests cannot read or change board or ticket data. |
| Create the board and ticket schema | Foundation | Migrations initialize one board with **To do**, **In progress**, and **Done** in that order. Each ticket has a title, an optional description, and a persisted column and position. |
| Show the board and add ticket forms | Sign-in and schema | The owner can create, open, and edit tickets using the keyboard. Successful saves are confirmed in text. Invalid or failed saves show a useful message and preserve previously saved data. |
| Move tickets between columns | Board and ticket forms | A keyboard-accessible control moves a ticket to another column. The column and position save together, survive a reload, and remain intact if a later move fails. |
| Verify upgrades and persistent storage | Argo CD deployment and ticket workflow | Sync an image update that includes a database migration against an existing board. The app becomes ready after migrations succeed. Tickets, statuses, and ordering survive the update and a pod replacement. |
| Verify public access and use the board | Sign-in, ticket workflow, and Argo CD deployment | From outside the home network, verify HTTPS and confirm that signed-out requests cannot read or change tickets. Sign in, create and edit a ticket, move it with the keyboard, and verify the data survives a browser reload. Track a real set of tasks and record anything that interrupts the workflow. |

Start with one app replica and a rollout that stops the old instance before the new version migrates and serves traffic. This keeps the SQLite deployment simple and allows a brief interruption during upgrades. [Kubernetes deployment strategies](https://kubernetes.io/docs/concepts/workloads/controllers/deployment/#strategy)

Before deploying, confirm the image registry, Git repository and path for the deployment manifests, storage class, secret provisioning, and owner account provisioning. Before exposing the app publicly, confirm the ingress or reverse proxy, TLS setup, and hostname. The proposed hostname is `track.server-kicker.de`. [Argo CD declarative setup](https://argo-cd.readthedocs.io/en/stable/operator-manual/declarative-setup/#applications)

## Version 1.0 — Make the tracker dependable for daily use

Use the MVP trial to prioritize workflow fixes alongside these work items.

| Work item | Depends on | Acceptance criteria |
| --- | --- | --- |
| Add priority, search, and filters | MVP ticket workflow | The owner can set priority, search titles and descriptions, and filter by status and priority. Existing tickets remain usable after migration. |
| Reorder tickets within a column | Persisted positions from the MVP | The owner can reorder tickets within a column using the keyboard. The saved order survives a reload. |
| Archive and restore tickets | MVP ticket workflow | Archived tickets disappear from the active board. The owner can find and restore them with their saved content. |
| Export tickets | Priority and archive behavior | The owner can download a readable export. Signed-out requests cannot access it. |
| Document deployment and verify recovery | Homelab deployment and final 1.0 schema | The owner can follow the documented Kubernetes and Argo CD setup and update procedures. Restore a backup kept separately from the live database into a clean instance and verify ticket contents, statuses, and ordering. |

Choose the priority options, restored ticket placement, export format and archive coverage, and backup schedule before implementing the corresponding work.

## Later release candidates

Version 1.0 is a single-user release. Multiple boards, customizable workflows, and multi-user features are candidates for later releases. General availability is a separate release decision.
