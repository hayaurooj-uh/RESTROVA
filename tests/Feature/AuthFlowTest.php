
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createTestAdmin(): User
    {
        return User::create([
            'name' => 'Haya',
            'email' => 'haya@gmail.com',
            'password' => Hash::make('TestAdminPass123'),
            'role' => 'admin',
        ]);
    }

    public function test_registration_saves_account_without_logging_user_in(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'customerPass123',
            'password_confirmation' => 'customerPass123',
        ]);

        $response->assertCreated()->assertJsonPath('user.role', 'customer');
        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role' => 'customer',
        ]);
        $this->assertGuest();
    }

    public function test_duplicate_email_registration_is_rejected(): void
    {
        User::create([
            'name' => 'Existing',
            'email' => 'same@example.com',
            'password' => Hash::make('secretPass123'),
            'role' => 'customer',
        ]);

        $this->postJson('/register', [
            'name' => 'Another',
            'email' => 'same@example.com',
            'password' => 'customerPass123',
            'password_confirmation' => 'customerPass123',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_unregistered_user_cannot_login(): void
    {
        $this->postJson('/login', [
            'email' => 'unknown@example.com',
            'password' => 'whatever123',
        ])->assertUnprocessable();

        $this->assertGuest();
    }

    public function test_numeric_name_and_reserved_admin_email_cannot_register(): void
    {
        $this->postJson('/register', [
            'name' => '123456',
            'email' => 'numbers@example.com',
            'password' => 'customerPass123',
            'password_confirmation' => 'customerPass123',
        ])->assertUnprocessable()->assertJsonValidationErrors('name');

        $this->postJson('/register', [
            'name' => 'Someone Else',
            'email' => 'haya@gmail.com',
            'password' => 'customerPass123',
            'password_confirmation' => 'customerPass123',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_logout_clears_authenticated_session(): void
    {
        $this->createTestAdmin();

        $this->postJson('/login', [
            'email' => 'haya@gmail.com',
            'password' => 'TestAdminPass123',
        ])->assertOk();

        $this->postJson('/logout')
            ->assertOk()
            ->assertJsonStructure(['message', 'csrf_token']);

        $this->getJson('/account')->assertUnauthorized();
    }

    public function test_only_seeded_haya_admin_can_access_admin_user_list(): void
    {
        $admin = $this->createTestAdmin();

        $this->postJson('/login', [
            'email' => 'haya@gmail.com',
            'password' => 'TestAdminPass123',
        ])->assertOk();

        $this->getJson('/admin/users')
            ->assertOk()
            ->assertJsonPath('admins', 1);

        $this->assertSame('Haya', $admin->fresh()->name);
    }
}
