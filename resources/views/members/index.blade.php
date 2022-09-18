{{--@extends('layouts.main')--}}

{{--@section('title', 'Liste des membres')--}}

{{--@section('header')--}}
{{--    <h2>Tableau des membres</h2>--}}
{{--    <p>Tous les membres de la famille!</p>--}}
{{--@endsection--}}


{{--@section('content')--}}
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
            <a href="/members">
                Tout le monde
            </a>
            @foreach(\App\Models\Branch::all() as $b)
                <a
                    href="/members?branch={{ $b->label }}"
                    style="background-color: {{ $b->color }}">
                    Branche {{ ucwords($b->label, '- ') }}
                </a>
            @endforeach
        </section>

        <table>
            <tr>
                <th>
                    ID
                </th>
                <th>
                    Genre
                </th>
                <th>
                    Nom
                </th>
                <th>
                    Nom de jeune fille
                </th>
                <th>
                    Prénom
                </th>
                <th>
                    Date de naissance
                </th>
                <th>
                    Date de décès
                </th>
                <th>
                    E-mail
                </th>
                <th>
                    Adresse
                </th>
                <th>
                    Activite
                </th>
                <th>
                    Voir
                </th>
            </tr>
            @foreach($members as $m)
                @if(!isset($_GET['branch']) OR $m->branch->label == $_GET['branch'])
                    <tr style="background-color: {{ $m->branch->color }}">
                        <td>
                            <strong>{{ $m->id }}</strong>
                        </td>
                        <td>
                            {{ $m->sex ? 'F' : 'M' }}
                        </td>
                        <td>
                            {{ $m->lastname }}
                        </td>
                        <td>
                            {{ $m->sex ? $m->maiden_name : '' }}
                        </td>
                        <td>
                            {{ $m->firstname }}
                        </td>
                        <td>
                            {{ $m->writeDate($m->birth_date, 'short') }}
                        </td>
                        <td>
                            {{ $m->writeDate($m->death_date, 'short') }}
                        </td>
                        <td>
                            <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>
                        </td>
                        <td>
                            {{ $m->address }}
                        </td>
                        <td>
                            {{ $m->work }}
                        </td>
                        <td>
                            <a class="btn" href="/members/{{ $m->id }}/"><i style="color: #116066">o</i></a>
                        </td>
                    </tr>
                @endif
            @endforeach
        </table>
    </section>
</x-app-layout>
{{--@endsection--}}
