<x-layout>
    <x-slot:heading>Inloggen</x-slot:heading>

    <form method="POST" action="{{ route('login') }}" class="kaart">
        @csrf

        <x-form-field name="email" label="E-mailadres" type="email" autocomplete="email" required />
        <x-form-field name="password" label="Wachtwoord" type="password" autocomplete="current-password" required>
            <p class="uitleg"><a href="{{ route('password.request') }}">Wachtwoord vergeten?</a></p>
        </x-form-field>

        <button type="submit" class="knop">Inloggen</button>
    </form>
</x-layout>
