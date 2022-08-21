@extends('layouts.main')

@section('title', $member->label())

@section('content')
    <div id="">
        <?php //dd($member); ?>

        @if($member->parents->count())
            <div id="membre_parents" class="container">
                @if($member->father)
                    <a  href="/members/{{ $member->father->id }}"
                        class="sm_card">
                        <h4>
                            {{ $member->father->label() }}
                        </h4>
                    </a>
                @endif

                @if($member->mother)
                    <a href="/members/{{ $member->mother->id }}"
                       class="sm_card">
                        <h4>
                            {{ $member->mother->label() }}
                        </h4>
                    </a>
                @endif
            </div>
        @endif

        <div id="main_membre" class="container">
            <div id="membre_card" class="card" >
                {{-- <img class="card-img-top" src="<= $member->getImage() ?>" alt="Card image cap"> --}}
                <div id="img_container">
                    <img class="card-img-top" src="{{ asset('storage/members/'.$member->image) }}" alt="Card image cap">
                </div>
                <div class="card-body" style="border-top: 7px solid {{ $member->branch->color }};">

                    <h4 class="card-title">
                        {{ ucwords($member->lastname, '-') }} {{ ucwords($member->firstname, '- ') }}

                        @if(isset($member->maiden_name) AND ($member->maiden_name != $member->firstname and $member->sex))
                            <span style="font-size: 16px">(née {{ ucwords($member->maiden_name, '- ') }})</span>
                        @endif
                    </h4>

                    <p>
                        @if(isset($member->birth_date))
                            @if($member->sex)
                                Née
                            @else
                                Né
                            @endif
                            le {{ $member->date_naissance() }}
                            @if(!$member->deceased)
                                ({{ $age }} ans)
                            @endif
                        @endif
                    </p>

                    @if($member->deceased)
                        <p>
                            @if($member->sex)
                                Décédée
                            @else
                                Décédé
                            @endif

                            @if(isset($member->death_date))
                                le {{ $member->date_deces() }}
                                à {{ $age_deces }} ans
                            @endif
                        </p>
                    @else
                        <div id="member_details">
                            <table class="table table-hover table-sm">
                                @if(isset($member->work))
                                    <tr>
                                        <td><i class="fas fa-2x py-2 fa-briefcase"></i></td>
                                        <td><p class="card-text"> {{ $member->work }}</p> </td>
                                    </tr>
                                @endif
                                @if(isset($member->address))
                                    <tr>
                                        <td><i class="fas fa-2x py-2 fa-map-marker-alt"></i></td>
                                        <td><p class="card-text"> {{ $member->address }}</p> </td>
                                    </tr>
                                @endif
                                @if(isset($member->phone))
                                    <tr>
                                        <td><i class="fas fa-2x py-2 fa-phone"></i></td>
                                        <td><p class="card-text"> {{ $member->phone }}</p> </td>
                                    </tr>
                                @endif
                                @if(isset($member->mail))
                                    <tr>
                                        <td><i class="fas fa-2x py-2 fa-at"></i></td>
                                        <td><p class="card-text">{{ $member->mail }}</p> </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            @if($member->partner)
                <a  href="/members/{{ $member->partner->id }}"
                    class="sm_card">
                    <h4>
                        {{ $member->partner->label() }}
                    </h4>
                </a>
            @endif

        </div>

        @if($member->childs->count())
            <div class="container">
                @foreach($member->childs as $enfant)
                    <a  href="/members/{{ $enfant->id }}" class="sm_card">
                        <h4>
                            {{ $enfant->label() }}
                        </h4>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
