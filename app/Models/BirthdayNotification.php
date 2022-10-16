<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BirthdayNotification extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function birthdays()
    {
        $branches = [];
        if($this->atuyer) $branches[] = 2;
        if($this->dhers) $branches[] = 3;
        if($this->guigard) $branches[] = 4;
        if($this->paulandre) $branches[] = 5;
        if($this->henri) $branches[] = 6;

        return
            Member::where('deceased', false)
            ->whereMonth('birth_date', date('m'))
            ->whereDay('birth_date', date('d'))
            ->whereIn('branch_id', $branches)
            ->get();
    }
}
