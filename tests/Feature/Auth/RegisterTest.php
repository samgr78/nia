<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'samuel',
            'email' => 'samuel@example.com',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ], $overrides);
    }

    public function test_register_page_is_displayed(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $response = $this->post('/register', $this->validData());

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'samuel',
            'email' => 'samuel@example.com',
            'role' => 'player',
        ]);
    }

    public function test_password_is_stored_hashed(): void
    {
        $this->post('/register', $this->validData());

        $user = User::where('name', 'samuel')->first();

        $this->assertNotSame('motdepasse123', $user->password);
        $this->assertTrue(Hash::check('motdepasse123', $user->password));
    }

    public function test_name_must_be_unique(): void
    {
        User::factory()->create(['name' => 'samuel']);

        $this->post('/register', $this->validData(['email' => 'autre@example.com']))
            ->assertSessionHasErrors('name');

        $this->assertGuest();
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'samuel@example.com']);

        $this->post('/register', $this->validData(['name' => 'autrepseudo']))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_password_confirmation_must_match(): void
    {
        $this->post('/register', $this->validData(['password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_password_must_have_at_least_5_characters(): void
    {
        $this->post('/register', $this->validData([
            'password' => 'cour',
            'password_confirmation' => 'cour',
        ]))->assertSessionHasErrors('password');
    }

    public function test_name_must_be_valid(): void
    {
        $this->post('/register', $this->validData(['name' => 'a b']))
            ->assertSessionHasErrors('name');
    }

    public function test_role_cannot_be_set_from_the_form(): void
    {
        $this->post('/register', $this->validData(['role' => 'admin']));

        $this->assertDatabaseHas('users', ['name' => 'samuel', 'role' => 'player']);
    }

    public function test_authenticated_user_cannot_see_register_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/register')
            ->assertRedirect();
    }
}
