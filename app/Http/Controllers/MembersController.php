<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MembersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $members = Member::orderByRaw("branch_id, id")->get();
        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function show(Member $member)
    {
        $m = Member::where('id', $member->id)->first();
        $age = null;
        $age_deces = null;
        $decede = $m->death_date != null OR date_create($m->birth_date)->format('%Y') < 1940;
        if(!$m->decede){
            $age = date_diff(date_create($m->birth_date), date_create(date('Y-m-d')))->format('%y');
            if($age < 2)
                $age = (12*$age+date_diff(date_create($m->birth_date), date_create(date('Y-m-d')))->format('%m')).' mois';
            else
                $age.=' ans';
        }

        if(isset($m->death_date)) {
            $age_deces = date_diff(date_create($m->birth_date), date_create($m->death_date))->format('%y').' ans';
        }


//$parents = DB::table('membres')->join('parentes', 'membres.id', '=', 'parentes.enfant')->where('membres.id', $membre->id)->get();
//DB::table('membres m1')->join('membres m2', 'm2.id', '=', 'p.enfant')->join('parentes p', 'm1.id', '=', 'p.parent')->where('m1.id', $membre->id)->select('m1.id as m1id', 'm1.nom as m1nom', 'm1.prenom as m1prenom', 'm2.id as m2id', 'm2.nom as m2nom', 'm2.prenom as m2prenom')->get();


        //return view('membres.carte', compact('membre'));
        return view('members.show', [
            'member' => $m,
            'age' => $age,
            'age_deces' => $age_deces,
            // 'parents' => $parents,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function edit(Member $member)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Member $member)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function destroy(Member $member)
    {
        //
    }
}
