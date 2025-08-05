<?php

namespace App\Console;
use App\models\Employee;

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
        // $schedule->command('inspire')->hourly();
        $schedule->call(function(){
            Employee::withTrashed()->where('status', 0)->restore();
        })->everyMinute(); // Example: Restore employees with status 0 daily

        // $schedule->command('delete:inactive-users')
        // ->before(function(){
        //     // Code to run before the command
        //})
        // ->after(function(){
        //     // Code to run after the command
        // })
        // ->onSuccess(function(){
        //     // Code to run on success
        // })
        // ->onFailure(function(){
        //     // Code to run on failure
        // })
        // ->everyMinute(); // Example: Run the command every minute
        // ->daily(); // Example: Run the command daily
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
