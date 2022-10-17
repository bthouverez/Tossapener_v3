<?php

namespace App\Console;

use App\Mail\BirthdayNotifications;
use App\Models\BirthdayNotification;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
//        $schedule->call(function() {
//            foreach (BirthdayNotification::all() as $notif) {
//                if($notif->birthdays->count()) {
//                    if($notif->email)
//                        Mail::to($notif->user->email)->send(new BirthdayNotifications($notif));
//                    if($notif->sms) {
//                        // envoyer SMS
//                    }
//                }
//            }
//        })->daily();
        $schedule->call(function() {
            foreach (BirthdayNotification::all() as $notif) {
                if($notif->email)
                    Mail::to($notif->user->email)->send(new BirthdayNotifications($notif));
            }
        })->everyTwoMinutes();

        // "hack"
        $this->scheduleRunsHourly($schedule);
    }

    // "hack"
    protected function scheduleRunsHourly(Schedule $schedule)
    {
        foreach ($schedule->events() as $event) {
            $event->expression = substr_replace($event->expression, '*', 0, 1);
        }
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
