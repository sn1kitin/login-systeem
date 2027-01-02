<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function request()
    {
        return view('auth.forgot-password');
    }

    public function email(Request $request)
    {
        $gegevens = $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($gegevens);

        // Altijd dezelfde melding, zodat niemand kan zien welke accounts bestaan
        return back()->with('status', 'Als dit e-mailadres bij ons bekend is, krijg je een e-mail met een link.');
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request)
    {
        $gegevens = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(12)->max(64)->letters()->numbers()],
        ]);

        $status = Password::reset($gegevens, function (User $user, string $password) {
            $user->password = $password;
            $user->setRememberToken(Str::random(60));
            $user->save();

            // Log de gebruiker uit op alle apparaten
            DB::table('sessions')->where('user_id', $user->id)->delete();

            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            return redirect()->route('password.request')
                ->with('status', 'Deze link is ongeldig of verlopen. Vraag een nieuwe aan.');
        }

        return redirect()->route('login')->with('status', 'Je wachtwoord is gewijzigd. Je kunt nu inloggen.');
    }
}
