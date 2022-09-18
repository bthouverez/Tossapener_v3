<?php

namespace Database\Seeders;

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

            $this->call([
                BranchSeeder::class,
                MemberSeeder::class,
                CoupleSeeder::class,
                ChildshipSeeder::class,
            ]);

        }
    }
}
