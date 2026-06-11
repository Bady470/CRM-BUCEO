<?php

use App\Console\Commands\CheckMissingDocuments;
use App\Console\Commands\CheckOverduePayments;
use Illuminate\Support\Facades\Schedule;

Schedule::command('crm:check-overdue-payments')->dailyAt('08:00');
Schedule::command('crm:check-missing-documents')->dailyAt('08:30');
