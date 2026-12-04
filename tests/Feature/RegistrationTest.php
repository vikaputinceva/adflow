<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_registration_from_the_login_page(): void
    {
        $this->get('/login')->assertOk()->assertSee(route('register'));
        $this->get('/register')->assertOk()->assertSee('Создать учётную запись');
    }

    public function test_registration_stores_a_hashed_password_and_signs_in_as_an_executor(): void
    {
        $this->post('/register', $this->registrationData() + ['role' => 'admin'])->assertRedirect('/tasks');

        $user = User::where('email', 'new@example.com')->sole();
        $this->assertSame('Новый сотрудник', $user->name);
        $this->assertSame('executor', $user->role);
        $this->assertTrue(Hash::check('new-pass123', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->get('/tasks')->assertOk();
        $this->get('/users')->assertRedirect('/')->assertSessionHasErrors('access');

        $this->post('/logout')->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'new-pass123'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_an_existing_email(): void
    {
        User::factory()->create(['email' => 'new@example.com']);

        $this->from('/register')->post('/register', $this->registrationData())
            ->assertRedirect('/register')->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_a_mismatched_confirmation(): void
    {
        $data = $this->registrationData();
        $data['password_confirmation'] = 'another-password';

        $this->from('/register')->post('/register', $data)->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    private function registrationData(): array
    {
        return [
            'name' => 'Новый сотрудник',
            'email' => 'new@example.com',
            'password' => 'new-pass123',
            'password_confirmation' => 'new-pass123',
        ];
    }
}
