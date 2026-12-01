<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New Lecturer',
            'email' => 'new.lecturer@example.com',
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
        ], $overrides);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/users/create')->assertRedirect(route('login'));
        $this->post('/admin/users', $this->validData())->assertRedirect(route('login'));
    }

    public function test_non_admin_users_cannot_open_or_submit_the_form(): void
    {
        $user = User::factory()->create(); // is_admin defaults to false

        $this->actingAs($user)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->post('/admin/users', $this->validData())->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'new.lecturer@example.com']);
    }

    public function test_admin_can_see_the_form_and_the_user_list(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/users/create')
            ->assertOk()
            ->assertSee('name="is_admin"', false);

        $this->actingAs($admin)->get('/admin/users')
            ->assertOk()
            ->assertSee($admin->email);
    }

    public function test_admin_can_create_a_normal_user(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/users', $this->validData())
            ->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'new.lecturer@example.com')->firstOrFail();

        $this->assertFalse($created->is_admin);
        $this->assertTrue(Hash::check('Secret@123', $created->password));
    }

    public function test_ticking_the_checkbox_creates_an_administrator(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/users', $this->validData(['is_admin' => '1']))
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue(User::where('email', 'new.lecturer@example.com')->firstOrFail()->is_admin);
    }

    public function test_validation_errors(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/users', $this->validData([
                'name' => '',
                'email' => $admin->email,                // already taken
                'password_confirmation' => 'Different1', // does not match
            ]))
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_public_registration_page_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
    }
}
