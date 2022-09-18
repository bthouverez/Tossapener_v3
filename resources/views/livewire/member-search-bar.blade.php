<div>
    <div>
    <input class="relative border border-gray-400 border-solid rounded w-full md:w-56 h-9"
           type="text"  placeholder="Chercher un membre" name="member" autocomplete="false"
{{--           wire:keydown.enter="doSomething" --}}
           wire:model="text">
    </div>
    @if($members)
        <div class="absolute rounded w-full bg-white border border-solid border-black w-full md:w-56 max-h-52 overflow-scroll overflow-x-hidden">
            <ul>
                @if($members[0])
                    @foreach($members as $member)
                        <a href="/members/{{ $member->id }}">
                            <li class="hover:bg-blue-700 hover:text-white pl-2">
                                {{ $member->label() }}
                            </li>
                        </a>
                    @endforeach
                @else
                    <li class="pl-2">
                        Aucun résultat
                    </li>
                @endif
            </ul>
        </div>
    @endif
</div>
