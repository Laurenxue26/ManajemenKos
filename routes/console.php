<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Generate invoice otomatis setiap tanggal 1 pukul 00.05
Schedule::command('innora:generate-monthly-invoices')
    ->monthlyOn(1, '00:05')
    ->withoutOverlapping();
