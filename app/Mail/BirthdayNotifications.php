<?php

namespace App\Mail;

use App\Models\BirthdayNotification;
use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BirthdayNotifications extends Mailable
{
    use Queueable, SerializesModels;

    public $birthdays;
    public $notif;
    public $day;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(BirthdayNotification $n)
    {
        $this->notif = $n;
        $this->birthdays = $n->birthdays();

        $imois = date('n');
        $jour = date('j');
        $MOIS = ['', 'janvier', 'fevrier', 'mars', 'avril', 'mai', 'juin', 'juillet', 'aout', 'septembre', 'octobre', 'novembre', 'decembre'];
        $this->day = $jour . ' '.$MOIS[$imois];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject('Notification d\'anniversaires')
            ->view('emails.birthday-notifications');
    }
}
