<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UpdateMemberInfo extends Component
{
    public $member;
    public $state = [
        'work' => '',
        'address' => '',
        'phone' => '',

    ];

    public function mount()
    {
        $this->member = Auth::user()->member;
        $this->state = [
            'work' => $this->member->work,
            'address' => $this->member->address,
            'phone' => $this->member->phone,

        ];
    }

    public function updateInfo()
    {

        $this->member->work = $this->state['work'];
        $this->member->address = $this->state['address'];
        $this->member->phone = $this->state['phone'];
        $this->member->save();

        $this->emit('saved');
    }
    public function render()
    {
        return view('profile.update-member-info');
    }
}
