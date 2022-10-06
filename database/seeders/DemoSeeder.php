<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Childship;
use App\Models\Couple;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('couples')->delete();
        DB::table('users')->delete();
        DB::table('branches')->delete();
        DB::table('members')->delete();
        DB::table('childships')->delete();

        $c = new Couple();
        $c->man_id = 1;
        $c->woman_id = 2;
        $c->save();

        $c = new Couple();
        $c->man_id = 3;
        $c->woman_id = 4;
        $c->save();

        $c = new Couple();
        $c->man_id = 10;
        $c->woman_id = 7;
        $c->save();

        $c = new Couple();
        $c->man_id = 8;
        $c->woman_id = 9;
        $c->save();

        $c = new Couple();
        $c->man_id = 14;
        $c->woman_id = 25;
        $c->save();

        $c = new Couple();
        $c->man_id = 18;
        $c->woman_id = 15;
        $c->save();

        $c = new Couple();
        $c->man_id = 20;
        $c->woman_id = 19;
        $c->save();

        $c = new Couple();
        $c->man_id = 22;
        $c->woman_id = 21;
        $c->save();



        $c = new Childship();
        $c->parent_id = 1;
        $c->child_id = 4;
        $c->save();

        $c = new Childship();
        $c->parent_id = 2;
        $c->child_id = 4;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 5;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 5;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 11;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 11;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 19;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 19;
        $c->save();

        $c = new Childship();
        $c->parent_id = 3;
        $c->child_id = 22;
        $c->save();

        $c = new Childship();
        $c->parent_id = 4;
        $c->child_id = 22;
        $c->save();

        $c = new Childship();
        $c->parent_id = 6;
        $c->child_id = 7;
        $c->save();

        $c = new Childship();
        $c->parent_id = 6;
        $c->child_id = 8;
        $c->save();

        $c = new Childship();
        $c->parent_id = 5;
        $c->child_id = 7;
        $c->save();

        $c = new Childship();
        $c->parent_id = 5;
        $c->child_id = 8;
        $c->save();

        $c = new Childship();
        $c->parent_id = 8;
        $c->child_id = 27;
        $c->save();

        $c = new Childship();
        $c->parent_id = 9;
        $c->child_id = 27;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 14;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 15;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 16;
        $c->save();

        $c = new Childship();
        $c->parent_id = 11;
        $c->child_id = 17;
        $c->save();

        $c = new Childship();
        $c->parent_id = 13;
        $c->child_id = 16;
        $c->save();

        $c = new Childship();
        $c->parent_id = 13;
        $c->child_id = 17;
        $c->save();

        $c = new Childship();
        $c->parent_id = 15;
        $c->child_id = 26;
        $c->save();

        $c = new Childship();
        $c->parent_id = 18;
        $c->child_id = 26;
        $c->save();

        $c = new Childship();
        $c->parent_id = 21;
        $c->child_id = 23;
        $c->save();

        $c = new Childship();
        $c->parent_id = 21;
        $c->child_id = 24;
        $c->save();

        $c = new Childship();
        $c->parent_id = 22;
        $c->child_id = 23;
        $c->save();

        $c = new Childship();
        $c->parent_id = 22;
        $c->child_id = 24;
        $c->save();



        $user = new User();
        $user->name = "Test";
        $user->email = "test@mail.fr";
        $user->password = Hash::make(env('DB_PASSWORD'));
        $user->save();

        $b = new Branch();
        $b->label = 'huet';
        $b->color = 'lightsalmon';
        $b->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'huet';
        $m->maiden_name = NULL;
        $m->firstname = 'pascal';
        $m->birth_date = '1901-04-13';
        $m->deceased = 1;
        $m->death_date = '1983-01-01';
        $m->picture = '../../demo/pascal_huet.jpg';
        $m->phone = NULL;
        $m->email = NULL;
        $m->work = 'Retraité';
        $m->address = NULL;
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'huet';
        $m->maiden_name = 'bugand';
        $m->firstname = 'pascale';
        $m->birth_date = '1901-10-19';
        $m->deceased = 1;
        $m->death_date = NULL;
        $m->picture = '../../demo/pascale_huet.jpg';
        $m->phone = NULL;
        $m->email = NULL;
        $m->work = NULL;
        $m->address = NULL;
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'durand';
        $m->maiden_name = NULL;
        $m->firstname = 'alain';
        $m->birth_date = '1930-03-26';
        $m->deceased = 1;
        $m->death_date = '2018-11-22';
        $m->picture = '../../demo/alain_durand.jpg';
        $m->phone = '0385381032';
        $m->email = NULL;
        $m->work = 'Médecin retraité';
        $m->address = 'Macon';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'durand';
        $m->maiden_name = 'huet';
        $m->firstname = 'nicole';
        $m->birth_date = '1929-07-19';
        $m->deceased = 1;
        $m->death_date = '2017-01-01';
        $m->picture = '../../demo/nicole_durand.jpg';
        $m->phone = NULL;
        $m->email = NULL;
        $m->work = NULL;
        $m->address = NULL;
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'durand';
        $m->maiden_name = 'durand';
        $m->firstname = 'jeanine';
        $m->birth_date = '1955-05-06';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/jeanine_durand.png';
        $m->phone = '066817974123';
        $m->email = 'jeanine.durand@mail.com';
        $m->work = 'Infirmière';
        $m->address = 'Lyon';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'sanchez';
        $m->maiden_name = NULL;
        $m->firstname = 'max';
        $m->birth_date = '1955-10-22';
        $m->deceased = 1;
        $m->death_date = '2018-09-22';
        $m->picture = '../../demo/max_sanchez.png';
        $m->phone = '066818456009';
        $m->email = 'max.sanchez@mail.com';
        $m->work = 'Anésthésiste';
        $m->address = 'Bourg-en-bresse (01)';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'sanchez';
        $m->maiden_name = 'sanchez';
        $m->firstname = 'marina';
        $m->birth_date = '1988-02-11';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/marina_sanchez.png';
        $m->phone = '06995376959';
        $m->email = 'marina.sanchez@mail.fr';
        $m->work = 'Technicienne';
        $m->address = 'Limonest (69)';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'sanchez';
        $m->maiden_name = NULL;
        $m->firstname = 'iker';
        $m->birth_date = '1990-07-31';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/sanchez_iker.png';
        $m->phone = '06654189719';
        $m->email = 'test@mail.fr';
        $m->work = 'Enseignant';
        $m->address = 'Bourg-en-bresse (01)';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'klein';
        $m->maiden_name = 'klein';
        $m->firstname = 'ramona';
        $m->birth_date = '1990-10-10';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/klein_ramona.png';
        $m->phone = '0628926059';
        $m->email = 'ramona.klein@mail.com';
        $m->work = 'Professeure des écoles';
        $m->address = 'Villeurbanne (69)';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'Tonmerrat';
        $m->maiden_name = NULL;
        $m->firstname = 'etienne';
        $m->birth_date = '1986-12-22';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/etienne_tonmerrat.png';
        $m->phone = '0660986518733';
        $m->email = 'etienne.tonmerrat@mail.fr';
        $m->work = 'Team Leader UCB';
        $m->address = 'Genève (Suisse)';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'Bernard';
        $m->maiden_name = 'durand';
        $m->firstname = 'Josianne';
        $m->birth_date = '1957-11-23';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/josianne_durand.png';
        $m->phone = '063045422633';
        $m->email = 'josianne.bernard69@mail.fr';
        $m->work = 'Enseignante en informatique';
        $m->address = 'Charnay';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'bernard';
        $m->maiden_name = NULL;
        $m->firstname = 'Pierre';
        $m->birth_date = '1959-01-01';
        $m->deceased = 1;
        $m->death_date = '1991-01-01';
        $m->picture = '../../demo/unset-m.jpg';
        $m->phone = NULL;
        $m->email = NULL;
        $m->work = NULL;
        $m->address = NULL;
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'girard';
        $m->maiden_name = NULL;
        $m->firstname = 'bruno';
        $m->birth_date = NULL;
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/bruno_girard.png';
        $m->phone = NULL;
        $m->email = NULL;
        $m->work = NULL;
        $m->address = NULL;
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'bernard';
        $m->maiden_name = NULL;
        $m->firstname = 'flavien';
        $m->birth_date = '1987-10-15';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/flavien_bernard.jpg';
        $m->phone = '0645465468621';
        $m->email = 'flav-benard@mail.com';
        $m->work = 'Charpentier';
        $m->address = 'Charnay';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'perrin';
        $m->maiden_name = 'bernard';
        $m->firstname = 'paloma';
        $m->birth_date = '1989-06-08';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/paloma_perrin.png';
        $m->phone = '066077172538';
        $m->email = 'paloma.69@mail.fr';
        $m->work = 'Aide soignante';
        $m->address = 'Lyon';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'girard';
        $m->maiden_name = 'girard';
        $m->firstname = 'syvlia';
        $m->birth_date = '1996-07-01';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/girard_sylvia.png';
        $m->phone = '062311947817';
        $m->email = 's.girard@mail.net';
        $m->work = 'Étudiante';
        $m->address = 'Charnay';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'girard';
        $m->maiden_name = NULL;
        $m->firstname = 'eric';
        $m->birth_date = '1994-12-12';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/eric_girard.png';
        $m->phone = NULL;
        $m->email = 'eric.girard@mail.com';
        $m->work = 'Voyageur';
        $m->address = 'Charnay';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'perrin';
        $m->maiden_name = NULL;
        $m->firstname = 'loan';
        $m->birth_date = '1989-10-11';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/bruno_girard.png';
        $m->phone = '0635780995';
        $m->email = 'loanperrin@mail.net';
        $m->work = 'Chargé de formations';
        $m->address = 'Charnay';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'morel';
        $m->maiden_name = 'durand';
        $m->firstname = 'fleur';
        $m->birth_date = '1960-03-18';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/fleur_morel.png';
        $m->phone = '067352977564';
        $m->email = 'fleur.durand@mail.fr';
        $m->work = 'Projectionniste';
        $m->address = 'Villeneuve';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'morel';
        $m->maiden_name = NULL;
        $m->firstname = 'tony';
        $m->birth_date = '1958-11-22';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/tony_morel.jpg';
        $m->phone = '0649465450896';
        $m->email = 'tony.morel@mail.fr';
        $m->work = 'Agent d\'accueil cinéma';
        $m->address = 'Villeneuve';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'paris';
        $m->maiden_name = 'paris';
        $m->firstname = 'jacqueline';
        $m->birth_date = '1961-07-05';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/unset-f.jpg';
        $m->phone = '0674446654592';
        $m->email = 'j.paris@mail.fr';
        $m->work = 'Journaliste';
        $m->address = 'Paris';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'durand';
        $m->maiden_name = NULL;
        $m->firstname = 'gregoire';
        $m->birth_date = '1963-03-09';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/sanchez_iker.png';
        $m->phone = '0627654371690';
        $m->email = 'g.durand@mail.com';
        $m->work = 'Journaliste';
        $m->address = 'Paris';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'durand';
        $m->maiden_name = 'durand';
        $m->firstname = 'lilou';
        $m->birth_date = '1995-04-10';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/lilou_durand.png';
        $m->phone = '061782619309';
        $m->email = 'liloulouise@mail.fr';
        $m->work = 'Étudiante';
        $m->address = 'Paris';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'durand';
        $m->maiden_name = NULL;
        $m->firstname = 'paul';
        $m->birth_date = '2000-02-13';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/paul_durand.png';
        $m->phone = '074350806327';
        $m->email = NULL;
        $m->work = 'Lycéen';
        $m->address = 'Paris';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'meyer';
        $m->maiden_name = 'meyer';
        $m->firstname = 'jeanne';
        $m->birth_date = '1989-06-22';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/unset-f.jpg';
        $m->phone = '069944646636';
        $m->email = NULL;
        $m->work = 'Estheticienne';
        $m->address = 'Charnay';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 0;
        $m->lastname = 'perrin';
        $m->maiden_name = NULL;
        $m->firstname = 'dylan';
        $m->birth_date = '2018-02-12';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/dylan_perrin.jpg';
        $m->phone = NULL;
        $m->email = NULL;
        $m->work = NULL;
        $m->address = 'Charnay';
        $m->branch_id = 1;
        $m->save();

        $m = new Member();
        $m->sex = 1;
        $m->lastname = 'sanchez';
        $m->maiden_name = NULL;
        $m->firstname = 'nova';
        $m->birth_date = '2020-01-13';
        $m->deceased = 0;
        $m->death_date = NULL;
        $m->picture = '../../demo/nova_sanchez.jpg';
        $m->phone = NULL;
        $m->email = NULL;
        $m->work = NULL;
        $m->address = 'Bourg-en-bresse';
        $m->branch_id = 1;
        $m->save();
    }
}
