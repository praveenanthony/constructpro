<?php

namespace App\Console;

use Exception;
use App\Models\Project;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            try {
                Log::info('Scheduled task running...');
                Project::markOverdue();
                Log::info('Scheduled task completed successfully.');
            } catch (Exception $e) {
                Log::error('Scheduled task error: ' . $e->getMessage());
            }
        })->everyMinute(); // or ->daily() for production
    }


    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
