<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Scanner per 1 menit: cek berkas lokal pemberkasan yang belum tersinkron (maks 3x retry)
        // dan masukkan ke antrean hanya jika koneksi Google Drive aman
        $schedule->command('graduation:sync-drive')
            ->everyMinute()
            ->withoutOverlapping();

        // Hostinger-friendly queue worker: memproses antrean upload GDrive setiap menit via Cron
        $schedule->command('queue:work --stop-when-empty --max-time=50 --tries=3 --backoff=10')
            ->everyMinute()
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
