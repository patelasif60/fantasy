<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')
        //          ->hourly();
        // The scheduler is started every 3 minutes, on the hour: a job only runs when its minute divides by 3
        // A run that hangs is stopped after 10 minutes, so its lock may not last longer than that
        $schedule->command('model:prune')->daily();

        // Football data from Sportmonks: matches being played, then late corrections, then squads and dates
        $schedule->command('import:sportmonks-stats')->everyThreeMinutes()->withoutOverlapping(10);
        $schedule->command('import:sportmonks-stats --days=7')->dailyAt('01:00')->withoutOverlapping(10);
        $schedule->command('import:sportmonks')->everySixHours(21)->withoutOverlapping(10);
        $schedule->command('report:invalid-formation-teams')->dailyAt('02:30');
        $schedule->command('report:invalid-supersub-teams')->dailyAt('03:00');
        //$schedule->command('send:crest_uploaded_reminder')->dailyAt('18:00');
        $schedule->command('update:supersub-to-lineup')->everyMinute()->withoutOverlapping(10);

        $schedule->command('customcupfixtures:generate')->dailyAt('01:00');
        $schedule->command('customcupfixtures:update')->dailyAt('01:06');
        $schedule->command('customcupfixtures:generate-next')->dailyAt('01:12');

        // $schedule->command('procupfixtures:generate-initial');
        //$schedule->command('procupfixtures:update')->dailyAt('01:00');
        //$schedule->command('procupfixtures:generate-next')->dailyAt('01:00');

        $schedule->command('championeuropa:generate-teams')->daily();
        $schedule->command('championeuropa:generate-fixtures')->daily();
        $schedule->command('championeuropa:update')->dailyAt('03:15');

        //$schedule->command('online-sealed-bids:round-start-email')->everyMinute();
        //$schedule->command('online-sealed-bids:process-round')->everyMinute();
        //$schedule->command('online-sealed-bids:deadline-approach-email')->everyMinute();
        //$schedule->command('online-sealed-bids:process-transfers-round')->everyMinute();
        $schedule->command('playerpoints:calculation')->dailyAt('04:00');
        $schedule->command('monthly:quota_reset')->monthlyOn(1, '00:00');

        $schedule->command('head-to-head-fixtures:update')->dailyAt('12:06');
        $schedule->command('calculate:team-ranking-points')->daily();

        $schedule->command('check:cmd-settings')->everyMinute()->withoutOverlapping(10);
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
