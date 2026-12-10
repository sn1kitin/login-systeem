<x-layout>
    <x-slot:heading>Registreren</x-slot:heading>

    <form method="POST" action="{{ route('register') }}" class="kaart">
        @csrf

        <x-form-field name="name" label="Naam" autocomplete="name" required />
        <x-form-field name="email" label="E-mailadres" type="email" autocomplete="email" required />
        <x-form-field name="password" label="Wachtwoord" type="password" autocomplete="new-password" required>
            <p class="uitleg">Minimaal 12 tekens, met letters en cijfers.</p>
        </x-form-field>
        <x-form-field name="password_confirmation" label="Herhaal wachtwoord" type="password" autocomplete="new-password" required />

        <button type="submit" class="knop">Account aanmaken</button>
    </form>
</x-layout>
