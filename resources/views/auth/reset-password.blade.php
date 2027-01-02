<x-layout>
    <x-slot:heading>Nieuw wachtwoord</x-slot:heading>

    <form method="POST" action="{{ route('password.update') }}" class="kaart">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-form-field name="email" label="E-mailadres" type="email" :value="$email" autocomplete="email" required />
        <x-form-field name="password" label="Nieuw wachtwoord" type="password" autocomplete="new-password" required>
            <p class="uitleg">Minimaal 12 tekens, met letters en cijfers.</p>
        </x-form-field>
        <x-form-field name="password_confirmation" label="Herhaal wachtwoord" type="password" autocomplete="new-password" required />

        <button type="submit" class="knop">Wachtwoord opslaan</button>
    </form>
</x-layout>
