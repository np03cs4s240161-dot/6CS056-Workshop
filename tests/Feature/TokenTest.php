<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class TokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_credentials_issue_a_working_bearer_token(): void
    {
        $user = User::factory()->create(['password' => 'Workshop4-example!']);

        $token = $this->postJson('/api/tokens', [
            'email' => $user->email,
            'password' => 'Workshop4-example!',
            'device_name' => 'Postman',
        ])->assertCreated()->assertJsonPath('token_type', 'Bearer')->json('token');

        [$id, $secret] = explode('|', $token, 2);
        $this->assertDatabaseHas('personal_access_tokens', [
            'id' => $id,
            'tokenable_id' => $user->id,
            'token' => hash('sha256', $secret),
        ]);

        Auth::forgetGuards();
        $this->withToken($token)->getJson('/api/courses')->assertOk()->assertExactJson(['data' => []]);
    }

    public function test_bad_credentials_do_not_issue_tokens(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/tokens', [
            'email' => $user->email,
            'password' => 'incorrect',
            'device_name' => 'Postman',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
