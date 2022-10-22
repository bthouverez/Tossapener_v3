<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;


    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */
    public static function writeDate($date, $type="long") {
        if(!$date) return null;
        #setlocale(LC_ALL, 'fr_FR');
        $d = new \DateTime($date);
        $imois = $d->format('n');
        $ijour = $d->format('w');
        $annee = $d->format('Y');
        $jour = $d->format('j');
        $JOURS = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $MOIS = ['', 'janvier', 'fevrier', 'mars', 'avril', 'mai', 'juin', 'juillet', 'aout', 'septembre', 'octobre', 'novembre', 'decembre'];
        if($type == "short")
            return $jour . ' '.substr($MOIS[$imois], 0, 3). ' ' . $annee;
        else
            return ucfirst($JOURS[$ijour]). ' ' . $jour . ' '.$MOIS[$imois]. ' ' . $annee;
        #return strftime('%A %e %B %Y', strtotime($date));
    }

    public static function b_writeDate($date, $type="long") {
        if(!$date) return null;
        $d = explode('-', $date);
        $m = array('', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre');
        $j = array('', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche');

        $timestamp = mktime(0, 0, 0, $d[1], $d[2], $d[0]); //Donne le timestamp correspondant à cette date
        $res = $d[2].' '.$m[intval($d[1])].' '.$d[0];
        if($type=="long") $res = $j[intval(date('N', $timestamp))].' '.$res;
        return $res;
    }

    public static function bornToday()
    {
        return Member::where('deceased', false)
            ->whereMonth('birth_date', date('m'))
            ->whereDay('birth_date', date('d'))
            ->get();
    }

    public function age()
    {
        $decede = $this->death_date != null OR date_create($this->birth_date)->format('%Y') < 1940;
        if(!$decede){
            $age = date_diff(date_create($this->birth_date), date_create(date('Y-m-d')))->format('%y');
            if ($age < 2)
                $age = (12 * $age + date_diff(date_create($this->birth_date), date_create(date('Y-m-d')))->format('%m')) . ' mois';
            else
                $age .= ' ans';
        }
        return $age;
    }

    public function age_deces()
    {
        if(isset($this->death_date)) {
            return date_diff(date_create($this->birth_date), date_create($this->death_date))->format('%y').' ans';
        }
        return null;
    }

    public function date_naissance($type="long") {
        return $this->writeDate($this->birth_date, $type);
    }

    public function date_deces($type="long") {
        return $this->writeDate($this->death_date, $type);
    }


    public function label() {
        return ucwords($this->firstname, '- ').' '.strtoupper(ucwords($this->lastname, '- '));
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function user()
    {
        return $this->hasOne(User::class, 'email', 'email');
    }

    public function parents()
    {
        // Get mother and father of current member through Childship table
        return $this->hasManyThrough(
            Member::class,
            Childship::class,
            'child_id',
            'id',
            'id',
            'parent_id'
        );
    }

    public function father()
    {
        // Get father of current member through Childship table
        return $this->hasOneThrough(
            Member::class,
            Childship::class,
            'child_id',
            'id',
            'id',
            'parent_id'

        )->whereSex(false);
    }

    public function mother()
    {
        // Get mother of current member through Childship table
        return $this->hasOneThrough(
            Member::class,
            Childship::class,
            'child_id',
            'id',
            'id',
            'parent_id'

        )->whereSex(true);
    }

    public function childs()
    {
        // Get children of current member through Childship table
        return $this->hasManyThrough(
            Member::class,
            Childship::class,
            'parent_id',
            'id',
            'id',
            'child_id'
        )->orderBy('birth_date');
    }


    public function partner()
    {
        $builder = $this->hasOneThrough(
                Member::class,
                Couple::class,
                'woman_id',
                'id',
                'id',
                'man_id'
            );
        if($builder->get()->first())
            return $builder;
        else
            return $this->hasOneThrough(
                Member::class,
                Couple::class,
                'man_id',
                'id',
                'id',
                'woman_id'
            );
    }


}
