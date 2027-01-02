<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private const NIEUW_WACHTWOORD = 'nieuw-wachtwoord-123';

    private function herstel(User $user, string $token, array $extra = [])
    {
        return $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => self::NIEUW_WACHTWOORD,
            'password_confirmation' => self::NIEUW_WACHTWOORD,
            ...$extra,
        ]);
    }

    public function test_gebruiker_krijgt_een_link_per_mail(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function ($mail) use ($user) {
            $url = $mail->toMail($user)->actionUrl;
            $this->get($url)->assertOk()->assertSee($user->email);

            return true;
        });
    }

    public function test_onbekend_adres_krijgt_dezelfde_melding(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);
        $melding = session('status');

        $this->post('/forgot-password', ['email' => 'onbekend@example.test'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', $melding);

        Notification::assertCount(1);
    }

    public function test_wachtwoord_kan_worden_gewijzigd(): void
    {
        $user = User::factory()->create();

        $this->herstel($user, Password::createToken($user))->assertRedirect('/login');

        $this->assertTrue(Hash::check(self::NIEUW_WACHTWOORD, $user->fresh()->password));
        $this->post('/login', ['email' => $user->email, 'password' => self::NIEUW_WACHTWOORD])
            ->assertRedirect('/dashboard');
    }

    public function test_link_werkt_maar_een_keer(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $this->herstel($user, $token);
        $hash = $user->fresh()->password;

        $this->herstel($user, $token, [
            'password' => 'ander-wachtwoord-456',
            'password_confirmation' => 'ander-wachtwoord-456',
        ])->assertRedirect('/forgot-password');

        $this->assertSame($hash, $user->fresh()->password);
    }

    public function test_link_verloopt_na_tien_minuten(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->travel(11)->minutes();

        $this->herstel($user, $token)->assertRedirect('/forgot-password');
        $this->assertSame($user->password, $user->fresh()->password);
    }

    public function test_link_werkt_nog_na_negen_minuten(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->travel(9)->minutes();

        $this->herstel($user, $token)->assertRedirect('/login');
    }

    public function test_link_werkt_niet_voor_een_andere_gebruiker(): void
    {
        $user = User::factory()->create();
        $ander = User::factory()->create();

        $this->herstel($ander, Password::createToken($user))->assertRedirect('/forgot-password');

        $this->assertSame($ander->password, $ander->fresh()->password);
    }

    public function test_zwak_wachtwoord_wordt_geweigerd(): void
    {
        $user = User::factory()->create();

        $this->herstel($user, Password::createToken($user), [
            'password' => 'kort1',
            'password_confirmation' => 'kort1',
        ])->assertSessionHasErrors('password');

        $this->assertSame($user->password, $user->fresh()->password);
    }

    public function test_gebruiker_wordt_overal_uitgelogd(): void
    {
        $user = User::factory()->create();
        $ander = User::factory()->create();

        foreach ([$user, $ander] as $eigenaar) {
            DB::table('sessions')->insert([
                'id' => 'sessie-'.$eigenaar->id,
                'user_id' => $eigenaar->id,
                'payload' => '',
                'last_activity' => time(),
            ]);
        }

        $this->herstel($user, Password::createToken($user));

        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->assertDatabaseHas('sessions', ['user_id' => $ander->id]);
    }
}
