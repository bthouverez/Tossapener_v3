<?php

namespace Database\Seeders;

use App\Models\Couple;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoupleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('couples')->delete();

        $c = new Couple();
        $c->man_id = 31;
        $c->woman_id = 32;
        $c->save();

        $c = new Couple();
        $c->man_id = 34;
        $c->woman_id = 35;
        $c->save();

        $c = new Couple();
        $c->man_id = 41;
        $c->woman_id = 40;
        $c->save();

        $c = new Couple();
        $c->man_id = 42;
        $c->woman_id = 43;
        $c->save();

        $c = new Couple();
        $c->man_id = 46;
        $c->woman_id = 47;
        $c->save();

        $c = new Couple();
        $c->man_id = 55;
        $c->woman_id = 56;
        $c->save();

        $c = new Couple();
        $c->man_id = 57;
        $c->woman_id = 54;
        $c->save();

        $c = new Couple();
        $c->man_id = 61;
        $c->woman_id = 72;
        $c->save();

        $c = new Couple();
        $c->man_id = 65;
        $c->woman_id = 62;
        $c->save();

        $c = new Couple();
        $c->man_id = 67;
        $c->woman_id = 66;
        $c->save();

        $c = new Couple();
        $c->man_id = 69;
        $c->woman_id = 68;
        $c->save();

        $c = new Couple();
        $c->man_id = 75;
        $c->woman_id = 74;
        $c->save();

        $c = new Couple();
        $c->man_id = 76;
        $c->woman_id = 77;
        $c->save();

        $c = new Couple();
        $c->man_id = 78;
        $c->woman_id = 79;
        $c->save();

        $c = new Couple();
        $c->man_id = 83;
        $c->woman_id = 82;
        $c->save();

        $c = new Couple();
        $c->man_id = 85;
        $c->woman_id = 86;
        $c->save();

        $c = new Couple();
        $c->man_id = 92;
        $c->woman_id = 91;
        $c->save();

        $c = new Couple();
        $c->man_id = 94;
        $c->woman_id = 95;
        $c->save();

        $c = new Couple();
        $c->man_id = 98;
        $c->woman_id = 97;
        $c->save();

        $c = new Couple();
        $c->man_id = 105;
        $c->woman_id = 106;
        $c->save();

        $c = new Couple();
        $c->man_id = 1;
        $c->woman_id = 2;
        $c->save();

        $c = new Couple();
        $c->man_id = 3;
        $c->woman_id = 4;
        $c->save();

        $c = new Couple();
        $c->man_id = 5;
        $c->woman_id = 6;
        $c->save();

        $c = new Couple();
        $c->man_id = 7;
        $c->woman_id = 8;
        $c->save();

        $c = new Couple();
        $c->man_id = 9;
        $c->woman_id = 10;
        $c->save();

        $c = new Couple();
        $c->man_id = 11;
        $c->woman_id = 12;
        $c->save();

        $c = new Couple();
        $c->man_id = 130;
        $c->woman_id = 119;
        $c->save();

        $c = new Couple();
        $c->man_id = 113;
        $c->woman_id = 128;
        $c->save();

    }
}
