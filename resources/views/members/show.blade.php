{{--@extends('layouts.main')--}}

{{--@section('title', $member->label())--}}

{{--@section('content')--}}
<x-app-layout>
    <div class="flex justify-center items-center min-h-fit mt-8">
        <div class="max-w-full">
            @if($member->parents->count())
                <div class="flex justify-center text-center">
                    @if($member->father)
                        <a href="/members/{{ $member->father->id }}">
                            <h4 class="card-sm">
                                {{ $member->father->label() }}
                            </h4>
                        </a>
                    @endif

                    @if($member->mother)
                        <a href="/members/{{ $member->mother->id }}">
                            <h4 class="card-sm">
                                {{ $member->mother->label() }}
                            </h4>
                        </a>
                    @endif
                </div>
            @endif
            <div class="flex justify-center items-center flex-wrap">
                <div class="border border-solid border-black rounded-2xl my-8 mx-4 lg:mx-10 md:w-max sm:w-full ">
                    <div>
{{--                        <img class="  max-w-md  sm:max-w-full"--}}
                        <img class="md:max-w-xl sm:max-w-min rounded-t-2xl"
                            src="{{ asset('storage/membres/'.$member->picture) }}" alt="Card image cap">
                    </div>
                    <div style="border-top: 7px solid {{ $member->branch->color }};" class="p-4">

                        <h4>
                             {{ ucwords($member->firstname, '- ') }} {{ ucwords($member->lastname, '-') }}

                            @if(isset($member->maiden_name) AND ($member->maiden_name != $member->lastname and $member->sex))
                                <span>(née {{ ucwords($member->maiden_name, '- ') }})</span>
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
                            <div>
                                <table>
                                    @if(isset($member->work))
                                        <tr>
                                            <td><i class="fas fa-2x py-2 fa-briefcase"></i></td>
                                            <td><p> {{ $member->work }}</p></td>
                                        </tr>
                                    @endif
                                    @if(isset($member->address))
                                        <tr>
                                            <td><i class="fas fa-2x py-2 fa-map-marker-alt"></i></td>
                                            <td><p> {{ $member->address }}</p></td>
                                        </tr>
                                    @endif
                                    @if(isset($member->phone))
                                        <tr>
                                            <td><i class="fas fa-2x py-2 fa-phone"></i></td>
                                            <td><p> {{ $member->phone }}</p></td>
                                        </tr>
                                    @endif
                                    @if(isset($member->email))
                                        <tr>
                                            <td><i class="fas fa-2x py-2 fa-at"></i></td>
                                            <td><p>{{ $member->email }}</p></td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
                <div>
                    @if($member->partner)
                        <a href="/members/{{ $member->partner->id }}">
                            <h4 class="card-sm">
                                {{ $member->partner->label() }}
                            </h4>
                        </a>
                    @endif
                </div>
            </div>

            @if($member->childs->count())
                <div class="flex justify-center text-center flex-wrap">
                    @foreach($member->childs as $enfant)
                        <a href="/members/{{ $enfant->id }}">
                            <h4 class="card-sm">
                                {{ $enfant->label() }}
                            </h4>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
{{--@endsection--}}
