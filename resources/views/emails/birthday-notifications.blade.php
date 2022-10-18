<div style="margin: 20px;">
        <h1>
            Bonjour {{ $notif->user->member->label() }} !
        </h1>
        <p style="font-size: 24px">Aujourd'hui, le {{ $day }},
            @if($birthdays->count() > 1)
                {{ $birthdays->count() }} membres de la famille fêtent leur anniversaire, n'oubliez pas de leur souhaiter!</p>
                <ul>
                    @foreach($birthdays as $birthday)
                        <li><strong><a href="https://tossapener.bthouverez.fr/members/{{$birthday->id}}">
                                    {{ $birthday->label() }}
                                </a></strong> - {{ $birthday->age() }}</li>
                    @endforeach
                </ul>
            @else
        c'est l'anniversaire de <a href="https://tossapener.bthouverez.fr/members/{{$birthdays->first()?->id}}">
            {{ $birthdays->first()?->label() }}
        </a> qui fête ses {{ $birthdays->first()?->age() }}, n'oubliez pas de lui souhaiter !</p>
            @endif

    <h3><a href="https://tossapener.bthouverez.fr">Le Tossapener Digital</a></h3>
        <p style="font-size: 14px"><em>Vous recevez ce message car vous avez souscrit aux notifications d'anniversaire sur le Tossapener Digital. Vous pouvez à tout moment
                les désactiver via <a href="https://tossapener.bthouverez.fr/user/profile">votre profil</a>.</em></p>
</div>
