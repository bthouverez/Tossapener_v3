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

        $c = new Couple();
        $c->man_id = 117;
        $c->woman_id = 139;
        $c->save();

        $c = new Couple();
        $c->man_id = 140;
        $c->woman_id = 121;
        $c->save();

        $c = new Couple();
        $c->man_id = 112;
        $c->woman_id = 115;
        $c->save();

        $c = new Couple();
        $c->man_id = 123;
        $c->woman_id = 142;
        $c->save();

        $c = new Couple();
        $c->man_id = 144;
        $c->woman_id = 124;
        $c->save();

        $c = new Couple();
        $c->man_id = 116;
        $c->woman_id = 131;
        $c->save();

        $c = new Couple();
        $c->man_id = 136;
        $c->woman_id = 87;
        $c->save();

        $c = new Couple();
        $c->man_id = 64;
        $c->woman_id = 154;
        $c->save();

        $c = new Couple();
        $c->man_id = 13;
        $c->woman_id = 14;
        $c->save();

        $c = new Couple();
        $c->man_id = 15;
        $c->woman_id = 16;
        $c->save();

        // TODO FIXIT
        $c = new Couple();
        $c->man_id = 20;
        $c->woman_id = 156;
        $c->save();

        $c = new Couple();
        $c->man_id = 21;
        $c->woman_id = 22;
        $c->save();

        $c = new Couple();
        $c->man_id = 24;
        $c->woman_id = 157;
        $c->save();

        $c = new Couple();
        $c->man_id = 27;
        $c->woman_id = 28;
        $c->save();

        $c = new Couple();
        $c->man_id = 33;
        $c->woman_id = 161;
        $c->save();

        $c = new Couple();
        $c->man_id = 37;
        $c->woman_id = 162;
        $c->save();

        $c = new Couple();
        $c->man_id = 45;
        $c->woman_id = 164;
        $c->save();

        $c = new Couple();
        $c->man_id = 25;
        $c->woman_id = 26;
        $c->save();

        $c = new Couple();
        $c->man_id = 96;
        $c->woman_id = 165;
        $c->save();

        $c = new Couple();
        $c->man_id = 166;
        $c->woman_id = 101;
        $c->save();

        $c = new Couple();
        $c->man_id = 102;
        $c->woman_id = 168;
        $c->save();

        $c = new Couple();
        $c->man_id = 103;
        $c->woman_id = 169;
        $c->save();

        $c = new Couple();
        $c->man_id = 170;
        $c->woman_id = 104;
        $c->save();

        $c = new Couple();
        $c->man_id = 107;
        $c->woman_id = 171;
        $c->save();

        $c = new Couple();
        $c->man_id = 108;
        $c->woman_id = 172;
        $c->save();

    }
}
