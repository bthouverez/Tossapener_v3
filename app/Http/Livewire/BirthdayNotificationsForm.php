<?php

namespace App\Http\Livewire;

use App\Models\BirthdayNotification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BirthdayNotificationsForm extends Component
{
    public $notifications;
    public $email;
//    public $sms;
    public $atuyer;
    public $dhers;
    public $guigard;
    public $paulandre;
    public $henri;

    public function mount()
    {
        $this->notifications = Auth::user()->birthday_notifications ?: new BirthdayNotification;
        $this->email = $this->notifications->email;
//        $this->sms = $this->notifications->sms;
        $this->atuyer = $this->notifications->atuyer;
        $this->dhers = $this->notifications->dhers;
        $this->guigard = $this->notifications->guigard;
        $this->paulandre = $this->notifications->paulandre;
        $this->henri = $this->notifications->henri;
    }

    public function updateInfo()
    {
        $this->notifications->user_id = Auth::user()->id;
        $this->notifications->email = $this->email;
//        $this->notifications->sms = $this->sms;
        $this->notifications->atuyer = $this->atuyer;
        $this->notifications->dhers = $this->dhers;
        $this->notifications->guigard = $this->guigard;
        $this->notifications->paulandre = $this->paulandre;
        $this->notifications->henri = $this->henri;
        $this->notifications->save();
        $this->emit('saved');
    }
    public function render()
    {
        return view('profile.birthday-notifications-form');
    }
}
