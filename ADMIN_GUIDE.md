# BaryoHub administrator guide

## Provision the administrator

Use the feature/capstone-completion branch, Laravel 12, PHP 8.2+, and a configured MySQL database. Start MySQL, run `php artisan migrate`, and run `php artisan baryohub:db-check`.

Run `php artisan baryohub:create-admin` once. Enter a name, email you control and private password of at least 12 characters (maximum 72 bytes), then confirm. Password entry is hidden. The new account is stored with role admin, approval status approved and a verification timestamp. Duplicate emails are not overwritten.

For an existing account, run `php artisan baryohub:grant-admin your-email@example.test` with its actual email. To mark an existing account verified as a trusted operator who controls the account, append `--verify` and confirm. This does not change its password. Never publish a password or seed a shared default administrator.

## Administrator workspace

Sign in at /login; the default destination is /admin/dashboard. Use the sidebar for Residents & approvals, Staff management, Barangay officials, Document queue, Incident records, Announcements and Analytics & reports.

Review resident records, approve or reject new accounts, classify indigent residents after independent eligibility verification, and manage officials. Senior counts use recorded birth dates. Open the office queue to process requests; choose the appropriate status and confirm with the resident before marking a document released. Review submitted incidents and update their status. Export document reports using Download CSV.

To assign staff: ask an authorized staff member to register and verify their email, then open Staff management and grant staff access. Their next login leads to /staff/dashboard. Only administrators can manage staff privileges.

## Persistence and safeguards

Accounts are stored in MySQL and survive restarts, normal migrations and source updates. Back up the database securely. Never run migrate:fresh or db:wipe against a database containing accounts or records you need. Provision an administrator separately in the Railway database from an authorized service terminal. Do not store credentials in GitHub.

Never use real resident information in public demos. Limit staff access, configure HTTPS, and establish authorized retention and incident handling procedures before production. The printable card is a prototype record, not an official barangay ID.
