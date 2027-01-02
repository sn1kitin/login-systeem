<x-layout>
    <x-slot:heading>Wachtwoord vergeten</x-slot:heading>

    <form method="POST" action="{{ route('password.email') }}" class="kaart">
        @csrf

        <x-form-field name="email" label="E-mailadres" type="email" autocomplete="email" required>
            <p class="uitleg">We sturen je een link om een nieuw wachtwoord in te stellen. De link is 10 minuten geldig.</p>
        </x-form-field>

        <button type="submit" class="knop">Stuur link</button>
    </form>
</x-layout>
