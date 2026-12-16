<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('baryohub:grant-admin {email} {--verify : Mark the email verified after operator confirmation}', function (): int {
    $user = User::query()->where('email', Str::lower(trim($this->argument('email'))))->first();

    if ($user === null) {
        $this->error('No account matches that email address.');

        return 1;
    }

    if ($this->option('verify') && ! $this->confirm('Confirm you control this account and authorize marking its email verified?', false)) {
        $this->info('Cancelled. No account was changed.');
        return 1;
    }

    $user->role = User::ROLE_ADMIN;
    $user->approval_status = 'approved';
    if ($this->option('verify') && ! $user->hasVerifiedEmail()) {
        $user->email_verified_at = now();
    }
    $user->save();

    $this->info('Administrator access granted.');

    return 0;
})->purpose('Grant administrator access to an existing account');


Artisan::command('baryohub:db-check', function (): int {
    if (config('database.default') !== 'mysql') {
        $this->error('The active Laravel connection is not mysql. Check DB_CONNECTION and clear the configuration cache.');
        return 1;
    }

    if (! extension_loaded('pdo_mysql')) {
        $this->error('The PDO MySQL PHP extension is missing.');
        return 1;
    }

    try {
        $connection = \Illuminate\Support\Facades\DB::connection();
        $connection->selectOne('SELECT 1 AS connection_ok');
        $this->info('MySQL connection: OK');

        $tables = ['users', 'resident_profiles', 'barangay_officials', 'document_requests',
            'incident_reports', 'service_notifications', 'barangay_updates',
            'sessions', 'password_reset_tokens', 'migrations', 'cache', 'cache_locks',
            'jobs', 'job_batches', 'failed_jobs'];

        $missing = [];
        foreach ($tables as $table) {
            if (! $connection->getSchemaBuilder()->hasTable($table)) {
                $missing[] = $table;
            }
        }

        if ($missing !== []) {
            $this->error('Missing tables: '.implode(', ', $missing));
            $this->line('Run php artisan migrate, then repeat this check.');
            return 1;
        }

        $this->info('All expected BaryoHub database tables: OK');
        return 0;
    } catch (\Throwable $exception) {
        // Do not print raw connection exceptions, which may expose credentials.
        $this->error('MySQL check failed. Check the service, PDO driver, database name, host, port, credentials and permissions.');
        return 1;
    }
})->purpose('Verify the MySQL connection and required BaryoHub tables');


Artisan::command('baryohub:create-admin', function (): int {
    // In-memory SQLite is accepted only for isolated automated tests.
    $isolatedTest = app()->runningUnitTests()
        && config('database.default') === 'sqlite'
        && config('database.connections.sqlite.database') === ':memory:';
    if (config('database.default') !== 'mysql' && ! $isolatedTest) {
        $this->error('Select your persistent MySQL database before creating an administrator.');
        return 1;
    }

    $name = trim((string) $this->ask('Administrator name', 'BaryoHub Administrator'));
    $email = Str::lower(trim((string) $this->ask('Administrator email')));
    $identity = \Illuminate\Support\Facades\Validator::make(
        ['name' => $name, 'email' => $email],
        ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255']]
    );
    if ($identity->fails()) {
        $this->error('Enter a valid name and email address.');
        return 1;
    }

    try {
        $exists = User::query()->where('email', $email)->exists();
    } catch (\Throwable $exception) {
        $this->error('Unable to query accounts. Check database connectivity and migrations.');
        return 1;
    }

    if ($exists) {
        $this->error('An account with this email already exists. No existing account was changed.');
        $this->line('Use baryohub:grant-admin EMAIL for an existing account. Add --verify only if you control the account.');
        return 1;
    }

    $password = $this->secret('Choose a strong password (at least 12 characters)', false);
    $confirmation = $this->secret('Confirm password', false);
    $validation = \Illuminate\Support\Facades\Validator::make(
        ['password' => $password, 'password_confirmation' => $confirmation],
        ['password' => ['required', 'string', 'min:12', 'confirmed']]
    );
    if ($validation->fails() || strlen((string) $password) > 72) {
        $this->error('Passwords must match, be at least 12 characters, and be no more than 72 bytes.');
        return 1;
    }

    if (! $this->confirm('Create this verified administrator in the configured MySQL database?', false)) {
        $this->info('Cancelled. No account was created.');
        return 1;
    }

    try {
        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = $password; // User model hashes this attribute.
        $user->role = User::ROLE_ADMIN;
        $user->approval_status = 'approved';
        $user->email_verified_at = now(); // Trusted operator provisions this account.
        $user->save();
    } catch (\Throwable $exception) {
        $this->error('Unable to save the administrator. Check database connectivity, migrations and email uniqueness.');
        return 1;
    }

    $this->info($isolatedTest ? 'Administrator account created in the test database.' : 'Administrator account created and saved in MySQL.');
    $this->line('Sign in using the email and password you selected.');
    return 0;
})->purpose('Provision a verified administrator securely using interactive credentials');
