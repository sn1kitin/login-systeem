<x-layout>
    <x-slot:heading>Bevestig je e-mailadres</x-slot:heading>

    <form method="POST" action="{{ route('verification.send') }}" class="kaart">
        @csrf

        <div class="veld">
            <p>
                We hebben een e-mail gestuurd naar {{ auth()->user()->email }}.
                Klik op de link in de e-mail om je account te activeren. De link is 1 uur geldig.
            </p>
        </div>

        <button type="submit" class="knop">Stuur opnieuw</button>
    </form>
</x-layout>
