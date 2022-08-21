<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('branches')->delete();
        $b = new Branch();
        $b->label = 'passot';
        $b->color = 'white';
        $b->save();

        $b = new Branch();
        $b->label = 'atuyer';
        $b->color = 'moccasin';
        $b->save();

        $b = new Branch();
        $b->label = 'dhers';
        $b->color = 'lightsalmon';
        $b->save();

        $b = new Branch();
        $b->label = 'guigard';
        $b->color = 'lightgreen';
        $b->save();

        $b = new Branch();
        $b->label = 'paul-andré';
        $b->color = '#ffff80';
        $b->save();

        $b = new Branch();
        $b->label = 'henri';
        $b->color = 'lightblue';
        $b->save();
    }
}
