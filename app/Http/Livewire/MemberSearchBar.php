<?php

namespace App\Http\Livewire;

use App\Models\Member;
use Livewire\Component;

class MemberSearchBar extends Component
{
    public $text;
    public $members;

    public function updatedText($value)
    {
        if($this->text == '') {
            $this->members = null;
            return;
        }
        $this->members = Member::where('firstname', 'LIKE', "$value%")
            ->orWhere('lastname', 'LIKE', "$value%")
            ->get();
        if(!$this->members->count()) {
            $this->members = [null];
        }
    }

    public function render()
    {
        return view('livewire.member-search-bar');
    }
}
