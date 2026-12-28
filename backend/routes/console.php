<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('erapor:seed-if-empty', function () {
    if (\App\Models\User::count() === 0) {
        $this->call('db:seed', ['--force' => true]);
        $this->info('Database seeded successfully (was empty).');
    } else {
        $this->info('Database already has users; skipping seed.');
    }
})->purpose('Seed initial E-Rapor data only when the users table is empty');
