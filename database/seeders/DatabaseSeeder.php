<?php

namespace Database\Seeders;

use App\Models\BirthdayNotification;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if(env('APP_DEMO')) {
            $this->call([DemoSeeder::class]);
        } else {
            $user = new User();
            $user->name = "Zab";
            $user->email = "bastien.thouverez@gmail.com";
            $user->password = Hash::make(env('DB_PASSWORD'));
            $user->save();

            $user = new User();
            $user->name = "Yuli";
            $user->email = "marion.beche@gmail.com";
            $user->password = Hash::make(env('DB_PASSWORD'));
            $user->save();

            $notifs = new BirthdayNotification();
            $notifs->user_id = 1;
            $notifs->email = true;
            $notifs->sms = false;
            $notifs->atuyer = false;
            $notifs->dhers = true;
            $notifs->guigard = true;
            $notifs->paulandre = false;
            $notifs->henri = false;
            $notifs->save();


            $this->call([
                BranchSeeder::class,
                MemberSeeder::class,
                CoupleSeeder::class,
                ChildshipSeeder::class,
            ]);


            $m = new Member();
            $m->firstname = 'Bob';
            $m->lastname = 'Yski';
            $m->sex = 0;
            $m->deceased = false;
            $m->birth_date = date('2019-m-d');
            $m->branch_id = 3;
            $m->save();

            $m = new Member();
            $m->firstname = 'Bob';
            $m->lastname = 'Ysnow';
            $m->sex = 0;
            $m->deceased = false;
            $m->birth_date = date('1995-m-d');
            $m->branch_id = 4;
            $m->save();

            $m = new Member();
            $m->firstname = 'Bob';
            $m->lastname = 'Yluge';
            $m->sex = 0;
            $m->deceased = false;
            $m->birth_date = date('2002-m-d');
            $m->branch_id = 5;
            $m->save();

        }
    }
}
