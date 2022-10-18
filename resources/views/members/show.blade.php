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
                <div class="{{-- border border-solid border-black  rounded-2xl --}} md:my-8 mx-4 lg:mx-10 md:w-max sm:w-full ">
                    <div>
{{--                        <img class="  max-w-md  sm:max-w-full"--}}
                        <img class="md:max-w-xl sm:max-w-min rounded-xl m-auto"
                            src="{{ asset('storage/membres/'.$member->picture) }}" alt="Card image cap">
                    </div>
                    <div style="border-top: 9px solid {{ $member->branch->color }};" class="border border-2 border-gray-500 p-4 mt-2 rounded-xl">

                        <h4 class="text-xl md:text-3xl font-bold text-center">
                             {{ ucwords($member->firstname, '- ') }} {{ ucwords($member->lastname, '-') }}
                        </h4>
                        <p class="text-center text-lg">
                            @if(isset($member->maiden_name) AND ($member->maiden_name != $member->lastname and $member->sex))
                                (née {{ ucwords($member->maiden_name, '- ') }})
                            @endif
                        </p>

                        <p class="text-center md:text-xl pt-2">
                            @if(isset($member->birth_date))
                                @if($member->sex)
                                    Née
                                @else
                                    Né
                                @endif
                                le {{ $member->date_naissance() }}
                                @if(!$member->deceased)
                                    ({{ $member->age() }})
                                @endif
                            @endif
                        </p>

                        @if($member->deceased)
                            <p class="text-center md:text-xl">
                                @if($member->sex)
                                    Décédée
                                @else
                                    Décédé
                                @endif

                                @if(isset($member->death_date))
                                    le {{ $member->date_deces() }}
                                    à {{ $member->age_deces() }}
                                @endif
                            </p>
                        @else
                            <div class="mt-3">
                                <table>
                                    @if(isset($member->work))
                                        <tr>
                                            <td><i class="fas fa-lg py-2 fa-briefcase px-4"></i></td>
                                            <td><p> {{ $member->work }}</p></td>
                                        </tr>
                                    @endif
                                    @if(isset($member->address))
                                        <tr>
                                            <td><i class="fas fa-lg py-2 fa-map-marker-alt px-4"></i></td>
                                            <td><p> {{ $member->address }}</p></td>
                                        </tr>
                                    @endif
                                    @if(isset($member->phone))
                                        <tr>
                                            <td><i class="fas fa-lg py-2 fa-phone px-4"></i></td>
                                            <td><p> {{ $member->phone }}</p></td>
                                        </tr>
                                    @endif
                                    @if(isset($member->email))
                                        <tr>
                                            <td><i class="fas fa-lg py-2 fa-at px-4"></i></td>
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
                <div class="flex justify-center text-center flex-wrap pt-4 md:pt-0">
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
