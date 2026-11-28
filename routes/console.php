<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('baryohub:grant-admin {email}', function (): int {
    $user = User::query()->where('email', Str::lower(trim($this->argument('email'))))->first();

    if ($user === null) {
        $this->error('No account matches that email address.');

        return 1;
    }

    $user->role = User::ROLE_ADMIN;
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
