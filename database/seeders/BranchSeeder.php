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
        $b->color = 'lightgrey';
        $b->save();

        $b = new Branch();
        $b->label = 'atuyer';
        $b->color = 'white';
        $b->save();

        $b = new Branch();
        $b->label = 'dhers';
        $b->color = 'Crimson';
        $b->save();

        $b = new Branch();
        $b->label = 'guigard';
        $b->color = 'LimeGreen';
        $b->save();

        $b = new Branch();
        $b->label = 'paul-andré';
        $b->color = 'DodgerBlue';
        $b->save();

        $b = new Branch();
        $b->label = 'henri';
        $b->color = 'Gold';
        $b->save();
    }
}
