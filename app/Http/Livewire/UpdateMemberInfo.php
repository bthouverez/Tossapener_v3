<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UpdateMemberInfo extends Component
{
    public $member;
    public $state = [
        'lastname' => '',
        'firstname' => '',
        'maiden_name' => '',
        'birth_date' => '',
        'work' => '',
        'address' => '',
        'phone' => '',

    ];

    public function mount()
    {
        $this->member = Auth::user()->member;
        $this->state = [
            'lastname' => ucwords($this->member->lastname),
            'firstname' => ucwords($this->member->firstname),
            'maiden_name' => ucwords($this->member->maiden_name),
            'birth_date' => $this->member->birth_date,
            'work' => ucwords($this->member->work),
            'address' => ucwords($this->member->address),
            'phone' => $this->member->phone,

        ];
    }

    public function updateInfo()
    {
        $this->member->lastname = $this->state['lastname'];
        $this->member->firstname = $this->state['firstname'];
        if($this->member->sex)
            $this->member->maiden_name = $this->state['maiden_name'];
        $this->member->birth_date = $this->state['birth_date'];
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
