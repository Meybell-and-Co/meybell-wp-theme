# Meybell Framework — Development Workflow

## Authoritative Sources

- GitHub: Meybell-and-Co/meybell-wp-theme
- Local Git repository: authoritative working files
- WordPress Studio: exclusive local runtime environment
- Production: meybell.com

WordPress Studio accesses the development repository through
a directory junction. Do not maintain separate theme copies.

## Development Environment

Studio site: meybell-co
Active theme directory: meybell-wp-theme

Retain one standard WordPress theme as a troubleshooting fallback.

The former Local WP installation and imported theme backup
are legacy assets, not active development environments.

## Shared Assets

The shared typography library resides in:

Documents/Meybell Shared Assets/fonts

Preserve original font sources and licenses.
Deploy only required webfonts into individual projects.

## Working Conventions

- Use targeted PowerShell scripts for code modifications.
- Review staged changes before committing.
- Validate whitespace with git diff --cached --check.
- Keep commits small and purposeful.
- Never edit generated theme.json directly.
- Validate generated configuration with npm run validate.
- Test changes locally before deploying to production.

## Reconciliation Baseline — December 20, 2026

Verified:

- Repository and Studio directory junction are synchronized.
- Design token generation pipeline passes.
- Homepage renders successfully in Studio.
- All six bundled WOFF2 files return valid HTTP responses.
- Theme screenshot restored.
- Redundant Studio themes removed from the active installation.

Remaining acceptance checks:

- PHP CLI linting.
- Full navigation and standard-page testing.
- Editorial templates.
- Gutenberg visual parity.
- Responsive and accessibility testing.

These remain open until explicitly verified.

## Deferred Technical Improvements

- Reconcile CSS and JSON design token differences.
- Optimize font file sizes where justified.
- Expand the reusable component library.

Avoid delaying content production for speculative engineering.
