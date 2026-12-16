# BaryoHub demonstration and QA checklist

Use fictional test accounts and sample data only.

0. Run php artisan baryohub:db-check; create the administrator using php artisan baryohub:create-admin (or promote a controlled existing account). Use a separate resident and staff account; never share credentials.
1. Register a resident account and confirm immediate dashboard access without email verification.
2. Complete the personal data form and verify saved values.
3. Sign in as admin and approve the resident.
4. Submit a document request as resident; process it as staff; mark it ready and later released.
5. Check resident tracking and notifications.
6. Submit a non-emergency incident and resolve it as admin.
7. Demonstrate official management, resident statistics and CSV export.
8. Confirm each role opens its own dashboard after login. Check that residents cannot open staff or admin dashboards, staff cannot open admin pages, and residents cannot see other residents' requests. Sign out and back in to verify the administrator persists.
9. Run php artisan test (including RoleDashboardTest and AdminProvisioningTest), capture actual results and test mobile layout.
10. Verify the live deployment separately and record its URL.

Do not mark QA as passed until each check has actually been performed.

9. Create a fictional staff account and test email setup/reset with configured mail delivery, activation/deactivation, and access denial.
10. Filter audit logs by date; download the released-document CSV and verify that only released records appear.
11. Record desktop/mobile smoke-test results and production deployment URL separately. The automated suite passed 56 tests with 237 assertions on December 16, 2026.
