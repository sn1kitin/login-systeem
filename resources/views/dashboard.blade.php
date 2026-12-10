<x-layout>
    <x-slot:heading>Dashboard</x-slot:heading>

    <div class="kaart">
        @auth
            <p>Welkom, {{ auth()->user()->name }}. Je bent ingelogd.</p>
        @else
            <p>Deze pagina is straks alleen zichtbaar voor ingelogde gebruikers.</p>
        @endauth
    </div>
</x-layout>
