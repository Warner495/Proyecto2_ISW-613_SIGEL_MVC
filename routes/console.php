<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tarea programada: todos los días a las 7:00 (hora de America/Costa_Rica)
Schedule::command('prestamos:avisar-vencidos')->dailyAt('07:00');