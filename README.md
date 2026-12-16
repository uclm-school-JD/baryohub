# BaryoHub

**Barangay Information and Resident Services Management System**

![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white) ![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white) ![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-06B6D4?logo=tailwindcss&logoColor=white)

[Source code](https://github.com/uclm-school-JD/baryohub/tree/fix/full-system-review) · [Restoration pull request](https://github.com/uclm-school-JD/baryohub/pull/2) · [Automated checks](https://github.com/uclm-school-JD/baryohub/actions) · [Deployment guide](https://github.com/uclm-school-JD/baryohub/blob/fix/full-system-review/CAPSTONE_DEPLOYMENT.md)

BaryoHub is a web-based capstone project at the University of Cebu – Lapu-Lapu and Mandaue (UCLM). It aims to simplify barangay transactions in Cebu City by connecting residents, barangay staff, and administrators through a centralized digital portal.

> **Project status: Pre-release / under verification.** The current application is on the [`fix/full-system-review`](https://github.com/uclm-school-JD/baryohub/tree/fix/full-system-review) branch. The restoration is proposed in [pull request #2](https://github.com/uclm-school-JD/baryohub/pull/2). As of December 3, 2026, the most recently checked automated build/test run failed; a successful live Railway deployment has not been verified. Features below describe source-code implementation, not a guarantee of runtime readiness.

## Latest improvements

- New registrations are saved as pending approval in a single database write.
- Shared default account seeding has been removed; administrators are provisioned interactively.
- Document status changes are validated under a database lock; released and rejected requests cannot be reopened.
- Office status controls display permitted transitions, and notifications are generated on actual changes.
- Railway HTTPS proxy handling and automated Laravel/Vite checks have been added.
- The application restoration branch includes the main branch history and is available for review.

## Objectives

- Provide residents with convenient access to barangay services and document requests.
- Improve request tracking, account approval, and communication.
- Centralize resident records, barangay officials, and incident reports.
- Support administrative decision-making through statistics and downloadable reports.
- Restrict administrative functions to authorized accounts.

## System features

| Module | Features implemented in source code |
| --- | --- |
| Authentication | Registration, login, email verification, password reset, and basic profile management |
| Resident services | Document requests, reference numbers, status tracking, basic personal data sheet, and notifications |
| Document processing | Barangay clearance, certificate of residency, certificate of indigency; office request queue, filtering, and status updates |
| Administration | Dashboard statistics, resident account approval, resident search, staff access management, and barangay announcements |
| Resident records | Personal information, senior citizen counts based on birth date, and admin-managed indigent classification |
| Officials | Add and update barangay officials; activate or deactivate records |
| Incident reporting | Non-emergency reports, resident tracking, administrative review, and resolution |
| Analytics | Monthly document-request statistics and CSV export |
| Resident card | Printable prototype resident record card (not an official government-issued ID) |

Document request statuses: **Pending → In progress / Approved / Rejected → Ready for pickup → Released**. Status changes are validated server-side. Pending requests may move directly to ready for pickup; rejected and released requests are terminal.

## User roles

| Role | Access |
| --- | --- |
| Resident | Complete a basic personal data sheet, track personal requests, read announcements and notifications; approved residents can submit document requests and incident reports |
| Barangay staff | Process document requests through the office queue |
| Administrator | Manage staff privileges, resident approval and classifications, officials, incidents, reports, and announcements |

New registrations receive the resident role and require administrative approval for document and incident submissions. Existing accounts retain approved status when the new migration is applied.

## Role-specific dashboards

One login form uses the account role to select the default dashboard (an existing intended URL may be honored). Email verification and server-side authorization remain required.

| Role | Dashboard |
| --- | --- |
| Resident | `/dashboard` — personal request counts, notifications, personal data and resident services |
| Barangay staff | `/staff/dashboard` — office-wide document status counts and recent applications |
| Administrator | `/admin/dashboard` — resident approvals, staff counts, incident statistics and management links |

Visiting `/dashboard` as staff or administrator redirects to the correct workspace. Public registration creates resident accounts only. Provision a verified administrator using the documented Artisan command and assign staff through Manage staff access. Test with `php artisan test --filter=RoleDashboardTest`.

## Technology stack

| Layer | Technology |
| --- | --- |
| Frontend | Laravel Blade, Tailwind CSS, JavaScript, Vite |
| Backend | PHP 8.2+, Laravel 12 |
| Authentication | Laravel Breeze, Laravel authorization gates |
| Database | MySQL; SQLite in-memory for the configured test suite |
| Development | VS Code, XAMPP, Composer, Node.js, npm |
| Version control | Git and GitHub |
| Testing | PHPUnit / Laravel feature tests |
| Deployment | Railway (planned; live deployment not verified) |

**Note:** The framework is Laravel 12, as specified in `composer.json`, despite the older setup branch containing “laravel-13” in its name.

## System architecture

```mermaid
flowchart TD
    R[Resident portal] --> F[Blade / Tailwind / JavaScript]
    S[Staff portal] --> F
    A[Admin portal] --> F
    F --> L[Laravel routes, controllers and authorization]
    L --> D[(MySQL database)]
```

## Getting started (Windows / XAMPP)

### Prerequisites

Install Git, Composer, PHP 8.2 or later with the required PHP extensions (including PDO MySQL), Node.js with npm (use a Vite-compatible supported version), and MySQL. Start MySQL in XAMPP. Check that the terminal uses the intended PHP and Node installations:

```powershell
php -v
composer --version
node -v
npm.cmd -v
git --version
```

### 1. Clone the upgraded application

```powershell
cd C:\xampp\htdocs
git clone --branch fix/full-system-review https://github.com/uclm-school-JD/baryohub.git
cd baryohub
code .
```

If the repository is already cloned, first commit or stash local work, then run:

```powershell
git fetch origin
git switch fix/full-system-review
git pull origin fix/full-system-review
```

### 2. Install dependencies and configure the environment

```powershell
composer install
npm.cmd ci
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

For a new installation with an empty `APP_KEY`, run `php artisan key:generate`. Do not regenerate an existing production key.

### 3. Configure MySQL

Create a database named `baryohub_laravel` in phpMyAdmin by importing [`database/create-local-mysql.sql`](https://github.com/uclm-school-JD/baryohub/blob/fix/full-system-review/database/create-local-mysql.sql). Edit the local `.env` file:

```dotenv
APP_NAME=BaryoHub
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=baryohub_laravel
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log
```

Use your own local database credentials. Never commit the `.env` file or production secrets. Back up an existing database before migrating.

### 4. Migrate, build and run

```powershell
php artisan config:clear
php artisan migrate
php artisan baryohub:db-check
npm.cmd run build
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). Register a test account and verify its email. With the local log mailer, verification and password-reset links are written to `storage/logs/laravel.log`; configure SMTP for actual email delivery.

### 5. Create the first administrator

To create a new administrator directly in the configured MySQL database, run this interactive command once:

```powershell
php artisan baryohub:create-admin
```

Choose your own name, email and strong password (at least 12 characters, maximum 72 bytes). The password is hidden during entry and stored as a hash. The account is approved and marked email-verified by the trusted operator; no verification message is required. Duplicate emails are not overwritten.

If you already registered the account, use `php artisan baryohub:grant-admin your-email@example.test`. If you control the account and explicitly want to verify it from the terminal, append `--verify` and confirm the prompt. The existing password is preserved.

Sign in to `/admin/dashboard`. Assign staff through Staff management and approve resident accounts before testing document and incident submissions. Accounts persist across normal restarts and migrations; do not run destructive commands such as `migrate:fresh` against an active database. Local and Railway databases require separate provisioning.

## Testing and QA

```powershell
php artisan route:list
php artisan test
```

The repository includes feature tests for registration, profile, document requests, barangay announcements, role dashboards, administrator provisioning, and additional capstone modules (approval, access control, incident handling, printable card and CSV download). GitHub Actions is configured to run the frontend build and PHP feature tests on pushes and pull requests. The run for repair commit `acf2d0f` failed. Inspect the [Actions logs](https://github.com/uclm-school-JD/baryohub/actions), resolve failures, and rerun checks before merging or deploying. Manual QA remains pending.

Use fictional data to demonstrate the workflow:

1. Register, verify and complete the resident personal data sheet.
2. Sign in as administrator and approve the account.
3. Submit a document request as resident, process it as staff, and check tracking and notifications.
4. Submit a sample incident and resolve it as administrator.
5. Review resident statistics and officials; export a CSV and open it in Excel or Google Sheets.
6. Verify access control, input validation, mobile layout and all tests.

## Capstone task status

| Member / workstream | Status |
| --- | --- |
| Member 1 – Backend (Modules 6–7) | Core resident services and admin backend added; audit logs with date filtering and full staff account lifecycle remain incomplete |
| Member 2 – Frontend (Modules 6–7) | Resident and admin screens added; full PDS and persistent sidebar across all subpages remain incomplete; role-specific dashboard sidebars are implemented; responsive QA pending |
| Member 3 – Testing | Feature tests added; full coverage and passing test execution pending |
| Member 4 – QA and documentation | Guides added; manual QA, CSV compatibility checks and live deployment verification pending |

The original IT-ELEC school-queue assignments were adapted to the BaryoHub barangay-service context. Queue-specific TV display requirements are not represented as completed features.

## Documentation

- [Administrator guide](https://github.com/uclm-school-JD/baryohub/blob/fix/full-system-review/ADMIN_GUIDE.md)
- [Resident user guide](https://github.com/uclm-school-JD/baryohub/blob/fix/full-system-review/USER_GUIDE.md)
- [Demonstration and QA checklist](https://github.com/uclm-school-JD/baryohub/blob/fix/full-system-review/DEMO.md)
- [Deployment checklist](https://github.com/uclm-school-JD/baryohub/blob/fix/full-system-review/CAPSTONE_DEPLOYMENT.md)

## Deployment and privacy

Railway deployment configuration is included in [`railway.toml`](https://github.com/uclm-school-JD/baryohub/blob/fix/full-system-review/railway.toml), with automatic migrations and MySQL verification. Configure the web service with the correct application branch, MySQL service references, a stable APP_KEY, the actual HTTPS APP_URL, and production email settings. Follow the deployment checklist to configure the PHP runtime, database, HTTPS, application key, SMTP, public web root, asset build and migrations. No verified public live URL is currently documented. Deploy the repair branch only after its checks pass; if the restoration pull request has not been merged, do not deploy from the default main branch.

The system handles potentially sensitive resident information. Use fictional records for demonstrations. Before production use, establish authorized access, privacy and retention procedures, secure backups, and a security review. The incident module is not an emergency response service.

## Contribution workflow

Create a feature branch, make focused changes, run tests, and open a pull request for review. Do not commit credentials or real resident data.

```powershell
git switch fix/full-system-review
git pull origin fix/full-system-review
git switch -c feature/your-task
# Make and test your changes
git add .
git commit -m "Describe your change"
git push -u origin feature/your-task
```

## Release preparation (December 16, 2026)

This release candidate adds approved test fixtures, administrative audit logs with date filtering, staff creation and enable/disable controls, email password setup/reset links, released-document CSV, expanded profile fields and administrative navigation. Run migrations and the full suite; SMTP and live Railway QA remain required. See [FINAL_SUBMISSION.md](FINAL_SUBMISSION.md).

## Project status and final deliverables

- [x] GitHub repository and upgraded application branch
- [x] Core resident and administrative source code enhancements
- [x] Basic administrator, resident, demo and deployment guides
- [x] Additional automated test files and CI workflow
- [x] Targeted registration, account seeding, request workflow and HTTPS repairs
- [ ] Remaining feature gaps and full test coverage
- [ ] Resolve failing automated checks and verify passing tests
- [ ] Complete manual quality assurance
- [ ] Review and merge upgraded application into the default branch
- [ ] Successful Railway deployment and verified live link
- [ ] Final manuscript and presentation slides

---

**BaryoHub | BS Information Technology Capstone Project | UCLM**
