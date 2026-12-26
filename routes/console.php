<?php

use Illuminate\Support\Facades\Schedule;

// Perintah artisan berbasis class berada di app/Console/Commands dan dimuat otomatis.
Schedule::command('simapel:fiscal-year:prepare')->dailyAt('00:10')->withoutOverlapping();
