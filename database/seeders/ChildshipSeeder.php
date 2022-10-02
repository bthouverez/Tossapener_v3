<?php

namespace Database\Seeders;

use App\Models\Childship;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChildshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('childships')->delete();

        $c = new Childship();
        $c->parent_id = 2;
        $c->child_id = 4;
        $c->save();

        $c = new Childship();
        $c->parent_id = 2;
        $c->child_id = 6;
        $c->save();

        $c = new Childship();
        $c->parent_id = 2;
        $c->child_id = 8;
        $c->save();

        $c = new Childship();
        $c->parent_id = 2;
        $c->child_id = 9;
        $c->save();

        $c = new Childship();
        $c->parent_id = 2;
        $c->child_id = 11;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 13;
        $c->save();

        $c = new Childship();
        $c->parent_id = 15;
        $c->child_id = 17;
        $c->save();

        $c = new Childship();
        $c->parent_id = 15;
        $c->child_id = 18;
        $c->save();

        $c = new Childship();
        $c->parent_id = 15;
        $c->child_id = 19;
        $c->save();

        $c = new Childship();
        $c->parent_id = 22;
        $c->child_id = 23;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 25;
        $c->save();

        $c = new Childship();
        $c->parent_id = 26;
        $c->child_id = 27;
        $c->save();

        $c = new Childship();
        $c->parent_id = 27;
        $c->child_id = 29;
        $c->save();

        $c = new Childship();
        $c->parent_id = 26;
        $c->child_id = 30;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 31;
        $c->save();

        $c = new Childship();
        $c->parent_id = 32;
        $c->child_id = 33;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 34;
        $c->save();

        $c = new Childship();
        $c->parent_id = 35;
        $c->child_id = 38;
        $c->save();

        $c = new Childship();
        $c->parent_id = 35;
        $c->child_id = 39;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 40;
        $c->save();

        $c = new Childship();
        $c->parent_id = 40;
        $c->child_id = 42;
        $c->save();

        $c = new Childship();
        $c->parent_id = 40;
        $c->child_id = 44;
        $c->save();

        $c = new Childship();
        $c->parent_id = 40;
        $c->child_id = 45;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 46;
        $c->save();

        $c = new Childship();
        $c->parent_id = 47;
        $c->child_id = 49;
        $c->save();

        $c = new Childship();
        $c->parent_id = 47;
        $c->child_id = 50;
        $c->save();

        $c = new Childship();
        $c->parent_id = 47;
        $c->child_id = 51;
        $c->save();

        $c = new Childship();
        $c->parent_id = 6;
        $c->child_id = 52;
        $c->save();

        $c = new Childship();
        $c->parent_id = 52;
        $c->child_id = 54;
        $c->save();

        $c = new Childship();
        $c->parent_id = 52;
        $c->child_id = 55;
        $c->save();

        $c = new Childship();
        $c->parent_id = 6;
        $c->child_id = 58;
        $c->save();

        $c = new Childship();
        $c->parent_id = 58;
        $c->child_id = 61;
        $c->save();

        $c = new Childship();
        $c->parent_id = 58;
        $c->child_id = 62;
        $c->save();

        $c = new Childship();
        $c->parent_id = 58;
        $c->child_id = 63;
        $c->save();

        $c = new Childship();
        $c->parent_id = 58;
        $c->child_id = 64;
        $c->save();

        $c = new Childship();
        $c->parent_id = 6;
        $c->child_id = 66;
        $c->save();

        $c = new Childship();
        $c->parent_id = 6;
        $c->child_id = 69;
        $c->save();

        $c = new Childship();
        $c->parent_id = 68;
        $c->child_id = 70;
        $c->save();

        $c = new Childship();
        $c->parent_id = 68;
        $c->child_id = 71;
        $c->save();

        $c = new Childship();
        $c->parent_id = 62;
        $c->child_id = 73;
        $c->save();

        $c = new Childship();
        $c->parent_id = 8;
        $c->child_id = 74;
        $c->save();

        $c = new Childship();
        $c->parent_id = 8;
        $c->child_id = 77;
        $c->save();

        $c = new Childship();
        $c->parent_id = 74;
        $c->child_id = 79;
        $c->save();

        $c = new Childship();
        $c->parent_id = 79;
        $c->child_id = 80;
        $c->save();

        $c = new Childship();
        $c->parent_id = 79;
        $c->child_id = 81;
        $c->save();

        $c = new Childship();
        $c->parent_id = 74;
        $c->child_id = 82;
        $c->save();

        $c = new Childship();
        $c->parent_id = 74;
        $c->child_id = 84;
        $c->save();

        $c = new Childship();
        $c->parent_id = 77;
        $c->child_id = 85;
        $c->save();

        $c = new Childship();
        $c->parent_id = 77;
        $c->child_id = 87;
        $c->save();

        $c = new Childship();
        $c->parent_id = 77;
        $c->child_id = 88;
        $c->save();

        $c = new Childship();
        $c->parent_id = 89;
        $c->child_id = 96;
        $c->save();

        $c = new Childship();
        $c->parent_id = 97;
        $c->child_id = 99;
        $c->save();

        $c = new Childship();
        $c->parent_id = 97;
        $c->child_id = 100;
        $c->save();

        $c = new Childship();
        $c->parent_id = 89;
        $c->child_id = 101;
        $c->save();

        $c = new Childship();
        $c->parent_id = 91;
        $c->child_id = 102;
        $c->save();

        $c = new Childship();
        $c->parent_id = 91;
        $c->child_id = 103;
        $c->save();

        $c = new Childship();
        $c->parent_id = 91;
        $c->child_id = 104;
        $c->save();

        $c = new Childship();
        $c->parent_id = 106;
        $c->child_id = 107;
        $c->save();

        $c = new Childship();
        $c->parent_id = 106;
        $c->child_id = 108;
        $c->save();

        $c = new Childship();
        $c->parent_id = 106;
        $c->child_id = 109;
        $c->save();

        $c = new Childship();
        $c->parent_id = 95;
        $c->child_id = 110;
        $c->save();

        $c = new Childship();
        $c->parent_id = 95;
        $c->child_id = 111;
        $c->save();

        $c = new Childship();
        $c->parent_id = 1;
        $c->child_id = 4;
        $c->save();

        $c = new Childship();
        $c->parent_id = 1;
        $c->child_id = 6;
        $c->save();

        $c = new Childship();
        $c->parent_id = 1;
        $c->child_id = 8;
        $c->save();

        $c = new Childship();
        $c->parent_id = 1;
        $c->child_id = 9;
        $c->save();

        $c = new Childship();
        $c->parent_id = 1;
        $c->child_id = 11;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 13;
        $c->save();

        $c = new Childship();
        $c->parent_id = 13;
        $c->child_id = 15;
        $c->save();

        $c = new Childship();
        $c->parent_id = 16;
        $c->child_id = 17;
        $c->save();

        $c = new Childship();
        $c->parent_id = 16;
        $c->child_id = 18;
        $c->save();

        $c = new Childship();
        $c->parent_id = 16;
        $c->child_id = 19;
        $c->save();

        $c = new Childship();
        $c->parent_id = 13;
        $c->child_id = 20;
        $c->save();

        $c = new Childship();
        $c->parent_id = 13;
        $c->child_id = 21;
        $c->save();

        $c = new Childship();
        $c->parent_id = 21;
        $c->child_id = 23;
        $c->save();

        $c = new Childship();
        $c->parent_id = 13;
        $c->child_id = 24;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 25;
        $c->save();

        $c = new Childship();
        $c->parent_id = 25;
        $c->child_id = 27;
        $c->save();

        $c = new Childship();
        $c->parent_id = 28;
        $c->child_id = 29;
        $c->save();

        $c = new Childship();
        $c->parent_id = 25;
        $c->child_id = 30;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 31;
        $c->save();

        $c = new Childship();
        $c->parent_id = 31;
        $c->child_id = 33;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 34;
        $c->save();

        $c = new Childship();
        $c->parent_id = 34;
        $c->child_id = 36;
        $c->save();

        $c = new Childship();
        $c->parent_id = 34;
        $c->child_id = 37;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 40;
        $c->save();

        $c = new Childship();
        $c->parent_id = 41;
        $c->child_id = 42;
        $c->save();

        $c = new Childship();
        $c->parent_id = 41;
        $c->child_id = 44;
        $c->save();

        $c = new Childship();
        $c->parent_id = 41;
        $c->child_id = 45;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 46;
        $c->save();

        $c = new Childship();
        $c->parent_id = 46;
        $c->child_id = 49;
        $c->save();

        $c = new Childship();
        $c->parent_id = 46;
        $c->child_id = 50;
        $c->save();

        $c = new Childship();
        $c->parent_id = 46;
        $c->child_id = 51;
        $c->save();

        $c = new Childship();
        $c->parent_id = 5;
        $c->child_id = 52;
        $c->save();

        $c = new Childship();
        $c->parent_id = 53;
        $c->child_id = 54;
        $c->save();

        $c = new Childship();
        $c->parent_id = 53;
        $c->child_id = 55;
        $c->save();

        $c = new Childship();
        $c->parent_id = 5;
        $c->child_id = 58;
        $c->save();

        $c = new Childship();
        $c->parent_id = 59;
        $c->child_id = 61;
        $c->save();

        $c = new Childship();
        $c->parent_id = 59;
        $c->child_id = 62;
        $c->save();

        $c = new Childship();
        $c->parent_id = 60;
        $c->child_id = 63;
        $c->save();

        $c = new Childship();
        $c->parent_id = 60;
        $c->child_id = 64;
        $c->save();

        $c = new Childship();
        $c->parent_id = 5;
        $c->child_id = 66;
        $c->save();

        $c = new Childship();
        $c->parent_id = 5;
        $c->child_id = 69;
        $c->save();

        $c = new Childship();
        $c->parent_id = 69;
        $c->child_id = 70;
        $c->save();

        $c = new Childship();
        $c->parent_id = 69;
        $c->child_id = 71;
        $c->save();

        $c = new Childship();
        $c->parent_id = 65;
        $c->child_id = 73;
        $c->save();

        $c = new Childship();
        $c->parent_id = 7;
        $c->child_id = 74;
        $c->save();

        $c = new Childship();
        $c->parent_id = 7;
        $c->child_id = 77;
        $c->save();

        $c = new Childship();
        $c->parent_id = 75;
        $c->child_id = 79;
        $c->save();

        $c = new Childship();
        $c->parent_id = 78;
        $c->child_id = 80;
        $c->save();

        $c = new Childship();
        $c->parent_id = 78;
        $c->child_id = 81;
        $c->save();

        $c = new Childship();
        $c->parent_id = 75;
        $c->child_id = 82;
        $c->save();

        $c = new Childship();
        $c->parent_id = 75;
        $c->child_id = 84;
        $c->save();

        $c = new Childship();
        $c->parent_id = 76;
        $c->child_id = 85;
        $c->save();

        $c = new Childship();
        $c->parent_id = 76;
        $c->child_id = 87;
        $c->save();

        $c = new Childship();
        $c->parent_id = 76;
        $c->child_id = 88;
        $c->save();

        $c = new Childship();
        $c->parent_id = 98;
        $c->child_id = 99;
        $c->save();

        $c = new Childship();
        $c->parent_id = 98;
        $c->child_id = 100;
        $c->save();

        $c = new Childship();
        $c->parent_id = 92;
        $c->child_id = 102;
        $c->save();

        $c = new Childship();
        $c->parent_id = 92;
        $c->child_id = 103;
        $c->save();

        $c = new Childship();
        $c->parent_id = 92;
        $c->child_id = 104;
        $c->save();

        $c = new Childship();
        $c->parent_id = 105;
        $c->child_id = 107;
        $c->save();

        $c = new Childship();
        $c->parent_id = 105;
        $c->child_id = 108;
        $c->save();

        $c = new Childship();
        $c->parent_id = 105;
        $c->child_id = 109;
        $c->save();

        $c = new Childship();
        $c->parent_id = 94;
        $c->child_id = 110;
        $c->save();

        $c = new Childship();
        $c->parent_id = 94;
        $c->child_id = 111;
        $c->save();

        $c = new Childship();
        $c->parent_id = 61;
        $c->child_id = 137;
        $c->save();

        $c = new Childship();
        $c->parent_id = 72;
        $c->child_id = 137;
        $c->save();

        $c = new Childship();
        $c->parent_id = 9;
        $c->child_id = 89;
        $c->save();

        $c = new Childship();
        $c->parent_id = 10;
        $c->child_id = 89;
        $c->save();

        $c = new Childship();
        $c->parent_id = 9;
        $c->child_id = 90;
        $c->save();

        $c = new Childship();
        $c->parent_id = 10;
        $c->child_id = 90;
        $c->save();

        $c = new Childship();
        $c->parent_id = 9;
        $c->child_id = 92;
        $c->save();

        $c = new Childship();
        $c->parent_id = 10;
        $c->child_id = 92;
        $c->save();

        $c = new Childship();
        $c->parent_id = 9;
        $c->child_id = 106;
        $c->save();

        $c = new Childship();
        $c->parent_id = 10;
        $c->child_id = 106;
        $c->save();

        $c = new Childship();
        $c->parent_id = 9;
        $c->child_id = 93;
        $c->save();

        $c = new Childship();
        $c->parent_id = 10;
        $c->child_id = 93;
        $c->save();

        $c = new Childship();
        $c->parent_id = 9;
        $c->child_id = 94;
        $c->save();

        $c = new Childship();
        $c->parent_id = 10;
        $c->child_id = 94;
        $c->save();

        $c = new Childship();
        $c->parent_id = 89;
        $c->child_id = 97;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 112;
        $c->save();

        $c = new Childship();
        $c->parent_id = 12;
        $c->child_id = 112;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 113;
        $c->save();

        $c = new Childship();
        $c->parent_id = 12;
        $c->child_id = 113;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 129;
        $c->save();

        $c = new Childship();
        $c->parent_id = 12;
        $c->child_id = 129;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 116;
        $c->save();

        $c = new Childship();
        $c->parent_id = 12;
        $c->child_id = 116;
        $c->save();

        $c = new Childship();
        $c->parent_id = 112;
        $c->child_id = 117;
        $c->save();

        $c = new Childship();
        $c->parent_id = 114;
        $c->child_id = 117;
        $c->save();

        $c = new Childship();
        $c->parent_id = 112;
        $c->child_id = 119;
        $c->save();

        $c = new Childship();
        $c->parent_id = 114;
        $c->child_id = 119;
        $c->save();

        $c = new Childship();
        $c->parent_id = 114;
        $c->child_id = 121;
        $c->save();

        $c = new Childship();
        $c->parent_id = 112;
        $c->child_id = 121;
        $c->save();

        $c = new Childship();
        $c->parent_id = 119;
        $c->child_id = 120;
        $c->save();

        $c = new Childship();
        $c->parent_id = 130;
        $c->child_id = 120;
        $c->save();

        $c = new Childship();
        $c->parent_id = 113;
        $c->child_id = 123;
        $c->save();

        $c = new Childship();
        $c->parent_id = 128;
        $c->child_id = 123;
        $c->save();

        $c = new Childship();
        $c->parent_id = 113;
        $c->child_id = 124;
        $c->save();

        $c = new Childship();
        $c->parent_id = 128;
        $c->child_id = 124;
        $c->save();

        $c = new Childship();
        $c->parent_id = 46;
        $c->child_id = 48;
        $c->save();

        $c = new Childship();
        $c->parent_id = 47;
        $c->child_id = 48;
        $c->save();

        $c = new Childship();
        $c->parent_id = 55;
        $c->child_id = 138;
        $c->save();

        $c = new Childship();
        $c->parent_id = 56;
        $c->child_id = 138;
        $c->save();

        $c = new Childship();
        $c->parent_id = 117;
        $c->child_id = 118;
        $c->save();

        $c = new Childship();
        $c->parent_id = 139;
        $c->child_id = 118;
        $c->save();

        $c = new Childship();
        $c->parent_id = 121;
        $c->child_id = 141;
        $c->save();

        $c = new Childship();
        $c->parent_id = 140;
        $c->child_id = 141;
        $c->save();

        $c = new Childship();
        $c->parent_id = 112;
        $c->child_id = 122;
        $c->save();

        $c = new Childship();
        $c->parent_id = 115;
        $c->child_id = 122;
        $c->save();

        $c = new Childship();
        $c->parent_id = 123;
        $c->child_id = 143;
        $c->save();

        $c = new Childship();
        $c->parent_id = 142;
        $c->child_id = 143;
        $c->save();

        $c = new Childship();
        $c->parent_id = 129;
        $c->child_id = 125;
        $c->save();

        $c = new Childship();
        $c->parent_id = 145;
        $c->child_id = 125;
        $c->save();

        $c = new Childship();
        $c->parent_id = 116;
        $c->child_id = 126;
        $c->save();

        $c = new Childship();
        $c->parent_id = 146;
        $c->child_id = 126;
        $c->save();

        $c = new Childship();
        $c->parent_id = 116;
        $c->child_id = 127;
        $c->save();

        $c = new Childship();
        $c->parent_id = 146;
        $c->child_id = 127;
        $c->save();

        $c = new Childship();
        $c->parent_id = 85;
        $c->child_id = 150;
        $c->save();

        $c = new Childship();
        $c->parent_id = 86;
        $c->child_id = 150;
        $c->save();

        $c = new Childship();
        $c->parent_id = 85;
        $c->child_id = 151;
        $c->save();

        $c = new Childship();
        $c->parent_id = 86;
        $c->child_id = 151;
        $c->save();

        $c = new Childship();
        $c->parent_id = 87;
        $c->child_id = 152;
        $c->save();

        $c = new Childship();
        $c->parent_id = 136;
        $c->child_id = 152;
        $c->save();

        $c = new Childship();
        $c->parent_id = 79;
        $c->child_id = 147;
        $c->save();

        $c = new Childship();
        $c->parent_id = 78;
        $c->child_id = 147;
        $c->save();

        $c = new Childship();
        $c->parent_id = 82;
        $c->child_id = 148;
        $c->save();

        $c = new Childship();
        $c->parent_id = 83;
        $c->child_id = 148;
        $c->save();

        $c = new Childship();
        $c->parent_id = 82;
        $c->child_id = 149;
        $c->save();

        $c = new Childship();
        $c->parent_id = 83;
        $c->child_id = 149;
        $c->save();

        $c = new Childship();
        $c->parent_id = 62;
        $c->child_id = 153;
        $c->save();

        $c = new Childship();
        $c->parent_id = 65;
        $c->child_id = 153;
        $c->save();

        $c = new Childship();
        $c->parent_id = 155;
        $c->child_id = 15;
        $c->save();

        $c = new Childship();
        $c->parent_id = 155;
        $c->child_id = 20;
        $c->save();

        $c = new Childship();
        $c->parent_id = 155;
        $c->child_id = 21;
        $c->save();

        $c = new Childship();
        $c->parent_id = 155;
        $c->child_id = 24;
        $c->save();

        $c = new Childship();
        $c->parent_id = 21;
        $c->child_id = 158;
        $c->save();

        $c = new Childship();
        $c->parent_id = 22;
        $c->child_id = 158;
        $c->save();

        $c = new Childship();
        $c->parent_id = 24;
        $c->child_id = 159;
        $c->save();

        $c = new Childship();
        $c->parent_id = 157;
        $c->child_id = 159;
        $c->save();

        $c = new Childship();
        $c->parent_id = 27;
        $c->child_id = 160;
        $c->save();

        $c = new Childship();
        $c->parent_id = 28;
        $c->child_id = 160;
        $c->save();

        $c = new Childship();
        $c->parent_id = 42;
        $c->child_id = 163;
        $c->save();

        $c = new Childship();
        $c->parent_id = 43;
        $c->child_id = 163;
        $c->save();

        $c = new Childship();
        $c->parent_id = 101;
        $c->child_id = 167;
        $c->save();

        $c = new Childship();
        $c->parent_id = 166;
        $c->child_id = 167;
        $c->save();



    }
}
