<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Workshop4-example!';

    public function test_registration_creates_an_account_and_signs_it_in(): void
    {
        $data = $this->registration();
        $this->post('/register', $data)->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', ['name' => $data['name'], 'email' => $data['email']]);
        $this->assertAuthenticated();
    }

    public function test_registration_rejects_invalid_input(): void
    {
        User::factory()->create(['email' => 'used@example.test']);

        $this->post('/register', $this->registration(['email' => 'used@example.test']))
            ->assertSessionHasErrors('email');
        $this->post('/register', $this->registration(['email' => 'invalid-email']))
            ->assertSessionHasErrors('email');
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/register', $this->registration(['password_confirmation' => 'mismatch']))
            ->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_new_registrations_have_the_user_role(): void
    {
        $this->post('/register', $this->registration(['role' => 'admin']))
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => 'student@example.test',
            'role' => 'user',
        ]);
    }

    public function test_login_authenticates_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->get('/courses')->assertRedirect(route('login'));
        $this->post('/login', ['email' => $user->email, 'password' => self::PASSWORD])
            ->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
        $this->get('/courses')->assertOk();
    }

    public function test_login_rejects_wrong_email_and_password(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);

        $this->post('/login', ['email' => $user->email, 'password' => 'incorrect'])
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'wrong@example.test', 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_students_and_courses_require_authentication(): void
    {
        foreach (['students', 'courses'] as $resource) {
            $this->get("/$resource")->assertRedirect(route('login'));
            $this->post("/$resource")->assertRedirect(route('login'));
            $this->get("/api/$resource")->assertUnauthorized()->assertJsonStructure(['message']);
        }
    }

    public function test_logout_blocks_access_to_protected_pages(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
    }

    public function test_login_and_relogin_regenerate_the_session(): void
    {
        $user = User::factory()->create(['password' => self::PASSWORD]);
        $credentials = ['email' => $user->email, 'password' => self::PASSWORD];

        $this->get('/login');
        $guestId = session()->getId();
        $this->post('/login', $credentials)->assertRedirect(route('home'));
        $firstLoginId = session()->getId();
        $this->assertNotSame($guestId, $firstLoginId);

        $this->post('/logout')->assertRedirect(route('login'));
        $loggedOutId = session()->getId();
        $this->assertNotSame($firstLoginId, $loggedOutId);
        $this->post('/login', $credentials)->assertRedirect(route('home'));
        $this->assertNotSame($loggedOutId, session()->getId());
        $this->assertNotSame($firstLoginId, session()->getId());
    }

    public function test_registration_stores_a_password_hash(): void
    {
        $this->post('/register', $this->registration())->assertRedirect(route('home'));

        $stored = User::where('email', 'student@example.test')->firstOrFail()->getRawOriginal('password');
        $this->assertNotSame(self::PASSWORD, $stored);
        $this->assertTrue(Hash::check(self::PASSWORD, $stored));
    }

    private function registration(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Sample Student',
            'email' => 'student@example.test',
            'password' => self::PASSWORD,
            'password_confirmation' => self::PASSWORD,
        ], $overrides);
    }
}
