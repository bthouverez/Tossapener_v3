<x-app-layout>
{{--    <x-slot name="header">--}}
{{--        <h2 class="font-semibold text-xl text-gray-800 leading-tight">--}}
{{--            {{ __('Membres') }}--}}
{{--        </h2>--}}
{{--    </x-slot>--}}

    <section>
        <h4>Sélecteur de branche </h4>
        <small>Cliquez pour sélectionner les membres d'une branche</small>

        <section>
            <div class="flex mb-2">
            <a href="/members" class="mx-2 p-4 rounded-lg">
                Tout le monde
            </a>
            @foreach(\App\Models\Branch::all() as $b)
                    <a class="mx-2 p-4 rounded-lg"
                        href="/members?branch={{ $b->label }}"
                        style="background-color: {{ $b->color }}">
                        Branche {{ ucwords($b->label, '- ') }}
                    </a>
            @endforeach
            </div>
        </section>

        <table class="w-full text-sm text-left text-black dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="py-3 px-6">
                        ID
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Genre
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Nom
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Nom de jeune fille
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Prénom
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Date de naissance
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Date de décès
                    </th>
                    <th scope="col" class="py-3 px-6">
                        E-mail
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Adresse
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Activite
                    </th>
                    <th scope="col" class="py-3 px-6">
                        Voir
                    </th>
                </tr>
            </thead>
            <tbody>
            @foreach($members as $m)
                @if(!isset($_GET['branch']) OR $m->branch->label == $_GET['branch'])
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700" style="background-color: {{ $m->branch->color }}">
                        <td class="py-4 px-6">
                            <strong>{{ $m->id }}</strong>
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->sex ? 'F' : 'M' }}
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->lastname }}
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->sex ? $m->maiden_name : '' }}
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->firstname }}
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->writeDate($m->birth_date, 'short') }}
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->writeDate($m->death_date, 'short') }}
                        </td>
                        <td class="py-4 px-6">
                            <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->address }}
                        </td>
                        <td class="py-4 px-6">
                            {{ $m->work }}
                        </td>
                        <td class="py-4 px-6">
                            <a class="btn" href="/members/{{ $m->id }}/"><i style="color: #116066">o</i></a>
                        </td>
                    </tr>
                @endif
            @endforeach
            </tbody>
        </table>
    </section>
</x-app-layout>
