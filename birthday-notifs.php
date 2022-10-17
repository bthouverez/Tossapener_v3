<?php

use App\Mail\BirthdayNotifications;
use App\Models\BirthdayNotification;
use Illuminate\Support\Facades\Mail;

foreach (BirthdayNotification::all() as $notif) {
//    if($notif->birthdays->count()) {
        if($notif->email)
            Mail::to($notif->user->email)->send(new BirthdayNotifications($notif));
        if($notif->sms) {
            // envoyer SMS
        }
//    }
}
