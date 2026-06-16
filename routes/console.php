<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule the Zoho CRM database sync command to run every 5 minutes by default
Schedule::command('zoho-crm-sdk:db-sync --interval=30 --with-subforms --trash --silent')->everyFiveMinutes();
