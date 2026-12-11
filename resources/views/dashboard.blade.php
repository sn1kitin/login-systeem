<x-layout>
    <x-slot:heading>Dashboard</x-slot:heading>

    <div class="kaart">
        <p>Welkom, {{ auth()->user()->name }}. Je bent ingelogd.</p>
    </div>
</x-layout>
