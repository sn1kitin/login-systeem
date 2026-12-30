<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $gegevens = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(12)->max(64)->letters()->numbers()],
        ]);

        $rol = Role::where('name', 'gebruiker')->firstOrFail();

        // Het wachtwoord wordt gehasht door de cast in het User-model
        $user = User::create($gegevens);
        $user->roles()->attach($rol);

        // Verstuurt de e-mail met de bevestigingslink
        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}
