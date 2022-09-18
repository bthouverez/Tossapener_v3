<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Childship extends Model
{
    use HasFactory;

    public static function generationCount()
    {
        $rene = Member::find(1);

        $successeurs = $rene->childs()->get();
        $nextSuccesseurs = new Collection();
        $nbGen = 1;
        while($successeurs->count() >= 1) {
            foreach($successeurs as $successeur) {
                $nextSuccesseurs = $nextSuccesseurs->merge($successeur->childs()->get());
            }
            $nbGen++;
            $successeurs = $nextSuccesseurs;
            $nextSuccesseurs = new Collection();
        }
        return $nbGen;
    }
}
